<?php
include "config/koneksi.php";

$nama  = $_POST['nama_pemesan'];
$barang = $_POST['barang_id'];
$qty   = $_POST['qty'];

// ambil data barang
$cek = mysqli_query($koneksi, "SELECT * FROM master_barang WHERE id='$barang'");
$brg = mysqli_fetch_assoc($cek);

// hitung total
$total = $brg['harga'] * $qty;

// kurangi stok
$sisa_stok = $brg['stok'] - $qty;
mysqli_query($koneksi, "UPDATE master_barang SET stok='$sisa_stok' WHERE id='$barang'");

// simpan ke tabel transaksi
mysqli_query($koneksi, "INSERT INTO transaksi (nama_pemesan, tanggal, total) 
VALUES ('$nama', NOW(), '$total')");

// ambil id terakhir
$id_transaksi = mysqli_insert_id($koneksi);

// simpan detail transaksi
mysqli_query($koneksi, "INSERT INTO detail_transaksi (transaksi_id, barang_id, qty, subtotal)
VALUES ('$id_transaksi', '$barang', '$qty', '$total')");

header("Location: transaksi.php?status=ok");
?>
