<?php
session_start();
require 'config/koneksi.php';

// Debug: Cek jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama = isset($_POST['nama_barang']) ? $koneksi->real_escape_string(trim($_POST['nama_barang'])) : '';
    $harga = isset($_POST['harga']) ? intval($_POST['harga']) : 0;
    $stok = isset($_POST['stok']) ? intval($_POST['stok']) : 0;
    $kategori = isset($_POST['kategori']) ? $koneksi->real_escape_string(trim($_POST['kategori'])) : '';
    
    // Validasi input
    if (empty($nama)) {
        $_SESSION['error'] = "Nama barang harus diisi!";
        header("Location: tambah_barang.php");
        exit();
    }
    
    if ($harga < 1) {
        $_SESSION['error'] = "Harga harus lebih dari 0!";
        header("Location: tambah_barang.php");
        exit();
    }
    
    if ($stok < 0) {
        $_SESSION['error'] = "Stok tidak boleh negatif!";
        header("Location: tambah_barang.php");
        exit();
    }
    
    // Generate kode barang yang unik
    $prefix = "BRG-";
    
    // Cari kode terakhir
    $query_id = "SELECT MAX(id_barang) as max_id FROM barang";
    $result_id = $koneksi->query($query_id);
    $row_id = $result_id->fetch_assoc();
    
    $next_id = 1;
    if ($row_id['max_id']) {
        $next_id = intval($row_id['max_id']) + 1;
    }
    
    // Generate kode barang unik berdasarkan ID
    $kode_barang = $prefix . str_pad($next_id, 4, '0', STR_PAD_LEFT);
    
    // Cek apakah kode sudah ada (untuk safety)
    $check_kode = $koneksi->query("SELECT COUNT(*) as total FROM barang WHERE kode_barang = '$kode_barang'");
    $check_result = $check_kode->fetch_assoc();
    
    if ($check_result['total'] > 0) {
        // Jika kode sudah ada, cari kode berikutnya
        $next_id++;
        $kode_barang = $prefix . str_pad($next_id, 4, '0', STR_PAD_LEFT);
    }
    
    // Query insert dengan prepared statement untuk keamanan
    $insert_query = "INSERT INTO barang (id_barang, kode_barang, nama_barang, harga, stok, kategori, created_at) 
                     VALUES (?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = $koneksi->prepare($insert_query);
    if ($stmt) {
        $stmt->bind_param("issiis", $next_id, $kode_barang, $nama, $harga, $stok, $kategori);
        
        if ($stmt->execute()) {
            // Redirect dengan notifikasi
            header("Location: barang.php?notif=tambah&id=" . $next_id);
            exit();
        } else {
            $_SESSION['error'] = "Gagal menambahkan barang: " . $stmt->error;
            header("Location: tambah_barang.php");
            exit();
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = "Gagal mempersiapkan query: " . $koneksi->error;
        header("Location: tambah_barang.php");
        exit();
    }
} else {
    header("Location: tambah_barang.php");
    exit();
}
?>