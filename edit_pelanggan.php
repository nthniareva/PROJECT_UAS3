<?php
session_start();
require 'config/koneksi.php';

// Ambil ID dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Jika tidak ada ID, redirect ke halaman pelanggan
if ($id == 0) {
    $_SESSION['error'] = "ID pelanggan tidak valid!";
    header("Location: pelanggan.php");
    exit();
}

// Ambil data pelanggan berdasarkan ID
$query = "SELECT * FROM pelanggan WHERE id_pelanggan = $id";
$result = $koneksi->query($query);
$pelanggan = $result->fetch_assoc();

// Jika data tidak ditemukan
if (!$pelanggan) {
    $_SESSION['error'] = "Data pelanggan tidak ditemukan!";
    header("Location: pelanggan.php");
    exit();
}

// Proses update data jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $koneksi->real_escape_string($_POST['nama_pelanggan']);
    $telepon = $koneksi->real_escape_string($_POST['telepon']);
    $email = $koneksi->real_escape_string($_POST['email']);
    $alamat = $koneksi->real_escape_string($_POST['alamat']);
    
    // Validasi input
    if (empty($nama)) {
        $_SESSION['error'] = "Nama pelanggan harus diisi!";
        header("Location: edit_pelanggan.php?id=$id");
        exit();
    }
    
    // Validasi email jika diisi
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Format email tidak valid!";
        header("Location: edit_pelanggan.php?id=$id");
        exit();
    }
    
    // Query update
    $update_query = "UPDATE pelanggan SET 
                    nama_pelanggan = '$nama',
                    telepon = '$telepon',
                    email = '$email',
                    alamat = '$alamat'
                    WHERE id_pelanggan = $id";
    
    if ($koneksi->query($update_query)) {
        // Redirect dengan notifikasi
        header("Location: pelanggan.php?notif=edit&id=" . $pelanggan['id_pelanggan']);
        exit();
    } else {
        $_SESSION['error'] = "Gagal memperbarui data: " . $koneksi->error;
        header("Location: edit_pelanggan.php?id=$id");
        exit();
    }
}

$page_title = "Edit Data Pelanggan";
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
                                <li><a href="pelanggan.php">Pelanggan</a></li>
                                <li class="active">Edit Pelanggan</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="animated fadeIn">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="card-title">Edit Data Pelanggan</strong>
                            </div>
                            <div>
                                <a href="pelanggan.php" class="btn btn-secondary btn-sm">
                                    <i class="fa fa-arrow-left mr-1"></i> Kembali ke Daftar
                                </a>
                            </div>
                        </div>
                        
                        <div class="card-body">
                            <!-- Pesan Error/Success -->
                            <?php if(isset($_SESSION['error'])): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Kesalahan!</strong> <?php echo $_SESSION['error']; ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <?php unset($_SESSION['error']); ?>
                            <?php endif; ?>
                            
                            <?php if(isset($_SESSION['success'])): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <strong>Sukses!</strong> <?php echo $_SESSION['success']; ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <?php unset($_SESSION['success']); ?>
                            <?php endif; ?>
                            
                            <!-- Form -->
                            <form method="POST" action="" id="formEditPelanggan">
                                <div class="row">
                                    <!-- Nama Pelanggan -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="nama_pelanggan">Nama Pelanggan *</label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="nama_pelanggan" 
                                                   name="nama_pelanggan" 
                                                   value="<?= htmlspecialchars($pelanggan['nama_pelanggan']) ?>"
                                                   required
                                                   autofocus>
                                            <small class="form-text text-muted">Masukkan nama lengkap pelanggan</small>
                                        </div>
                                    </div>
                                    
                                    <!-- Telepon -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="telepon">Telepon/WhatsApp</label>
                                            <input type="tel" 
                                                   class="form-control" 
                                                   id="telepon" 
                                                   name="telepon" 
                                                   value="<?= htmlspecialchars($pelanggan['telepon'] ?? '') ?>"
                                                   placeholder="081234567890"
                                                   pattern="[0-9+]{10,15}">
                                            <small class="form-text text-muted">Contoh: 081234567890</small>
                                        </div>
                                    </div>
                                    
                                    <!-- Email -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <input type="email" 
                                                   class="form-control" 
                                                   id="email" 
                                                   name="email" 
                                                   value="<?= htmlspecialchars($pelanggan['email'] ?? '') ?>"
                                                   placeholder="pelanggan@example.com">
                                            <small class="form-text text-muted">Contoh: pelanggan@example.com</small>
                                        </div>
                                    </div>
                                    
                                    <!-- ID Pelanggan (Read Only) -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="id_pelanggan">ID Pelanggan</label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="id_pelanggan" 
                                                   value="PLG-<?= str_pad($pelanggan['id_pelanggan'], 4, '0', STR_PAD_LEFT) ?>" 
                                                   readonly>
                                            <small class="form-text text-muted">ID otomatis, tidak dapat diubah</small>
                                        </div>
                                    </div>
                                    
                                    <!-- Alamat -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="alamat">Alamat Lengkap</label>
                                            <textarea class="form-control" 
                                                      id="alamat" 
                                                      name="alamat" 
                                                      rows="4"
                                                      placeholder="Jl. Contoh No. 123, Kota, Provinsi"><?= htmlspecialchars($pelanggan['alamat'] ?? '') ?></textarea>
                                            <small class="form-text text-muted">Alamat lengkap pelanggan</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Info Box -->
                                <div class="alert alert-info">
                                    <i class="fa fa-info-circle mr-2"></i>
                                    <strong>Informasi:</strong> 
                                    <ul class="mb-0 mt-2">
                                        <li>Hanya kolom dengan tanda * yang wajib diisi</li>
                                        <li>ID Pelanggan tidak dapat diubah karena dibuat otomatis</li>
                                        <li>Pastikan data yang dimasukkan valid sebelum disimpan</li>
                                        <li>Pelanggan terdaftar sejak: <?= date('d F Y H:i', strtotime($pelanggan['created_at'])) ?></li>
                                    </ul>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save mr-2"></i> Simpan Perubahan
                                    </button>
                                    <a href="pelanggan.php" class="btn btn-secondary">
                                        <i class="fa fa-times mr-2"></i> Batal
                                    </a>
                                </div>
                            </form>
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
    const form = document.getElementById('formEditPelanggan');
    const namaInput = document.getElementById('nama_pelanggan');
    const emailInput = document.getElementById('email');
    const teleponInput = document.getElementById('telepon');
    
    // Fokus ke input nama
    if (namaInput) {
        namaInput.focus();
        namaInput.select();
    }
    
    // Form submission validation
    if (form) {
        form.addEventListener('submit', function(e) {
            const nama = namaInput.value.trim();
            const email = emailInput.value.trim();
            const telepon = teleponInput.value.trim();
            
            // Validasi nama
            if (!nama || nama.length < 2) {
                e.preventDefault();
                alert('Nama pelanggan minimal 2 karakter!');
                namaInput.focus();
                return;
            }
            
            // Validasi email jika diisi
            if (email && !validateEmail(email)) {
                e.preventDefault();
                alert('Format email tidak valid!');
                emailInput.focus();
                return;
            }
            
            // Validasi telepon jika diisi
            if (telepon && !validateTelepon(telepon)) {
                e.preventDefault();
                alert('Format telepon tidak valid (10-15 angka)!');
                teleponInput.focus();
                return;
            }
            
            // Konfirmasi sebelum submit
            if (!confirm('Simpan perubahan data pelanggan ini?')) {
                e.preventDefault();
            }
        });
    }
    
    // Validation functions
    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    function validateTelepon(telepon) {
        const teleponRegex = /^[0-9+]{10,15}$/;
        return teleponRegex.test(telepon);
    }
    
    // Auto hide alerts after 5 seconds
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.parentNode.removeChild(alert);
                }
            }, 500);
        });
    }, 5000);
});
</script>
</body>
</html>