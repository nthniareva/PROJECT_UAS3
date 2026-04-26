<?php
session_start();
require 'config/koneksi.php';

// Cek apakah ada parameter id
if(isset($_GET['id']) && !empty($_GET['id'])) {
    $id_pelanggan = intval($_GET['id']);
    
    // Validasi ID
    if($id_pelanggan > 0) {
        try {
            // Cek apakah pelanggan ada
            $check = $koneksi->query("SELECT * FROM pelanggan WHERE id_pelanggan = $id_pelanggan");
            
            if($check->num_rows > 0) {
                $pelanggan = $check->fetch_assoc();
                $nama_pelanggan = $pelanggan['nama_pelanggan'];
                
                // Hapus data
                $sql = "DELETE FROM pelanggan WHERE id_pelanggan = $id_pelanggan";
                
                if($koneksi->query($sql)) {
                    // Redirect dengan notifikasi hapus
                    header("Location: pelanggan.php?notif=hapus");
                    exit();
                } else {
                    $_SESSION['error'] = "Gagal menghapus data: " . $koneksi->error;
                    header("Location: pelanggan.php");
                    exit();
                }
            } else {
                $_SESSION['error'] = "Data pelanggan tidak ditemukan!";
                header("Location: pelanggan.php");
                exit();
            }
        } catch(Exception $e) {
            $_SESSION['error'] = "Terjadi kesalahan: " . $e->getMessage();
            header("Location: pelanggan.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "ID tidak valid!";
        header("Location: pelanggan.php");
        exit();
    }
} else {
    $_SESSION['error'] = "ID tidak ditemukan!";
    header("Location: pelanggan.php");
    exit();
}
?>