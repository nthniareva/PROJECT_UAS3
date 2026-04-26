<?php
session_start();
require 'config/koneksi.php';

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// Set page title
$page_title = "Edit Kategori Barang";

// Ambil kategori dari URL
$kategori_lama = isset($_GET['kategori']) ? $koneksi->real_escape_string($_GET['kategori']) : '';

if(empty($kategori_lama)) {
    $_SESSION['error'] = 'Kategori tidak ditemukan!';
    header("Location: kategori.php");
    exit();
}

// Hitung jumlah barang dengan kategori ini
$count_query = $koneksi->query("SELECT COUNT(*) as count FROM barang WHERE kategori = '$kategori_lama' AND nama_barang NOT LIKE 'Kategori: %'");
$count_result = $count_query->fetch_assoc();
$jumlah_barang = $count_result['count'];

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST['nama_kategori']) && isset($_POST['kategori_lama'])) {
        $kategori_lama_post = $koneksi->real_escape_string($_POST['kategori_lama']);
        $kategori_baru = $koneksi->real_escape_string(trim($_POST['nama_kategori']));
        
        // Validasi input
        if(empty($kategori_baru)) {
            $_SESSION['error'] = 'Nama kategori baru tidak boleh kosong!';
            header("Location: edit_kategori.php?kategori=" . urlencode($kategori_lama_post));
            exit();
        } elseif($kategori_lama_post == $kategori_baru) {
            $_SESSION['info'] = 'Tidak ada perubahan yang dilakukan.';
            header("Location: kategori.php");
            exit();
        } else {
            // Cek apakah kategori baru sudah ada
            $check = $koneksi->query("SELECT DISTINCT kategori FROM barang WHERE kategori = '$kategori_baru'");
            
            if($check && $check->num_rows > 0) {
                $_SESSION['error'] = 'Kategori "' . $kategori_baru . '" sudah ada. Gunakan nama lain.';
                header("Location: edit_kategori.php?kategori=" . urlencode($kategori_lama_post));
                exit();
            } else {
                // Update semua barang dengan kategori lama menjadi kategori baru
                $query = $koneksi->query("UPDATE barang SET kategori = '$kategori_baru' WHERE kategori = '$kategori_lama_post'");
                
                if($query) {
                    $_SESSION['success'] = 'Kategori berhasil diperbarui dari "' . $kategori_lama_post . '" menjadi "' . $kategori_baru . '"!';
                    header("Location: kategori.php");
                    exit();
                } else {
                    $error_msg = $koneksi->error;
                    $_SESSION['error'] = 'Gagal memperbarui kategori: ' . $error_msg;
                    error_log("Update error: $error_msg");
                    header("Location: edit_kategori.php?kategori=" . urlencode($kategori_lama_post));
                    exit();
                }
            }
        }
    } else {
        $_SESSION['error'] = 'Data tidak lengkap!';
        header("Location: edit_kategori.php?kategori=" . urlencode($kategori_lama));
        exit();
    }
}

include 'header.php';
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
                                <li><a href="kategori.php">Master</a></li>
                                <li><a href="kategori.php">Kategori</a></li>
                                <li class="active">Edit Kategori</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="animated fadeIn">
            <!-- Tampilkan pesan sukses/error dari session -->
            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
                <strong>Sukses!</strong> <?= $_SESSION['success'] ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php unset($_SESSION['success']); endif; ?>

            <?php if (isset($_SESSION['info'])): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
                <strong>Info!</strong> <?= $_SESSION['info'] ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php unset($_SESSION['info']); endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
                <strong>Kesalahan!</strong> <?= $_SESSION['error'] ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php unset($_SESSION['error']); endif; ?>

            <!-- Main Content Card -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <strong class="card-title">
                                <i class="fa fa-edit mr-2"></i>Edit Kategori
                            </strong>
                            <a href="kategori.php" class="btn btn-secondary btn-sm float-right">
                                <i class="fa fa-arrow-left mr-1"></i> Kembali
                            </a>
                        </div>
                        
                        <div class="card-body">
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <div class="card border">
                                        <div class="card-body p-4">
                                            <!-- Form Edit Kategori -->
                                            <form method="POST" action="">
                                                <input type="hidden" name="kategori_lama" value="<?php echo htmlspecialchars($kategori_lama); ?>">
                                                
                                                <!-- Informasi Penting -->
                                                <div class="alert alert-warning mb-4">
                                                    <div class="d-flex align-items-start">
                                                        <div class="mr-2">
                                                            <i class="fa fa-exclamation-triangle text-warning" style="font-size: 1.2rem;"></i>
                                                        </div>
                                                        <div>
                                                            <strong>Perhatian!</strong><br>
                                                            Mengubah kategori ini akan mempengaruhi semua barang yang menggunakan kategori 
                                                            "<strong class="text-dark"><?php echo htmlspecialchars($kategori_lama); ?></strong>".
                                                            <br>
                                                            <small class="text-muted">Total <?php echo $jumlah_barang; ?> barang akan diperbarui.</small>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Input Group untuk Kategori Saat Ini -->
                                                <div class="form-group mb-4">
                                                    <label class="font-weight-bold">Kategori Saat Ini:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-light">
                                                                <i class="fa fa-tag text-primary"></i>
                                                            </span>
                                                        </div>
                                                        <input type="text" class="form-control" 
                                                               value="<?php echo htmlspecialchars($kategori_lama); ?>" 
                                                               readonly>
                                                    </div>
                                                </div>
                                                
                                                <!-- Input Group untuk Jumlah Barang -->
                                                <div class="form-group mb-4">
                                                    <label class="font-weight-bold">Jumlah Barang:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-light">
                                                                <i class="fa fa-cube text-info"></i>
                                                            </span>
                                                        </div>
                                                        <input type="text" class="form-control" 
                                                               value="<?php echo $jumlah_barang; ?> barang" 
                                                               readonly>
                                                    </div>
                                                </div>
                                                
                                                <!-- Input Group untuk Kategori Baru -->
                                                <div class="form-group mb-4">
                                                    <label for="nama_kategori" class="font-weight-bold">Nama Kategori Baru:</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-light">
                                                                <i class="fa fa-pencil text-success"></i>
                                                            </span>
                                                        </div>
                                                        <input type="text" class="form-control" id="nama_kategori" 
                                                               name="nama_kategori" 
                                                               value="<?php echo htmlspecialchars($kategori_lama); ?>" 
                                                               required
                                                               placeholder="Masukkan nama kategori baru" 
                                                               autofocus>
                                                    </div>
                                                    <small class="form-text text-muted">
                                                        <div class="d-flex align-items-center">
                                                            <i class="fa fa-info-circle mr-1"></i>
                                                            <span>Pastikan nama kategori baru belum ada dalam sistem</span>
                                                        </div>
                                                    </small>
                                                </div>
                                                
                                                <!-- Tombol Aksi -->
                                                <div class="form-group mt-5">
                                                    <div class="d-flex justify-content-between">
                                                        <a href="kategori.php" class="btn btn-secondary">
                                                            <i class="fa fa-times mr-2"></i> Batal
                                                        </a>
                                                        <button type="submit" name="update" class="btn btn-primary">
                                                            <i class="fa fa-save mr-2"></i> Simpan Perubahan
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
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

<!-- Script untuk auto-focus pada input -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fokus ke input nama kategori
    var inputKategori = document.getElementById('nama_kategori');
    if (inputKategori) {
        inputKategori.focus();
        // Select semua teks yang ada
        inputKategori.select();
    }
    
    // Validasi form sebelum submit
    var form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            var input = document.getElementById('nama_kategori');
            if (input.value.trim() === '') {
                e.preventDefault();
                alert('Nama kategori tidak boleh kosong!');
                input.focus();
            }
        });
    }
});
</script>