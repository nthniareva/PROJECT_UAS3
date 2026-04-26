<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Session timeout (30 menit)
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 1800)) {
    session_unset();
    session_destroy();
    header("Location: login.php?error=session_timeout");
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();

// Regenerate session ID setiap 30 menit untuk keamanan
if (!isset($_SESSION['CREATED'])) {
    $_SESSION['CREATED'] = time();
} elseif (time() - $_SESSION['CREATED'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['CREATED'] = time();
}

require 'config/koneksi.php';

$current_page = basename($_SERVER['PHP_SELF']);

// Define page titles
// $page_titles = [
//     'dashboard.php' => 'Dashboard',
//     'barang.php' => 'Data Barang',
//     'tambah_barang.php' => 'Tambah Barang',
//     'edit_barang.php' => 'Edit Barang',
//     'pelanggan.php' => 'Data Pelanggan',
//     'pesanan_baru.php' => 'Pesanan Baru',
//     'daftar_pesanan.php' => 'Daftar Pesanan',
//     'output_pesanan.php' => 'Daftar Pesanan',
//     'laporan_penjualan.php' => 'Laporan Penjualan',
//     'laporan_stok.php' => 'Laporan Stok',
//     'laporan_keuangan.php' => 'Laporan Keuangan',
//     'laporan_pelanggan.php' => 'Laporan Pelanggan',
//     'profile.php' => 'Profile',
//     'pengaturan_user.php' => 'Pengaturan User'
// ];

$page_title = $page_titles[$current_page] ?? 'Sistem Pemesanan Barang';
?>

<!DOCTYPE html>
<!--[if lt IE 7]><html class="no-js lt-ie9 lt-ie8 lt-ie7" lang="id"><![endif]-->
<!--[if IE 7]><html class="no-js lt-ie9 lt-ie8" lang="id"><![endif]-->
<!--[if IE 8]><html class="no-js lt-ie9" lang="id"><![endif]-->
<!--[if gt IE 8]><!-->
<html class="no-js" lang="id">
<!--<![endif]-->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <title><?php echo $page_title; ?> - TOKO YAN</title>
    <meta name="description" content="Sistem Informasi Pemesanan Barang - UAS Pemrograman Web">
    <meta name="author" content="TOKO YAN">
    
    <!-- Favicon -->
    <link rel="apple-touch-icon" href="images/TokoYan.jpg">
    <link rel="shortcut icon" href="images/TokoYan.jpg">

    
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/normalize.css@8.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css">
    
    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800" rel="stylesheet" type="text/css">
    
    <!-- Page-specific CSS -->
    <?php if ($current_page == 'dashboard.php'): ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chartist@0.11.0/dist/chartist.min.css">
    <?php endif; ?>
    
    <style>
        /* Custom CSS untuk jam */
        .btn-time {
            background: transparent;
            border: none;
            color: #5b626b;
            padding: 0.5rem;
            font-size: 1.2rem;
            cursor: pointer;
        }
        
        .btn-time:hover {
            color: #007bff;
        }
        
        .btn-time .fa-clock-o {
            font-size: 1.2rem;
        }
        
        .time-display {
            font-size: 0.85rem;
            font-weight: normal;
            color: #5b626b;
            margin-left: 5px;
        }
        
        .time-dropdown {
            min-width: 200px;
            padding: 15px;
        }
        
        .time-dropdown .red {
            color: #dc3545;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }
        
        .time-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid #eee;
        }
        
        .time-item:last-child {
            border-bottom: none;
        }
        
        .time-label {
            display: flex;
            align-items: center;
            color: #5b626b;
            font-size: 0.85rem;
        }
        
        .time-label i {
            margin-right: 8px;
            width: 16px;
            text-align: center;
        }
        
        .time-value {
            color: #343a40;
            font-weight: 500;
            font-size: 0.85rem;
        }
        
        /* Untuk tampilan responsif */
        @media (max-width: 768px) {
            .time-dropdown {
                position: fixed !important;
                left: 50% !important;
                transform: translateX(-50%);
                top: 60px !important;
            }
        }
    </style>
</head>
<body>
    <!-- Right Panel -->
    <div id="right-panel" class="right-panel">
        <!-- Header PERSIS SEPERTI TEMPLATE -->
        <header id="header" class="header">
            <div class="top-left">
                <div class="navbar-header">

                    <!-- Menu toggle -->
                    <a id="menuToggle" class="menutoggle"><i class="fa fa-bars"></i></a>
                </div>
            </div>
            
            <div class="top-right">
                <div class="header-menu">
                    <div class="header-left">
                        <!-- Search Button -->
                        <button class="search-trigger"><i class="fa fa-search"></i></button>
                        <div class="form-inline">
                            <form class="search-form">
                                <input class="form-control mr-sm-2" type="text" placeholder="Search ..." aria-label="Search">
                                <button class="search-close" type="submit"><i class="fa fa-close"></i></button>
                            </form>
                        </div>

                        <!-- Notifications -->
                        <?php
                        $query = "SELECT COUNT(*) as total FROM barang WHERE stok < 10";
                        $result = mysqli_query($koneksi, $query);
                        $low_stock = mysqli_fetch_assoc($result)['total'];
                        ?>
                        <div class="dropdown for-notification">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="notification" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-bell"></i>
                                <?php if($low_stock > 0): ?>
                                <span class="count bg-danger"><?php echo $low_stock; ?></span>
                                <?php endif; ?>
                            </button>
                            <div class="dropdown-menu" aria-labelledby="notification">
                                <p class="red">Notifikasi</p>
                                <?php if($low_stock > 0): ?>
                                <a class="dropdown-item media" href="barang.php">
                                    <i class="fa fa-exclamation-triangle text-warning"></i>
                                    <p><?php echo $low_stock; ?> barang stok rendah</p>
                                </a>
                                <?php else: ?>
                                <a class="dropdown-item media" href="#">
                                    <i class="fa fa-check text-success"></i>
                                    <p>Tidak ada notifikasi</p>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Current Time Display - MODIFIED -->
                        <div class="dropdown for-message">
                            <button class="btn-time dropdown-toggle" type="button" id="timeDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-clock-o"></i>
                                <span class="time-display" id="currentTimeSmall"><?php echo date('H:i'); ?></span>
                            </button>
                            <div class="dropdown-menu time-dropdown" aria-labelledby="timeDropdown">
                                <p class="red">Waktu Saat Ini</p>
                                
                                <div class="time-item">
                                    <span class="time-label">
                                        <i class="fa fa-calendar"></i>Tanggal
                                    </span>
                                    <span class="time-value"><?php echo date('d M Y'); ?></span>
                                </div>
                                
                                <div class="time-item">
                                    <span class="time-label">
                                        <i class="fa fa-clock-o"></i>Jam
                                    </span>
                                    <span class="time-value" id="currentTimeDetail"><?php echo date('H:i:s'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle active" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img class="user-avatar rounded-circle" src="images/cartoon.jpg" alt="User Avatar">
                        </a>

                        <div class="user-menu dropdown-menu">
                            <a class="nav-link" href="profile.php"><i class="fa fa-user"></i>My Profile</a>
                            <a class="nav-link" href="#"><i class="fa fa-bell-o"></i>Notifications 
                                <?php if($low_stock > 0): ?>
                                <span class="count"><?php echo $low_stock; ?></span>
                                <?php endif; ?>
                            </a>
                            <a class="nav-link" href="pengaturan_user.php"><i class="fa fa-cog"></i>Settings</a>
                            <a class="nav-link" href="logout.php" onclick="return confirm('Yakin ingin logout?')"><i class="fa fa-power-off"></i>Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Breadcrumbs (akan diisi di masing-masing halaman) -->
        <div class="breadcrumbs" id="breadcrumbs-section">
            <!-- Breadcrumbs akan diisi di halaman masing-masing -->
        </div>

<script>
// Update current time every second
function updateCurrentTime() {
    const now = new Date();
    
    // Format waktu: HH:MM
    const hours = now.getHours().toString().padStart(2, '0');
    const minutes = now.getMinutes().toString().padStart(2, '0');
    const timeString = hours + ':' + minutes;
    
    // Format waktu lengkap: HH:MM:SS
    const seconds = now.getSeconds().toString().padStart(2, '0');
    const fullTimeString = hours + ':' + minutes + ':' + seconds;
    
    // Update small time display
    const currentTimeSmall = document.getElementById('currentTimeSmall');
    if (currentTimeSmall) {
        currentTimeSmall.textContent = timeString;
    }
    
    // Update detailed time display
    const currentTimeDetail = document.getElementById('currentTimeDetail');
    if (currentTimeDetail) {
        currentTimeDetail.textContent = fullTimeString;
    }
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Update time every second
    updateCurrentTime();
    setInterval(updateCurrentTime, 1000);
    
    // Menu toggle functionality
    const menuToggle = document.getElementById('menuToggle');
    if (menuToggle) {
        menuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            const body = document.body;
            body.classList.toggle('open');
        });
    }
    
    // Search toggle functionality
    const searchTrigger = document.querySelector('.search-trigger');
    const searchClose = document.querySelector('.search-close');
    const formInline = document.querySelector('.form-inline');
    
    if (searchTrigger && formInline) {
        searchTrigger.addEventListener('click', function(e) {
            e.preventDefault();
            formInline.style.display = 'block';
            searchTrigger.style.display = 'none';
        });
    }
    
    if (searchClose && formInline && searchTrigger) {
        searchClose.addEventListener('click', function(e) {
            e.preventDefault();
            formInline.style.display = 'none';
            searchTrigger.style.display = 'block';
        });
    }
});
</script>