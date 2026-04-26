<?php
require 'config/koneksi.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pesanan = $_POST['id_pesanan'];
    
    // Mulai transaksi
    $koneksi->begin_transaction();
    
    try {
        // Hapus dari detail_pesanan terlebih dahulu
        $query1 = "DELETE FROM detail_pesanan WHERE id_pesanan = ?";
        $stmt1 = $koneksi->prepare($query1);
        $stmt1->bind_param("i", $id_pesanan);
        $stmt1->execute();
        $stmt1->close();
        
        // Hapus dari pesanan
        $query2 = "DELETE FROM pesanan WHERE id_pesanan = ?";
        $stmt2 = $koneksi->prepare($query2);
        $stmt2->bind_param("i", $id_pesanan);
        $stmt2->execute();
        $stmt2->close();
        
        // Commit transaksi
        $koneksi->commit();
        
        echo json_encode(['success' => true, 'message' => 'Pesanan berhasil dihapus']);
    } catch (Exception $e) {
        // Rollback jika ada error
        $koneksi->rollback();
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus pesanan']);
    }
    
    $koneksi->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Metode tidak valid']);
}
?>