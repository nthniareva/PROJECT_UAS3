<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
session_regenerate_id(true); // keamanan biar session tidak hilang

require 'config/koneksi.php';

// Cek apakah form dikirim
if (!isset($_POST['username']) || !isset($_POST['password'])) {
    header("Location: login.php");
    exit();
}

$username = $_POST['username'];
$password = $_POST['password'];

// Query username
$sim_hore = $koneksi->prepare("SELECT * FROM tbl_userr WHERE username = ?");
$sim_hore->bind_param("s", $username);
$sim_hore->execute();
$hasil = $sim_hore->get_result();

$login_status = '';
$message = '';
$redirect = '';

if ($hasil->num_rows === 1) {
    $ayam = $hasil->fetch_assoc();

    // Cek password (pakai md5 sesuai database kamu)
    if (md5($password) === $ayam['password']) {

        // Set session LOGIN
        $_SESSION['username'] = $ayam['username'];

        $login_status = 'success';
        $message = "Selamat Datang, $username!";
        $redirect = 'dashboard.php';

    } else {
        $login_status = 'error';
        $message = "Username / Password Salah!";
        $redirect = 'login.php';
    }

} else {
    $login_status = 'error';
    $message = "Username tidak ditemukan!";
    $redirect = 'login.php';
}
?>

<html>
<head>
    <title>Hasil Login</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<script>
    Swal.fire({
        icon: '<?= $login_status ?>',
        title: '<?= $login_status === "success" ? "Login Berhasil" : "Login Gagal" ?>',
        text: '<?= $message ?>',
        confirmButtonText: 'Berikutnya'
    }).then(() => {
        window.location.href = '<?= $redirect ?>';
    });
</script>
</body>
</html>
