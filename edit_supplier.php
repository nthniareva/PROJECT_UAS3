<?php
require 'config/koneksi.php';

// Mulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ambil ID supplier dari URL
$id_supplier = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_supplier <= 0) {
    $_SESSION['error'] = "Supplier tidak ditemukan!";
    header("Location : supplier.php");
    exit();
}

// Ambil data supplier dari database
$query = "SELECT * FROM supplier WHERE id_supplier = '$id_supplier'";
$result = mysqli_query($koneksi, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = "Supplier tidak ditemukan!";
    header("Location: supplier.php");
    exit();
}

$supplier = mysqli_fetch_assoc($result);

// Proses form edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_supplier = mysqli_real_escape_string($koneksi, trim($_POST['nama_supplier'] ?? ''));
    $telepon = mysqli_real_escape_string($koneksi, trim($_POST['telepon'] ?? ''));
    $email = mysqli_real_escape_string($koneksi, trim($_POST['email'] ?? ''));
    $alamat = mysqli_real_escape_string($koneksi, trim($_POST['alamat'] ?? ''));
    
    // Validasi input
    $errors = [];
    
    if (empty($nama_supplier)) {
        $errors[] = "Nama supplier wajib diisi!";
    }
    
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid!";
    }
    
    if (!empty($telepon) && !preg_match('/^[0-9+\-\s]+$/', $telepon)) {
        $errors[] = "Nomor telepon hanya boleh berisi angka dan tanda + atau -";
    }
    
    // Jika tidak ada error, update data
    if (empty($errors)) {
        $update_query = "UPDATE supplier SET 
                        nama_supplier = '$nama_supplier',
                        telepon = '$telepon',
                        email = '$email',
                        alamat = '$alamat',
                        updated_at = NOW()
                        WHERE id_supplier = '$id_supplier'";
        
        if (mysqli_query($koneksi, $update_query)) {
            $_SESSION['success'] = "Supplier berhasil diperbarui!";
            header("Location: supplier.php");
            exit();
        } else {
            $_SESSION['error'] = "Gagal memperbarui supplier: " . mysqli_error($koneksi);
        }
    } else {
        $_SESSION['error'] = implode("<br>", $errors);
    }
}

include 'header.php';
$page_title = "Edit Supplier";
?>

<style>
    /* Custom colors based on the Master Data Pelanggan design */
    .content {
        background-color: #f5f7fb;
    }
    
    .card {
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #e0e6ed;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
    }
    
    .card-header {
        background-color: #5b6be8; /* Blue from the design */
        border-bottom: 1px solid #4a5bd8;
    }
    
    .card-header h5 {
        color: white;
        font-weight: 600;
        font-size: 1.2rem;
    }
    
    .card-header i {
        background-color: rgba(255, 255, 255, 0.15);
        padding: 8px 10px;
        border-radius: 6px;
        margin-right: 10px;
        font-size: 0.9rem;
    }
    
    .card-body {
        background-color: #FFFFFF;
        padding: 25px;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-control {
        border: 1px solid #d5d9e2;
        border-radius: 6px;
        padding: 10px 15px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        background-color: white;
        color: #333;
    }
    
    .form-control:focus {
        border-color: #5b6be8;
        box-shadow: 0 0 0 2px rgba(91, 107, 232, 0.15);
        background-color: white;
    }
    
    .btn-success {
        background-color: #5b6be8; /* Same blue as header */
        border: 1px solid #4a5bd8;
        padding: 10px 25px;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.2s ease;
        color: white;
        font-size: 0.95rem;
    }
    
    .btn-success:hover {
        background-color: #4a5bd8;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(91, 107, 232, 0.2);
        color: white;
    }
    
    .btn-secondary {
        background-color: #6c757d;
        border: 1px solid #5c636a;
        padding: 10px 25px;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.2s ease;
        color: white;
        font-size: 0.95rem;
    }
    
    .btn-secondary:hover {
        background-color: #5c636a;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(108, 117, 125, 0.2);
        color: white;
    }
    
    label {
        color: #2c3e50; /* Dark blue-gray from the design */
        font-weight: 600;
        margin-bottom: 6px;
        font-size: 0.95rem;
    }
    
    .text-danger {
        color: #e74c3c !important; /* Red from the design */
        font-weight: bold;
    }
    
    .form-control::placeholder {
        color: #a0aec0;
        font-size: 0.9rem;
    }
    
    textarea.form-control {
        min-height: 90px;
        resize: vertical;
    }
    
    /* Font styling to match the design */
    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        color: #333;
    }
    
    .font-weight-bold {
        color: #2c3e50;
    }
    
    /* Button icons */
    .btn i {
        margin-right: 6px;
        font-size: 0.9rem;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-body {
            padding: 20px;
        }
        
        .btn {
            width: 100%;
            margin-bottom: 10px;
            margin-left: 0 !important;
        }
        
        .ml-2 {
            margin-left: 0 !important;
        }
    }
    
    /* Input focus label effect */
    .form-group:focus-within label {
        color: #5b6be8;
    }
</style>

<div class="content">
    <div class="animated fadeIn">
        <!-- Notifikasi -->
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa fa-exclamation-circle mr-2"></i>
                <?php 
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>
        
        <!-- Card Form -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow border-0">
                    <div class="card-header text-white py-3">
                        <h5 class="mb-0"><i class="fa fa-edit mr-2"></i> Edit Supplier</h5>
                    </div>
                    
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nama_supplier" class="font-weight-bold">Nama Supplier <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="nama_supplier" 
                                               name="nama_supplier" required 
                                               placeholder="Masukkan nama supplier"
                                               value="<?php echo htmlspecialchars($supplier['nama_supplier']); ?>">
                                        <div class="form-text">ID Supplier: SUP-<?php echo str_pad($supplier['id_supplier'], 4, '0', STR_PAD_LEFT); ?></div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="telepon" class="font-weight-bold">Telepon/WhatsApp</label>
                                        <input type="text" class="form-control" id="telepon" 
                                               name="telepon" 
                                               placeholder="Contoh: 081234567890"
                                               value="<?php echo htmlspecialchars($supplier['telepon']); ?>">
                                        <div class="form-text">Nomor yang dapat dihubungi</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email" class="font-weight-bold">Email</label>
                                        <input type="email" class="form-control" id="email" 
                                               name="email" 
                                               placeholder="Contoh: supplier@email.com"
                                               value="<?php echo htmlspecialchars($supplier['email']); ?>">
                                        <div class="form-text">Alamat email aktif supplier</div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="alamat" class="font-weight-bold">Alamat</label>
                                        <textarea class="form-control" id="alamat" name="alamat" 
                                                  rows="4" placeholder="Masukkan alamat lengkap"><?php echo htmlspecialchars($supplier['alamat']); ?></textarea>
                                        <div class="form-text">Alamat lengkap termasuk kota dan kode pos</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa fa-save mr-1"></i> Simpan Perubahan
                                    </button>
                                    <a href="supplier.php" class="btn btn-secondary ml-2">
                                        <i class="fa fa-times mr-1"></i> Batal
                                    </a>
                                    <button type="reset" class="btn btn-outline-secondary ml-2">
                                        <i class="fa fa-redo mr-1"></i> Reset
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

<?php include 'footer.php'; 
include 'sidebar.php'; 
?>