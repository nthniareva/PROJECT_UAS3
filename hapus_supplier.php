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
    header("Location: supplier.php");
    exit();
}

// Ambil data supplier untuk informasi
$query = "SELECT * FROM supplier WHERE id_supplier = '$id_supplier'";
$result = mysqli_query($koneksi, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = "Supplier tidak ditemukan!";
    header("Location: supplier.php");
    exit();
}

$supplier = mysqli_fetch_assoc($result);

// Proses penghapusan jika konfirmasi dari form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $confirm = isset($_POST['confirm']) ? $_POST['confirm'] : '';
    
    if ($confirm === 'yes') {
        // Hapus langsung
        $delete_query = "DELETE FROM supplier WHERE id_supplier = '$id_supplier'";
        
        if (mysqli_query($koneksi, $delete_query)) {
            $_SESSION['success'] = "Supplier berhasil dihapus!";
            header("Location: supplier.php");
            exit();
        } else {
            $_SESSION['error'] = "Gagal menghapus supplier: " . mysqli_error($koneksi);
            header("Location: supplier.php");
            exit();
        }
    } else {
        $_SESSION['info'] = "Penghapusan supplier dibatalkan.";
        header("Location: supplier.php");
        exit();
    }
}

include 'header.php';
$page_title = "Hapus Supplier";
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
        width: 95%;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .card-header {
        background-color: #3498db; /* Blue consistent with other pages */
        border-bottom: 1px solid #2980b9;
        padding: 25px 30px !important;
    }
    
    .card-header h5 {
        color: white;
        font-weight: 600;
        font-size: 1.4rem;
    }
    
    .card-header i {
        background-color: rgba(255, 255, 255, 0.15);
        padding: 10px 12px;
        border-radius: 6px;
        margin-right: 10px;
        font-size: 1.1rem;
    }
    
    .card-body {
        background-color: #FFFFFF;
        padding: 35px 40px;
    }
    
    .alert-danger {
        background-color: #f8d7da;
        border-color: #f5c6cb;
        color: #721c24;
        border-radius: 6px;
        padding: 20px;
        margin-bottom: 25px;
        font-size: 1.05rem;
    }
    
    .alert-warning {
        background-color: #fff3cd;
        border-color: #ffeaa7;
        color: #856404;
        border-radius: 6px;
        padding: 20px;
        margin-bottom: 25px;
    }
    
    .supplier-info {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 25px 30px;
        margin-bottom: 30px;
        border-left: 5px solid #3498db; /* Blue consistent */
    }
    
    .info-item {
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        font-size: 1.05rem;
    }
    
    .info-item i {
        width: 25px;
        margin-right: 15px;
        color: #6c757d;
        font-size: 1.1rem;
    }
    
    .info-label {
        font-weight: 600;
        color: #495057;
        min-width: 150px;
        font-size: 1.05rem;
    }
    
    .info-value {
        color: #212529;
        font-size: 1.05rem;
        flex: 1;
    }
    
    .btn-danger {
        background-color: #e74c3c;
        border: 1px solid #c0392b;
        padding: 12px 35px;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.2s ease;
        color: white;
        font-size: 1.05rem;
        min-width: 200px;
    }
    
    .btn-danger:hover {
        background-color: #c0392b;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(231, 76, 60, 0.2);
        color: white;
    }
    
    .btn-secondary {
        background-color: #6c757d;
        border: 1px solid #5c636a;
        padding: 12px 35px;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.2s ease;
        color: white;
        font-size: 1.05rem;
        min-width: 150px;
    }
    
    .btn-secondary:hover {
        background-color: #5c636a;
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(108, 117, 125, 0.2);
        color: white;
    }
    
    .warning-message {
        background-color: #fff3cd;
        border: 1px solid #ffeaa7;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 25px;
        color: #856404;
        font-size: 1.05rem;
    }
    
    .warning-message i {
        color: #ffc107;
        margin-right: 10px;
        font-size: 1.2rem;
    }
    
    .form-check {
        padding-left: 2.5rem;
        margin: 25px 0;
    }
    
    .form-check-input {
        width: 1.5em;
        height: 1.5em;
        margin-top: 0.25em;
        margin-left: -2.5rem;
    }
    
    .form-check-label {
        font-size: 1.1rem;
        font-weight: 500;
        color: #495057;
        padding-top: 0.25em;
    }
    
    .btn {
        margin: 10px 5px;
    }
    
    .row.mt-4 {
        margin-top: 40px !important;
        padding-top: 25px;
        border-top: 1px solid #dee2e6;
    }
    
    .supplier-info h6 {
        font-size: 1.3rem;
        margin-bottom: 25px;
        color: #3498db; /* Blue consistent */
    }
    
    .animated.fadeIn {
        padding: 20px 0;
    }
    
    .alert-danger i,
    .alert-warning i {
        font-size: 1.3rem;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card {
            width: 98%;
        }
        
        .card-body {
            padding: 20px 15px;
        }
        
        .info-item {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .info-label {
            min-width: auto;
            margin-bottom: 5px;
        }
        
        .btn-danger,
        .btn-secondary {
            width: 100%;
            margin: 5px 0;
        }
        
        .form-check {
            padding-left: 2rem;
        }
        
        .form-check-input {
            margin-left: -2rem;
        }
    }
</style>

<div class="content">
    <div class="animated fadeIn">
        <!-- Card Form -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow border-0">
                    <div class="card-header text-white py-3">
                        <h5 class="mb-0"><i class="fa fa-trash mr-2"></i> Hapus Supplier</h5>
                    </div>
                    
                    <div class="card-body">
                        <div class="alert-danger">
                            <i class="fa fa-exclamation-circle mr-2"></i>
                            <strong>Peringatan!</strong> Tindakan ini akan menghapus supplier secara permanen dari database.
                            Data yang sudah dihapus tidak dapat dikembalikan.
                        </div>
                        
                        <!-- Informasi Supplier -->
                        <div class="supplier-info">
                            <h6 class="mb-3"><i class="fa fa-info-circle mr-2"></i>Informasi Supplier yang Akan Dihapus</h6>
                            
                            <div class="info-item">
                                <i class="fa fa-tag"></i>
                                <span class="info-label">ID Supplier:</span>
                                <span class="info-value"><?php echo htmlspecialchars($supplier['id_supplier']); ?></span>
                            </div>
                            
                            <div class="info-item">
                                <i class="fa fa-user"></i>
                                <span class="info-label">Nama Supplier:</span>
                                <span class="info-value"><?php echo htmlspecialchars($supplier['nama_supplier']); ?></span>
                            </div>
                            
                            <div class="info-item">
                                <i class="fa fa-phone"></i>
                                <span class="info-label">Telepon:</span>
                                <span class="info-value"><?php echo $supplier['telepon'] ? htmlspecialchars($supplier['telepon']) : '-'; ?></span>
                            </div>
                            
                            <div class="info-item">
                                <i class="fa fa-envelope"></i>
                                <span class="info-label">Email:</span>
                                <span class="info-value"><?php echo $supplier['email'] ? htmlspecialchars($supplier['email']) : '-'; ?></span>
                            </div>
                            
                            <div class="info-item">
                                <i class="fa fa-map-marker"></i>
                                <span class="info-label">Alamat:</span>
                                <span class="info-value"><?php echo $supplier['alamat'] ? htmlspecialchars($supplier['alamat']) : '-'; ?></span>
                            </div>
                            
                            <div class="info-item">
                                <i class="fa fa-calendar"></i>
                                <span class="info-label">Tanggal Daftar:</span>
                                <span class="info-value"><?php echo date('d/m/Y H:i', strtotime($supplier['created_at'])); ?></span>
                            </div>
                        </div>
                        
                        <!-- Form Konfirmasi -->
                        <form method="POST" action="">
                            <div class="form-group">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="confirmCheck" required>
                                    <label class="form-check-label" for="confirmCheck">
                                        Saya yakin ingin menghapus supplier ini secara permanen
                                    </label>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-md-12 text-center">
                                    <input type="hidden" name="confirm" value="yes">
                                    <button type="submit" class="btn btn-danger" id="submitBtn">
                                        <i class="fa fa-trash mr-1"></i> Hapus Supplier
                                    </button>
                                    <a href="supplier.php" class="btn btn-secondary ml-2">
                                        <i class="fa fa-times mr-1"></i> Batal
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const confirmCheck = document.getElementById('confirmCheck');
    const submitBtn = document.getElementById('submitBtn');
    const form = document.querySelector('form');
    
    // Nonaktifkan tombol submit awal
    submitBtn.disabled = true;
    
    // Aktifkan tombol submit saat checkbox dicentang
    confirmCheck.addEventListener('change', function() {
        submitBtn.disabled = !this.checked;
        
        // Ubah style tombol berdasarkan status
        if (this.checked) {
            submitBtn.style.opacity = '1';
            submitBtn.style.cursor = 'pointer';
            submitBtn.style.backgroundColor = '#e74c3c';
        } else {
            submitBtn.style.opacity = '0.6';
            submitBtn.style.cursor = 'not-allowed';
            submitBtn.style.backgroundColor = '#e74c3c';
        }
    });
    
    // Set style awal untuk tombol
    submitBtn.style.opacity = '0.6';
    submitBtn.style.cursor = 'not-allowed';
    submitBtn.style.backgroundColor = '#e74c3c';
    
    // Validasi form sebelum submit
    form.addEventListener('submit', function(e) {
        if (!confirmCheck.checked) {
            e.preventDefault();
            alert('Silahkan centang konfirmasi terlebih dahulu!');
            confirmCheck.focus();
            return false;
        }
        
        const supplierName = "<?php echo addslashes($supplier['nama_supplier']); ?>";
        const supplierID = "<?php echo htmlspecialchars($supplier['id_supplier']); ?>";
        
        const message = `Apakah Anda benar-benar yakin ingin menghapus supplier?\n\nID: ${supplierID}\nNama: ${supplierName}\n\nData yang sudah dihapus tidak dapat dikembalikan!`;
        
        if (!confirm(message)) {
            e.preventDefault();
            return false;
        }
        
        // Tampilkan loading state
        submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin mr-1"></i> Menghapus...';
        submitBtn.disabled = true;
        
        return true;
    });
    
    // Handle tombol batal
    document.querySelector('.btn-secondary').addEventListener('click', function(e) {
        const confirmCancel = confirm('Apakah Anda yakin ingin membatalkan penghapusan?');
        if (!confirmCancel) {
            e.preventDefault();
        }
    });
});
</script>

<?php 
include 'sidebar.php';
include 'footer.php';
?>