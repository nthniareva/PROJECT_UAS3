<?php
session_start();
require 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $koneksi->real_escape_string($_POST['nama']);
    $username = $koneksi->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $koneksi->real_escape_string($_POST['role']);
    $status = $koneksi->real_escape_string($_POST['status']);
    
    // Validasi
    if (empty($nama) || empty($username) || empty($password) || empty($role) || empty($status)) {
        $_SESSION['error'] = "Semua field wajib diisi!";
        header("Location: tambah_user.php");
        exit();
    }
    
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Password dan konfirmasi password tidak sama!";
        header("Location: tambah_user.php");
        exit();
    }
    
    if (strlen($password) < 6) {
        $_SESSION['error'] = "Password minimal 6 karakter!";
        header("Location: tambah_user.php");
        exit();
    }
    
    // Cek username sudah ada
    $check = $koneksi->query("SELECT id FROM users WHERE username = '$username'");
    if ($check->num_rows > 0) {
        $_SESSION['error'] = "Username sudah digunakan!";
        header("Location: tambah_user.php");
        exit();
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert data
    $sql = "INSERT INTO users (nama, username, password, role, status, created_at) 
            VALUES ('$nama', '$username', '$hashed_password', '$role', '$status', NOW())";
    
    if ($koneksi->query($sql)) {
        $_SESSION['success'] = "Data pengguna berhasil ditambahkan!";
        header("Location: user.php");
        exit();
    } else {
        $_SESSION['error'] = "Gagal menambahkan data: " . $koneksi->error;
        header("Location: tambah_user.php");
        exit();
    }
} else {
    header("Location: user.php");
    exit();
}
?>