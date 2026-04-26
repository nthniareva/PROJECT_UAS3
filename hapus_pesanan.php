<?php
session_start();
require 'config/koneksi.php';

// Cek apakah ada parameter id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = 'ID pesanan tidak ditemukan!';
    header('Location: output_pesanan.php');
    exit();
}

$id_pesanan = intval($_GET['id']);
$nomor_pesanan = $_GET['nomor'] ?? '';

// Cek apakah pesanan ada
$check_sql = "SELECT id_pesanan, nomor_pesanan, total_harga, nama_pelanggan FROM pesanan WHERE id_pesanan = ?";
$check_stmt = $koneksi->prepare($check_sql);
$check_stmt->bind_param("i", $id_pesanan);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    $_SESSION['error'] = 'Pesanan tidak ditemukan!';
    header('Location: output_pesanan.php');
    exit();
}

$pesanan_data = $check_result->fetch_assoc();
$nomor_pesanan = $pesanan_data['nomor_pesanan'];
$total_harga = $pesanan_data['total_harga'];
$nama_pelanggan = $pesanan_data['nama_pelanggan'];

// Mulai transaksi database
$koneksi->begin_transaction();

try {
    // 1. Hapus detail pesanan terlebih dahulu (child table)
    $delete_detail_sql = "DELETE FROM detail_pesanan WHERE id_pesanan = ?";
    $delete_detail_stmt = $koneksi->prepare($delete_detail_sql);
    $delete_detail_stmt->bind_param("i", $id_pesanan);
    
    if (!$delete_detail_stmt->execute()) {
        throw new Exception("Gagal menghapus detail pesanan");
    }
    
    // 2. Hapus pesanan (parent table)
    $delete_pesanan_sql = "DELETE FROM pesanan WHERE id_pesanan = ?";
    $delete_pesanan_stmt = $koneksi->prepare($delete_pesanan_sql);
    $delete_pesanan_stmt->bind_param("i", $id_pesanan);
    
    if (!$delete_pesanan_stmt->execute()) {
        throw new Exception("Gagal menghapus pesanan");
    }
    
    // Commit transaksi jika semua berhasil
    $koneksi->commit();
    
    // Redirect dengan notifikasi sukses - TAMBAHKAN TIMESTAMP
    $redirect_url = "output_pesanan.php?notif=hapus&id=" . urlencode($nomor_pesanan) . "&t=" . time();
    header("Location: " . $redirect_url);
    exit();
    
} catch (Exception $e) {
    // Rollback jika terjadi error
    $koneksi->rollback();
    
    // Simpan error di session
    $_SESSION['error'] = "Gagal menghapus pesanan: " . $e->getMessage();
    header('Location: output_pesanan.php');
    exit();
} finally {
    // Tutup statement
    if (isset($delete_detail_stmt)) $delete_detail_stmt->close();
    if (isset($delete_pesanan_stmt)) $delete_pesanan_stmt->close();
    if (isset($check_stmt)) $check_stmt->close();
}

$koneksi->close();
?>