<?php
session_start();
require 'config/koneksi.php';

// Debug: Cek koneksi database
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Debug: Cek jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama = isset($_POST['nama_pelanggan']) ? $koneksi->real_escape_string(trim($_POST['nama_pelanggan'])) : '';
    $telepon = isset($_POST['telepon']) ? $koneksi->real_escape_string(trim($_POST['telepon'])) : '';
    $email = isset($_POST['email']) ? $koneksi->real_escape_string(trim($_POST['email'])) : '';
    $alamat = isset($_POST['alamat']) ? $koneksi->real_escape_string(trim($_POST['alamat'])) : '';
    
    // Validasi input
    if (empty($nama)) {
        $_SESSION['error'] = "Nama pelanggan harus diisi!";
        header("Location: tambah_pelanggan.php");
        exit();
    }
    
    // Validasi email jika diisi
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Format email tidak valid!";
        header("Location: tambah_pelanggan.php");
        exit();
    }
    
    // Generate ID pelanggan
    $prefix = "PLG-";
    $query_id = "SELECT MAX(id_pelanggan) as max_id FROM pelanggan";
    $result_id = $koneksi->query($query_id);
    $row_id = $result_id->fetch_assoc();
    
    $next_id = 1;
    if ($row_id['max_id']) {
        $last_id = str_replace($prefix, "", $row_id['max_id']);
        $next_id = intval($last_id) + 1;
    }
    $id_pelanggan = $prefix . str_pad($next_id, 4, '0', STR_PAD_LEFT);
    
    // Query insert dengan prepared statement untuk keamanan
    $insert_query = "INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, telepon, email, alamat, created_at) 
                     VALUES (?, ?, ?, ?, ?, NOW())";
    
    $stmt = $koneksi->prepare($insert_query);
    if ($stmt) {
        $stmt->bind_param("sssss", $id_pelanggan, $nama, $telepon, $email, $alamat);
        
        if ($stmt->execute()) {
            // Redirect dengan notifikasi
            header("Location: pelanggan.php?notif=tambah&id=" . $next_id);
            exit();
        } else {
            $_SESSION['error'] = "Gagal menambahkan pelanggan: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $_SESSION['error'] = "Gagal mempersiapkan query: " . $koneksi->error;
        
        // Fallback: Coba dengan query biasa
        $insert_query_fallback = "INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, telepon, email, alamat, created_at) 
                                 VALUES ('$id_pelanggan', '$nama', '$telepon', '$email', '$alamat', NOW())";
        
        if ($koneksi->query($insert_query_fallback)) {
            // Redirect dengan notifikasi (fallback)
            header("Location: pelanggan.php?notif=tambah&id=" . $next_id);
            exit();
        } else {
            $_SESSION['error'] = "Gagal menambahkan pelanggan (fallback): " . $koneksi->error;
        }
    }
    
    header("Location: tambah_pelanggan.php");
    exit();
}

$page_title = "Tambah Data Pelanggan";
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
                                <li class="active">Tambah Pelanggan</li>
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
                                <strong class="card-title">Tambah Data Pelanggan Baru</strong>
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
                            <form method="POST" action="" id="formTambahPelanggan">
                                <div class="row">
                                    <!-- Nama Pelanggan -->
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="nama_pelanggan">Nama Pelanggan *</label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="nama_pelanggan" 
                                                   name="nama_pelanggan" 
                                                   placeholder="Masukkan nama lengkap pelanggan"
                                                   required
                                                   autofocus>
                                            <small class="form-text text-muted">Contoh: John Doe</small>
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
                                                   placeholder="pelanggan@example.com">
                                            <small class="form-text text-muted">Contoh: pelanggan@example.com</small>
                                        </div>
                                    </div>
                                    
                                    <!-- ID Pelanggan (Auto Generated) -->
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="id_pelanggan">ID Pelanggan</label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="id_pelanggan" 
                                                   value="AUTO GENERATED" 
                                                   readonly>
                                            <small class="form-text text-muted">ID akan dibuat otomatis oleh sistem</small>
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
                                                      placeholder="Jl. Contoh No. 123, Kota, Provinsi"></textarea>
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
                                        <li>ID Pelanggan akan dibuat otomatis oleh sistem</li>
                                        <li>Pastikan data yang dimasukkan valid sebelum disimpan</li>
                                    </ul>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save mr-2"></i> Simpan Pelanggan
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
    const form = document.getElementById('formTambahPelanggan');
    const namaInput = document.getElementById('nama_pelanggan');
    const emailInput = document.getElementById('email');
    const teleponInput = document.getElementById('telepon');
    
    // Fokus ke input nama
    if (namaInput) {
        namaInput.focus();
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
            if (!confirm('Simpan data pelanggan ini?')) {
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