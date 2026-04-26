<?php
require 'config/koneksi.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pesanan = $_POST['id_pesanan'];
    $status = $_POST['status'];
    
    $sql = "UPDATE pesanan SET status = '$status' WHERE id_pesanan = '$id_pesanan'";
    $result = $koneksi->query($sql);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Status berhasil diupdate']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal update']);
    }
    
    $koneksi->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Method harus POST']);
}
?>