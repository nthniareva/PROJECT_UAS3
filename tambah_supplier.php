<?php
require 'config/koneksi.php';

// Mulai session di awal
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_supplier = mysqli_real_escape_string($koneksi, $_POST['nama_supplier']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['telepon']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    
    $query = "INSERT INTO supplier (nama_supplier, telepon, email, alamat, created_at) 
              VALUES ('$nama_supplier', '$telepon', '$email', '$alamat', NOW())";
    
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = "Supplier <strong>'$nama_supplier'</strong> berhasil ditambahkan!";
        header("Location: supplier.php");
        exit();
    } else {
        $_SESSION['error'] = "Gagal menambahkan supplier: " . mysqli_error($koneksi);
        header("Location: tambah_supplier.php");
        exit();
    }
}

include 'header.php';
$page_title = "Tambah Data Supplier";
?>

<style>
/* Konsisten dengan supplier.php dan pelanggan.php */
body {
    background-color: #f8f9fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.content.master-margin-fix {
    margin-left: 0;
    padding: 20px;
}

/* Card styling konsisten */
.card {
    border-radius: 10px;
    border: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    overflow: hidden;
}

.card-header.bg-gradient-primary {
    background-color: #3498db !important;
    border-bottom: 3px solid #2980b9;
}

.card-body.bg-light {
    background-color: #ffffff !important;
    padding: 30px !important;
}

/* Breadcrumb konsisten */
.breadcrumb {
    background-color: #eaf2f8 !important;
    border-left: 4px solid #3498db;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    padding: 12px 20px;
    margin-bottom: 25px;
}

.breadcrumb-item.active {
    color: #3498db !important;
    font-weight: 600;
}

.breadcrumb-item a {
    color: #2980b9;
    text-decoration: none;
}

.breadcrumb-item a:hover {
    color: #1c6ea4;
    text-decoration: underline;
}

/* Header icon */
.rounded-circle.bg-white {
    background-color: white !important;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
}

/* Form styling konsisten */
.form-group {
    margin-bottom: 25px;
}

.form-label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 8px;
    font-size: 14px;
}

.required {
    color: #e74c3c;
    font-weight: bold;
}

.form-control {
    border: 1px solid #ced4da;
    border-radius: 6px;
    padding: 12px 15px;
    font-size: 14px;
    transition: all 0.3s;
    background-color: #fff;
}

.form-control:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    outline: none;
}

textarea.form-control {
    min-height: 120px;
    resize: vertical;
}

.form-text {
    color: #6c757d;
    font-size: 12px;
    margin-top: 5px;
    font-style: italic;
}

/* Alert styling konsisten */
.alert {
    border-radius: 8px;
    border: none;
    padding: 15px 20px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    margin-bottom: 25px;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border-left: 4px solid #dc3545;
}

.alert-success {
    background-color: #d5edda;
    color: #155724;
    border-left: 4px solid #28a745;
}

.alert-info {
    background-color: #d1ecf1;
    color: #0c5460;
    border-left: 4px solid #17a2b8;
}

/* Info box */
.info-box {
    background-color: #f8f9fa;
    border-left: 4px solid #3498db;
    padding: 15px 20px;
    border-radius: 6px;
    margin: 25px 0;
}

/* Button styling konsisten */
.btn {
    border-radius: 6px;
    padding: 10px 20px;
    font-weight: 500;
    transition: all 0.3s;
    border: none;
    font-size: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn i {
    margin-right: 8px;
}

.btn-light {
    background-color: white;
    color: #3498db;
    border: 1px solid #e0e0e0;
}

.btn-light:hover {
    background-color: #f8f9fa;
    border-color: #3498db;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.btn-primary {
    background-color: #3498db;
    color: white;
}

.btn-primary:hover {
    background-color: #2980b9;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #5a6268;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(108, 117, 125, 0.3);
}

.btn-success {
    background-color: #28a745;
    color: white;
}

.btn-success:hover {
    background-color: #218838;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
}

/* Action footer */
.action-footer {
    border-top: 1px solid #e9ecef;
    padding-top: 20px;
    margin-top: 30px;
}

.date-info {
    background-color: #f8f9fa;
    padding: 10px 15px;
    border-radius: 6px;
    border: 1px solid #e9ecef;
    color: #6c757d;
    font-size: 14px;
}

.date-info i {
    color: #3498db;
    margin-right: 8px;
}

/* Validation styles */
.is-invalid {
    border-color: #dc3545 !important;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%23dc3545' viewBox='0 0 12 12'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

.is-valid {
    border-color: #28a745 !important;
}

.error-message {
    color: #dc3545;
    font-size: 12px;
    margin-top: 5px;
    display: none;
}

/* Responsive */
@media (max-width: 768px) {
    .content.master-margin-fix {
        padding: 15px;
    }
    
    .card-body.bg-light {
        padding: 20px !important;
    }
    
    .d-flex.justify-content-between.align-items-center {
        flex-direction: column;
        align-items: flex-start !important;
    }
    
    .d-flex.justify-content-between.align-items-center > div:last-child {
        margin-top: 15px;
        width: 100%;
    }
    
    .btn-container {
        flex-direction: column;
        width: 100%;
    }
    
    .btn {
        width: 100%;
        margin-bottom: 10px;
        text-align: center;
    }
    
    .date-info {
        width: 100%;
        margin-bottom: 15px;
        text-align: center;
    }
}
</style>

<div class="content master-margin-fix">
        <!-- Main Card -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow border-0">
                    <!-- Card Header -->
                    <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center py-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-white p-3 mr-3 shadow-sm">
                                <i class="fa fa-truck text-primary fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="mb-1"><strong>Tambah Data Supplier Baru</strong></h4>
                                <p class="mb-0 opacity-75">Isi form untuk menambahkan supplier baru ke sistem</p>
                            </div>
                        </div>
                        <div>
                            <a href="supplier.php" class="btn btn-light btn-sm shadow-sm">
                                <i class="fa fa-arrow-left mr-1"></i> Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                    
                    <!-- Card Body -->
                    <div class="card-body bg-light">
                        <!-- Pesan Error/Success -->
                        <?php if(isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-exclamation-circle fa-2x mr-3"></i>
                                    <div>
                                        <h5 class="alert-heading mb-1">Kesalahan!</h5>
                                        <p class="mb-0"><?php echo $_SESSION['error']; ?></p>
                                    </div>
                                </div>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>
                        
                        <?php if(isset($_SESSION['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-check-circle fa-2x mr-3"></i>
                                    <div>
                                        <h5 class="alert-heading mb-1">Sukses!</h5>
                                        <p class="mb-0"><?php echo $_SESSION['success']; ?></p>
                                    </div>
                                </div>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>
                        
                        <!-- Form -->
                        <form method="POST" action="" id="formTambahSupplier">
                            <div class="row">
                                <!-- Nama Supplier -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nama_supplier" class="form-label">
                                            <i class="fa fa-user mr-1 text-primary"></i> Nama Supplier <span class="required">*</span>
                                        </label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="nama_supplier" 
                                               name="nama_supplier" 
                                               placeholder="Masukkan nama lengkap supplier"
                                               required
                                               autofocus>
                                        <small class="form-text">Contoh: PT. Jaya Abadi Textile</small>
                                        <div class="error-message" id="nama_error"></div>
                                    </div>
                                </div>
                                
                                <!-- Telepon -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="telepon" class="form-label">
                                            <i class="fa fa-phone mr-1 text-primary"></i> Telepon/WhatsApp
                                        </label>
                                        <input type="tel" 
                                               class="form-control" 
                                               id="telepon" 
                                               name="telepon" 
                                               placeholder="081234567890"
                                               pattern="[0-9+]{10,15}">
                                        <small class="form-text">Contoh: 081234567890</small>
                                        <div class="error-message" id="telepon_error"></div>
                                    </div>
                                </div>
                                
                                <!-- Email -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email" class="form-label">
                                            <i class="fa fa-envelope mr-1 text-primary"></i> Email
                                        </label>
                                        <input type="email" 
                                               class="form-control" 
                                               id="email" 
                                               name="email" 
                                               placeholder="supplier@example.com">
                                        <small class="form-text">Contoh: sales@jayaabadi.com</small>
                                        <div class="error-message" id="email_error"></div>
                                    </div>
                                </div>
                                
                                <!-- ID Supplier (Informasi saja) -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="id_supplier" class="form-label">
                                            <i class="fa fa-id-card mr-1 text-primary"></i> ID Supplier
                                        </label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="id_supplier" 
                                               value="AUTO GENERATED" 
                                               readonly
                                               style="background-color: #e9f7fe; color: #2980b9; font-weight: 600;">
                                        <small class="form-text">ID akan dibuat otomatis oleh sistem</small>
                                    </div>
                                </div>
                                
                                <!-- Alamat -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="alamat" class="form-label">
                                            <i class="fa fa-map-marker mr-1 text-primary"></i> Alamat Lengkap
                                        </label>
                                        <textarea class="form-control" 
                                                  id="alamat" 
                                                  name="alamat" 
                                                  rows="4" 
                                                  placeholder="Jl. Industri No. 123, Jakarta, Indonesia"></textarea>
                                        <small class="form-text">Alamat lengkap supplier</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Info Box -->
                            <div class="info-box mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-info-circle fa-lg text-primary mr-3"></i>
                                    <div>
                                        <strong>Catatan:</strong> Hanya kolom dengan tanda <span class="required">*</span> yang wajib diisi. 
                                        Pastikan data yang dimasukkan valid sebelum disimpan.
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Action Footer -->
                            <div class="action-footer">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="date-info">
                                        <i class="fa fa-calendar mr-1"></i>
                                        Tanggal: <?php echo date('d F Y'); ?>
                                    </div>
                                    <div class="d-flex btn-container">
                                        <a href="supplier.php" class="btn btn-secondary mr-3">
                                            <i class="fa fa-times mr-1"></i> Batal
                                        </a>
                                        <button type="submit" class="btn btn-primary" id="btnSimpan">
                                            <i class="fa fa-save mr-1"></i> Simpan Supplier
                                        </button>
                                    </div>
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
    const form = document.getElementById('formTambahSupplier');
    const btnSimpan = document.getElementById('btnSimpan');
    const namaInput = document.getElementById('nama_supplier');
    
    // Fokus ke input nama
    if (namaInput) {
        namaInput.focus();
    }
    
    // Real-time validation
    if (namaInput) namaInput.addEventListener('input', validateNama);
    
    const emailInput = document.getElementById('email');
    const teleponInput = document.getElementById('telepon');
    
    if (emailInput) emailInput.addEventListener('input', validateEmail);
    if (teleponInput) teleponInput.addEventListener('input', validateTelepon);
    
    // Form submission
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (validateForm()) {
                // Show loading
                btnSimpan.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menyimpan...';
                btnSimpan.classList.add('loading');
                btnSimpan.disabled = true;
                
                // Submit form
                setTimeout(() => {
                    form.submit();
                }, 500);
            }
        });
    }
    
    // Validation functions
    function validateForm() {
        let isValid = true;
        
        if (!validateNama()) isValid = false;
        if (!validateEmail()) isValid = false;
        if (!validateTelepon()) isValid = false;
        
        return isValid;
    }
    
    function validateNama() {
        const nama = namaInput.value.trim();
        const errorElement = document.getElementById('nama_error');
        
        if (nama.length < 2) {
            showError(namaInput, errorElement, 'Nama minimal 2 karakter');
            return false;
        }
        
        if (nama.length > 100) {
            showError(namaInput, errorElement, 'Nama maksimal 100 karakter');
            return false;
        }
        
        clearError(namaInput, errorElement);
        return true;
    }
    
    function validateEmail() {
        const email = emailInput.value.trim();
        const errorElement = document.getElementById('email_error');
        
        if (email === '') {
            clearError(emailInput, errorElement);
            return true;
        }
        
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            showError(emailInput, errorElement, 'Format email tidak valid');
            return false;
        }
        
        clearError(emailInput, errorElement);
        return true;
    }
    
    function validateTelepon() {
        const telepon = teleponInput.value.trim();
        const errorElement = document.getElementById('telepon_error');
        
        if (telepon === '') {
            clearError(teleponInput, errorElement);
            return true;
        }
        
        const teleponRegex = /^[0-9+]{10,15}$/;
        if (!teleponRegex.test(telepon)) {
            showError(teleponInput, errorElement, 'Format telepon tidak valid (10-15 angka)');
            return false;
        }
        
        clearError(teleponInput, errorElement);
        return true;
    }
    
    function showError(input, errorElement, message) {
        input.classList.remove('is-valid');
        input.classList.add('is-invalid');
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.style.display = 'block';
        }
    }
    
    function clearError(input, errorElement) {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        if (errorElement) {
            errorElement.style.display = 'none';
        }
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

<?php 
include 'sidebar.php';
include 'footer.php';
?>