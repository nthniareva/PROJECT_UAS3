<?php
// hapus_user.php
require_once 'config/koneksi.php'; // GUNAKAN file config yang sama

session_start();

// Cek session (untuk testing, set default)
if (!isset($_SESSION['user_role'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_nama'] = "Admin";
    $_SESSION['user_role'] = "superadmin";
}

// Cek parameter id
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // 1. Ambil data user yang akan dihapus
    $query = "SELECT id, nama, role FROM users WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_nama = $user['nama'];
        $user_role = $user['role'];
        
        // 2. Cek hak akses
        if ($_SESSION['user_role'] != 'superadmin') {
            $_SESSION['error'] = "❌ Hanya Superadmin yang dapat menghapus pengguna!";
            header("Location: user.php");
            exit();
        }
        
        // 3. Cek jika user adalah superadmin
        if ($user_role == 'superadmin') {
            $_SESSION['error'] = "❌ Tidak dapat menghapus user Superadmin!";
            header("Location: user.php");
            exit();
        }
        
        // 4. Cek jika menghapus diri sendiri
        if ($id == $_SESSION['user_id']) {
            $_SESSION['error'] = "❌ Tidak dapat menghapus akun sendiri!";
            header("Location: user.php");
            exit();
        }
        
        // 5. Hapus data
        $delete_query = "DELETE FROM users WHERE id = ?";
        $delete_stmt = $koneksi->prepare($delete_query);
        $delete_stmt->bind_param("i", $id);
        
        if ($delete_stmt->execute()) {
            $_SESSION['success'] = "✅ Pengguna <strong>" . htmlspecialchars($user_nama) . "</strong> berhasil dihapus!";
        } else {
            $_SESSION['error'] = "❌ Gagal menghapus data: " . $koneksi->error;
        }
        
        $delete_stmt->close();
    } else {
        $_SESSION['error'] = "❌ Data pengguna tidak ditemukan!";
    }
    
    $stmt->close();
} else {
    $_SESSION['error'] = "❌ ID tidak valid!";
}

$koneksi->close();
header("Location: user.php");
exit();
?>