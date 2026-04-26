<?php
session_start();

$id_kasir = $_POST['id_kasir'] ?? 0;

// Query untuk mendapatkan data kasir
require 'config/koneksi.php';
$query = "SELECT * FROM kasir WHERE id_kasir = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id_kasir);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $kasir = $result->fetch_assoc();
    
    // Update session
    $_SESSION['id_kasir'] = $kasir['id_kasir'];
    $_SESSION['nama_kasir'] = $kasir['nama_kasir'];
    $_SESSION['level'] = $kasir['level'];
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Kasir tidak ditemukan']);
}

$koneksi->close();
?>