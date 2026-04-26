<?php
require 'config/koneksi.php';

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID pesanan tidak ditemukan']);
    exit;
}

$id_pesanan = intval($_GET['id']);

try {
    // Query data pesanan
    $query_pesanan = "SELECT 
        p.*,
        DATE_FORMAT(p.created_at, '%d/%m/%Y %H:%i') as created_at
    FROM pesanan p 
    WHERE p.id_pesanan = ?";
    
    $stmt_pesanan = $koneksi->prepare($query_pesanan);
    $stmt_pesanan->bind_param("i", $id_pesanan);
    $stmt_pesanan->execute();
    $result_pesanan = $stmt_pesanan->get_result();
    
    if ($result_pesanan->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan']);
        exit;
    }
    
    $pesanan = $result_pesanan->fetch_assoc();
    
    // Warna badge metode pembayaran
    $metode_colors = [
        'tunai' => 'success',
        'transfer' => 'primary',
        'qris' => 'info',
        'debit' => 'warning',
        'kredit' => 'danger'
    ];
    $pesanan['metode_color'] = $metode_colors[$pesanan['metode_pembayaran']] ?? 'secondary';
    $pesanan['metode_text'] = strtoupper($pesanan['metode_pembayaran']);
    
    // Query detail barang
    $query_items = "SELECT 
        dp.nama_barang,
        dp.harga_satuan,
        dp.qty,
        dp.subtotal,
        b.kategori
    FROM detail_pesanan dp
    LEFT JOIN barang b ON dp.id_barang = b.id_barang
    WHERE dp.id_pesanan = ?
    ORDER BY dp.id";
    
    $stmt_items = $koneksi->prepare($query_items);
    $stmt_items->bind_param("i", $id_pesanan);
    $stmt_items->execute();
    $result_items = $stmt_items->get_result();
    
    $items = [];
    while ($row = $result_items->fetch_assoc()) {
        $items[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'pesanan' => $pesanan,
        'items' => $items
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>