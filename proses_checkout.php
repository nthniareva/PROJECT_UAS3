<?php
session_start();
require 'config/koneksi.php';

// Tangkap data
$pelanggan_nama = $koneksi->real_escape_string($_POST['pelanggan_nama']);
$pelanggan_telp = $koneksi->real_escape_string($_POST['pelanggan_telp'] ?? '');
$pelanggan_email = $koneksi->real_escape_string($_POST['pelanggan_email'] ?? '');
$pelanggan_alamat = $koneksi->real_escape_string($_POST['pelanggan_alamat'] ?? '');
$keranjang = json_decode($_POST['keranjang'], true);
$diskon = (int)$_POST['diskon'];
$uang_diterima = (int)$_POST['uang_diterima'];
$total = (int)$_POST['total'];

// Mulai transaksi database
$koneksi->begin_transaction();

try {
    // 1. Cek atau tambah pelanggan
    $pelanggan_id = null;
    if (!empty($pelanggan_telp)) {
        $cek = $koneksi->query("SELECT id_pelanggan FROM pelanggan WHERE telepon = '$pelanggan_telp'");
        if ($cek->num_rows > 0) {
            $pelanggan_id = $cek->fetch_assoc()['id_pelanggan'];
        }
    }
    
    if (!$pelanggan_id) {
        $koneksi->query("INSERT INTO pelanggan (nama, telepon, email, alamat) 
                         VALUES ('$pelanggan_nama', '$pelanggan_telp', '$pelanggan_email', '$pelanggan_alamat')");
        $pelanggan_id = $koneksi->insert_id;
    }
    
    // 2. Buat transaksi
    $no_transaksi = 'TRX-' . date('Ymd') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    $koneksi->query("INSERT INTO transaksi (no_transaksi, pelanggan_id, tanggal, total, diskon, uang_diterima, status) 
                     VALUES ('$no_transaksi', '$pelanggan_id', NOW(), '$total', '$diskon', '$uang_diterima', 'selesai')");
    $transaksi_id = $koneksi->insert_id;
    
    // 3. Simpan detail transaksi dan update stok
    foreach ($keranjang as $item) {
        $barang_id = $item['id'];
        $qty = $item['qty'];
        $harga = $item['harga'];
        $subtotal = $harga * $qty;
        
        // Insert detail
        $koneksi->query("INSERT INTO detail_transaksi (transaksi_id, barang_id, qty, harga, subtotal) 
                         VALUES ('$transaksi_id', '$barang_id', '$qty', '$harga', '$subtotal')");
        
        // Update stok
        $koneksi->query("UPDATE barang SET stok = stok - $qty WHERE id_barang = '$barang_id'");
    }
    
    // Commit transaksi
    $koneksi->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Transaksi berhasil diproses',
        'transaksi_id' => $transaksi_id,
        'no_transaksi' => $no_transaksi
    ]);
    
} catch (Exception $e) {
    // Rollback jika error
    $koneksi->rollback();
    
    echo json_encode([
        'success' => false,
        'message' => 'Gagal memproses transaksi: ' . $e->getMessage()
    ]);
}
?>