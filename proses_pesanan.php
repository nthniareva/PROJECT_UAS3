<?php
// proses_pesanan.php
require 'config/koneksi.php';

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $koneksi->real_escape_string($_GET['id']);
    $action = $koneksi->real_escape_string($_GET['action']);
    
    // Tentukan status baru berdasarkan action
    $status_baru = '';
    switch($action) {
        case 'proses':
            $status_baru = 'diproses';
            break;
        case 'selesai':
            $status_baru = 'selesai';
            break;
        case 'baru':
            $status_baru = 'baru';
            break;
        case 'batal':
            $status_baru = 'dibatalkan';
            break;
        default:
            $status_baru = 'baru';
    }
    
    // Update status di database
    $query = "UPDATE pesanan SET status = '$status_baru' WHERE id_pesanan = '$id'";
    
    if ($koneksi->query($query)) {
        // Redirect ke halaman yang sesuai
        if ($status_baru == 'diproses') {
            header("Location: pesanan_diproses.php?success=1&id=" . $id);
        } elseif ($status_baru == 'selesai') {
            header("Location: pesanan_selesai.php?success=1&id=" . $id);
        } elseif ($status_baru == 'baru') {
            header("Location: daftar_pesanan.php?status=baru&success=1");
        } else {
            header("Location: daftar_pesanan.php?success=1");
        }
    } else {
        header("Location: daftar_pesanan.php?error=" . urlencode($koneksi->error));
    }
} else {
    header("Location: daftar_pesanan.php");
}
exit();
?>