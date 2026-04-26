<?php 
// ========== BAGIAN 1: SEMUA PHP MURNI ==========
ob_start(); // LINE PENTING: Mulai output buffering
session_start();
require 'config/koneksi.php';

// Handle form submission - HARUS SEBELUM OUTPUT APAPUN
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST['nama_kategori'])) {
        $kategori_baru = $koneksi->real_escape_string(trim($_POST['nama_kategori']));
        
        // Validasi input
        if(empty($kategori_baru)) {
            $_SESSION['error'] = 'Nama kategori tidak boleh kosong!';
            header("Location: tambah_kategori.php");
            exit();
        } else {
            // Cek apakah kategori sudah ada
            $check = $koneksi->query("SELECT DISTINCT kategori FROM barang WHERE kategori = '$kategori_baru'");
            
            if($check->num_rows > 0) {
                $_SESSION['info'] = 'Kategori "' . $kategori_baru . '" sudah ada dalam sistem.';
                header("Location: tambah_kategori.php");
                exit();
            } else {
                // Generate kode barang unik
                $timestamp = time();
                $random = rand(1000, 9999);
                $kode_unik = 'KAT_' . $timestamp . '_' . $random;
                
                // INSERT kategori baru
                $query = $koneksi->query("INSERT INTO barang (kode_barang, nama_barang, kategori, harga, stok, deskripsi, created_at) 
                                        VALUES ('$kode_unik', 'Kategori: $kategori_baru', '$kategori_baru', 0, 0, 'Kategori Barang: $kategori_baru', NOW())");
                
                if($query) {
                    $_SESSION['success'] = 'Kategori "' . $kategori_baru . '" berhasil ditambahkan!';
                    header("Location: kategori.php");
                    exit();
                } else {
                    $_SESSION['error'] = 'Gagal menambahkan kategori. Error: ' . $koneksi->error;
                    header("Location: tambah_kategori.php");
                    exit();
                }
            }
        }
    }
}

// Cek pesan error/success
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$info = isset($_SESSION['info']) ? $_SESSION['info'] : '';

// Hapus session setelah ditampilkan
unset($_SESSION['error']);
unset($_SESSION['success']);
unset($_SESSION['info']);

// SEKARANG BARU INCLUDE HEADER
include 'header.php';
$page_title = "Tambah Kategori";
?>

<!-- SIDEBAR -->
<?php include 'sidebar.php'; ?>

    <div class="breadcrumbs">
        <div class="breadcrumbs-inner">
            <div class="row m-0">
                <div class="col-sm-4">
                    <div class="page-header float-left">
                        <div class="page-title">
                            <h1>Master Data</h1>
                        </div>
                    </div>
                </div>
                <div class="col-sm-8">
                    <div class="page-header float-right">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="dashboard.php">Dashboard</a></li>
                                <li><a href="kategori.php">Kategori</a></li>
                                <li class="active">Tambah Kategori</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="animated fadeIn">
            <!-- Main Content Card -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <strong class="card-title">
                                <i class="fa fa-plus mr-2"></i> Tambah Kategori Barang
                            </strong>
                            <a href="kategori.php" class="btn btn-secondary btn-sm float-right">
                                <i class="fa fa-arrow-left mr-1"></i> Kembali
                            </a>
                        </div>
                        
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <?php if($error): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
                                        <strong>Kesalahan!</strong> <?= htmlspecialchars($error) ?>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if($success): ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
                                        <strong>Sukses!</strong> <?= htmlspecialchars($success) ?>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if($info): ?>
                                    <div class="alert alert-info alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
                                        <strong>Informasi!</strong> <?= htmlspecialchars($info) ?>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <!-- Form Input -->
                                    <div class="form-container">
                                        <form method="post" action="tambah_kategori.php" id="formTambahKategori">
                                            <div class="form-group">
                                                <label for="nama_kategori" class="form-label">
                                                    <i class="fa fa-tag mr-1 text-primary"></i> Nama Kategori
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">
                                                            <i class="fa fa-tags"></i>
                                                        </span>
                                                    </div>
                                                    <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" 
                                                           placeholder="Masukkan nama kategori" required autofocus>
                                                </div>
                                                <small class="form-text text-muted">
                                                    Contoh: Elektronik, Pakaian, Makanan, Alat Tulis
                                                </small>
                                            </div>
                                            
                                            <div class="row mt-4">
                                                <div class="col-md-12">
                                                    <div class="d-flex justify-content-between">
                                                        <button type="submit" class="btn btn-primary px-4">
                                                            <i class="fa fa-save mr-1"></i> Simpan Kategori
                                                        </button>
                                                        <a href="kategori.php" class="btn btn-outline-secondary px-4">
                                                            <i class="fa fa-times mr-1"></i> Batal
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <!-- Informasi Tambahan -->
                                    <div class="info-card">
                                        <div class="card border-left-primary shadow h-100 py-2">
                                            <div class="card-body">
                                                <div class="row no-gutters align-items-center">
                                                    <div class="col mr-2">
                                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                            <i class="fa fa-info-circle mr-1"></i> Panduan Pengisian
                                                        </div>
                                                        <div class="mb-0">
                                                            <ul class="list-unstyled mt-3 mb-4">
                                                                <li class="mb-2">
                                                                    <i class="fa fa-check-circle text-success mr-2"></i>
                                                                    <small>Nama harus unik dan belum ada</small>
                                                                </li>
                                                                <li class="mb-2">
                                                                    <i class="fa fa-check-circle text-success mr-2"></i>
                                                                    <small>Minimal 2 karakter</small>
                                                                </li>
                                                                <li class="mb-2">
                                                                    <i class="fa fa-check-circle text-success mr-2"></i>
                                                                    <small>Mudah diingat dan dipahami</small>
                                                                </li>
                                                                <li class="mb-2">
                                                                    <i class="fa fa-check-circle text-success mr-2"></i>
                                                                    <small>Menggunakan huruf kapital awal</small>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Catatan -->
                                        <div class="alert alert-light border mt-3">
                                            <p class="mb-1"><strong><i class="fa fa-exclamation-triangle text-warning mr-1"></i> Catatan:</strong></p>
                                            <ul class="mb-0 pl-3">
                                                <li><small>Kode kategori dibuat otomatis</small></li>
                                                <li><small>Dapat digunakan untuk filter barang</small></li>
                                                <li><small>Memudahkan pengelolaan stok</small></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="clearfix"></div>

    <footer class="site-footer">
        <div class="footer-inner bg-white">
            <div class="row">
                <div class="col-sm-6">
                    Copyright &copy; 2024 Sistem Pemesanan Barang
                </div>
                <div class="col-sm-6 text-right">
                    Developed by <a href="#">Tim Developer</a>
                </div>
            </div>
        </div>
    </footer>

</div><!-- /#right-panel -->

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
<script src="assets/js/main.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log("🚀 Tambah kategori system initialized...");
    
    // Auto-focus ke input nama
    document.getElementById('nama_kategori').focus();
    
    // Validasi form sebelum submit
    document.getElementById('formTambahKategori').addEventListener('submit', function(e) {
        const nama = document.getElementById('nama_kategori').value.trim();
        
        // Validasi nama tidak boleh kosong
        if (!nama) {
            e.preventDefault();
            alert('Nama kategori harus diisi!');
            document.getElementById('nama_kategori').focus();
            return;
        }
        
        // Validasi minimal 2 karakter
        if (nama.length < 2) {
            e.preventDefault();
            alert('Nama kategori minimal 2 karakter!');
            document.getElementById('nama_kategori').focus();
            return;
        }
        
        // Validasi karakter tidak valid
        if (/[<>]/.test(nama)) {
            e.preventDefault();
            alert('Nama kategori mengandung karakter tidak valid!');
            document.getElementById('nama_kategori').focus();
            return;
        }
        
        // Konfirmasi sebelum submit
        if (!confirm('Simpan kategori "' + nama + '" ini?')) {
            e.preventDefault();
        }
    });
    
    // Hapus parameter notifikasi dari URL setelah 5 detik
    setTimeout(function() {
        if (window.location.search.includes('notif=')) {
            history.replaceState({}, document.title, window.location.pathname);
        }
    }, 5000);
    
    console.log("✅ Tambah kategori system ready!");
});
</script>

<?php include 'footer.php';?>