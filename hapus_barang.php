<?php
session_start();
require 'config/koneksi.php';

// Cek apakah ID ada
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "ID barang tidak valid!";
    header("Location: barang.php");
    exit();
}

$id = (int)$_GET['id']; // Cast ke integer untuk keamanan

// Cek apakah barang ada sebelum dihapus
$check = $koneksi->query("SELECT * FROM barang WHERE id_barang = '$id'");
if ($check->num_rows == 0) {
    $_SESSION['error'] = "Barang tidak ditemukan!";
    header("Location: barang.php");
    exit();
}

$barang = $check->fetch_assoc();
$nama_barang = $barang['nama_barang'];
$kode_barang = $barang['kode_barang'];

// Mulai transaksi untuk memastikan data konsisten
$koneksi->begin_transaction();

try {
    // 1. Cek apakah barang terkait dengan transaksi/pesanan
    $check_transaksi = $koneksi->query("SELECT COUNT(*) as total FROM detail_pesanan WHERE id_barang = '$id'");
    $transaksi_result = $check_transaksi->fetch_assoc();
    
    if ($transaksi_result['total'] > 0) {
        // Jika barang sudah pernah digunakan dalam transaksi
        $_SESSION['error'] = "Barang <strong>'$nama_barang'</strong> tidak dapat dihapus karena sudah pernah digunakan dalam transaksi!";
        $koneksi->rollback();
        header("Location: barang.php");
        exit();
    }
    
    // 2. Hapus data barang
    $delete = $koneksi->query("DELETE FROM barang WHERE id_barang = '$id'");
    
    if (!$delete) {
        throw new Exception("Gagal menghapus barang: " . $koneksi->error);
    }
    
    // 3. Commit transaksi jika semua berhasil
    $koneksi->commit();
    
    // Redirect dengan notifikasi hapus
    header("Location: barang.php?notif=hapus");
    exit();
    
} catch (Exception $e) {
    // Rollback transaksi jika ada error
    $koneksi->rollback();
    
    // Handle specific error untuk duplicate entry
    if (strpos($e->getMessage(), "Duplicate entry") !== false) {
        // Jika ada constraint issue, coba pendekatan lain
        $_SESSION['error'] = "Gagal menghapus barang karena terdapat data yang terkait. Coba nonaktifkan barang daripada menghapusnya.";
    } else {
        $_SESSION['error'] = $e->getMessage();
    }
    
    header("Location: barang.php");
    exit();
}

// Alternatif: Jika ingin soft delete (hanya menonaktifkan)
function softDeleteBarang($koneksi, $id) {
    // Update status menjadi nonaktif daripada menghapus
    $update = $koneksi->query("UPDATE barang SET status = 'nonaktif', updated_at = NOW() WHERE id_barang = '$id'");
    
    if ($update) {
        $_SESSION['success'] = "Barang berhasil dinonaktifkan!";
        header("Location: barang.php?notif=hapus");
        exit();
    } else {
        $_SESSION['error'] = "Gagal menonaktifkan barang: " . $koneksi->error;
        header("Location: barang.php");
        exit();
    }
}

// Jika ingin menggunakan soft delete, ganti bagian eksekusi dengan:
// softDeleteBarang($koneksi, $id);
?>