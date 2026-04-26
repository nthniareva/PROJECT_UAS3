<?php
require 'config/koneksi.php';
session_start();

// Terima data dari POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pelanggan = $koneksi->real_escape_string($_POST['nama_pelanggan'] ?? '');
    $telepon = $koneksi->real_escape_string($_POST['telepon_pelanggan'] ?? '');
    $email = $koneksi->real_escape_string($_POST['email_pelanggan'] ?? '');
    $alamat = $koneksi->real_escape_string($_POST['alamat_pelanggan'] ?? '');
    
    if (empty($nama_pelanggan)) {
        echo json_encode(['success' => false, 'message' => 'Nama pelanggan wajib diisi']);
        exit;
    }
    
    // Cek apakah pelanggan sudah ada
    $check_query = "SELECT id_pelanggan FROM pelanggan 
                    WHERE nama_pelanggan = '$nama_pelanggan' 
                    OR (telepon = '$telepon' AND telepon != '') 
                    LIMIT 1";
    
    $check_result = $koneksi->query($check_query);
    
    if ($check_result->num_rows > 0) {
        // Update pelanggan yang sudah ada
        $row = $check_result->fetch_assoc();
        $pelanggan_id = $row['id_pelanggan'];
        
        $update_query = "UPDATE pelanggan SET 
                        telepon = '$telepon',
                        email = '$email',
                        alamat = '$alamat',
                        updated_at = NOW()
                        WHERE id_pelanggan = $pelanggan_id";
        
        $koneksi->query($update_query);
        
        echo json_encode([
            'success' => true,
            'message' => 'Pelanggan diperbarui',
            'id_pelanggan' => $pelanggan_id
        ]);
    } else {
        // Simpan pelanggan baru
        $insert_query = "INSERT INTO pelanggan (nama_pelanggan, telepon, email, alamat, created_at) 
                        VALUES ('$nama_pelanggan', '$telepon', '$email', '$alamat', NOW())";
        
        if ($koneksi->query($insert_query)) {
            $pelanggan_id = $koneksi->insert_id;
            
            echo json_encode([
                'success' => true,
                'message' => 'Pelanggan baru disimpan',
                'id_pelanggan' => $pelanggan_id
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan: ' . $koneksi->error
            ]);
        }
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Metode tidak valid']);
}

$koneksi->close();
?>