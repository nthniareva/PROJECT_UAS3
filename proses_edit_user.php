<?php
// proses_edit_user.php
require_once 'config/koneksi.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $role = isset($_POST['role']) ? $_POST['role'] : '';
    $status = isset($_POST['status']) ? $_POST['status'] : '';
    
    // Validasi
    if ($id == 0 || empty($nama) || empty($username) || empty($role) || empty($status)) {
        $_SESSION['error'] = "⚠️ Semua field harus diisi!";
        header("Location: edit_user.php?id=" . $id);
        exit();
    }
    
    // Cek username duplikat (selain user ini)
    $check_query = "SELECT id FROM users WHERE username = ? AND id != ?";
    $check_stmt = $koneksi->prepare($check_query);
    $check_stmt->bind_param("si", $username, $id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $_SESSION['error'] = "❌ Username '$username' sudah digunakan!";
        $check_stmt->close();
        header("Location: edit_user.php?id=" . $id);
        exit();
    }
    $check_stmt->close();
    
    // Update data
    $update_query = "UPDATE users SET nama = ?, username = ?, role = ?, status = ?, updated_at = NOW() WHERE id = ?";
    $update_stmt = $koneksi->prepare($update_query);
    $update_stmt->bind_param("ssssi", $nama, $username, $role, $status, $id);
    
    if ($update_stmt->execute()) {
        $_SESSION['success'] = "✅ Data pengguna berhasil diperbarui!";
        header("Location: user.php");
        exit();
    } else {
        $_SESSION['error'] = "❌ Gagal update: " . $update_stmt->error;
        header("Location: edit_user.php?id=" . $id);
        exit();
    }
    
    $update_stmt->close();
} else {
    header("Location: user.php");
    exit();
}

$koneksi->close();
?>