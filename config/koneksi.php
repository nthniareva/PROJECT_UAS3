<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pemesanan_barang";
// $port = 3306;

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_errno) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}
?>
