<?php
// Mulai output buffering untuk menangkap semua output sebelum dikirim ke browser
ob_start();

require 'config/koneksi.php';
include 'header.php';

$page_title = "Tambah Pengguna Baru";
$errors = [];
$form_data = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? '';
    $status = $_POST['status'] ?? '';
    
    // Simpan form data untuk ditampilkan kembali jika error
    $form_data = [
        'nama' => $nama,
        'username' => $username,
        'role' => $role,
        'status' => $status
    ];
    
    // Validasi
    if (empty($nama)) $errors[] = "Nama lengkap harus diisi!";
    if (empty($username)) $errors[] = "Username harus diisi!";
    if (empty($password)) $errors[] = "Password harus diisi!";
    if (empty($confirm_password)) $errors[] = "Konfirmasi password harus diisi!";
    if (empty($role)) $errors[] = "Role harus dipilih!";
    if (empty($status)) $errors[] = "Status harus dipilih!";
    
    if (empty($errors)) {
        if (strlen($password) < 6) {
            $errors[] = "Password minimal 6 karakter!";
        }
        
        if ($password !== $confirm_password) {
            $errors[] = "Password dan konfirmasi password tidak sama!";
        }
        
        // Cek username sudah ada
        $check_query = "SELECT id FROM users WHERE username = ?";
        $check_stmt = $koneksi->prepare($check_query);
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $errors[] = "Username sudah digunakan! Silakan gunakan username lain.";
        }
    }
    
    // Jika tidak ada error, simpan data
    if (empty($errors)) {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert ke database
        $insert_query = "INSERT INTO users (nama, username, password, role, status, created_at) 
                        VALUES (?, ?, ?, ?, ?, NOW())";
        $insert_stmt = $koneksi->prepare($insert_query);
        $insert_stmt->bind_param("sssss", $nama, $username, $hashed_password, $role, $status);
        
        if ($insert_stmt->execute()) {
            // CLEAN output buffer sebelum redirect
            ob_end_clean();
            
            $_SESSION['success'] = "Data pengguna berhasil ditambahkan!";
            header("Location: user.php");
            exit();
        } else {
            $errors[] = "Gagal menambahkan data: " . $koneksi->error;
        }
    }
    
    // Simpan error di session
    if (!empty($errors)) {
        $_SESSION['error'] = implode("<br>", $errors);
        $_SESSION['form_data'] = $form_data;
        
        // CLEAN output buffer sebelum redirect ke diri sendiri
        ob_end_clean();
        header("Location: tambah_user.php");
        exit();
    }
}

// Jika ada form data di session, gunakan itu
if (isset($_SESSION['form_data'])) {
    $form_data = $_SESSION['form_data'];
    unset($_SESSION['form_data']);
}
?>

<!-- Tambahkan CSS untuk merapikan tampilan -->
<style>
/* Reset dan layout dasar */
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
}

body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    background-color: #f8f9fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.content {
    flex: 1;
    margin-bottom: 20px;
}

/* Header dan breadcrumb */
.card-header.bg-gradient-primary {
    background-color: #3498db !important;
    border-bottom: 3px solid #2980b9;
}

/* Card styling */
.card {
    border-radius: 10px;
    border: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    overflow: hidden;
}

.card-body.bg-light {
    background-color: #ffffff !important;
}

/* Form styling */
.form-group {
    margin-bottom: 1.5rem;
}

.form-control {
    border-color: #e0e0e0;
    padding: 10px 15px;
    border-radius: 6px;
    transition: all 0.3s ease;
    font-size: 14px;
}

.form-control:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
    outline: none;
}

.form-control.is-invalid {
    border-color: #e74c3c;
}

.form-control.is-invalid:focus {
    box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.2);
}

.form-text.text-danger {
    color: #e74c3c !important;
    font-weight: 500;
}

/* Label styling */
label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 8px;
}

.text-danger {
    color: #e74c3c !important;
}

.text-muted {
    color: #95a5a6 !important;
    font-size: 13px;
}

/* Button styling */
.btn {
    border-radius: 6px;
    padding: 10px 20px;
    font-weight: 500;
    transition: all 0.3s ease;
    border: none;
}

.btn-primary {
    background-color: #3498db;
}

.btn-primary:hover {
    background-color: #2980b9;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
}

.btn-secondary {
    background-color: #6c757d;
}

.btn-secondary:hover {
    background-color: #5a6268;
    transform: translateY(-2px);
}

.btn-outline-secondary {
    color: #6c757d;
    border: 2px solid #6c757d;
    background-color: white;
}

.btn-outline-secondary:hover {
    background-color: #6c757d;
    color: white;
    transform: translateY(-2px);
}

/* Alert styling */
.alert {
    border-radius: 8px;
    border: none;
    padding: 15px 20px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

.alert-success {
    background-color: #d5edda;
    color: #155724;
    border-left: 4px solid #28a745;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border-left: 4px solid #dc3545;
}

/* Responsif */
@media (max-width: 768px) {
    .card-header .d-flex {
        flex-direction: column;
        align-items: flex-start !important;
    }
    
    .card-header .d-flex > div:last-child {
        margin-top: 15px;
        width: 100%;
    }
    
    .btn-group {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    
    .btn-group .btn {
        margin: 2px 0;
        width: 100%;
        text-align: center;
    }
    
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 10px;
    }
}
</style>

<div class="content master-margin-fix">
    <div class="animated fadeIn">
        <!-- Card Header -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow border-0">
                    <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center py-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-white p-3 mr-3 shadow-sm">
                                <i class="fa fa-user-plus text-primary fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="mb-1"><strong>Tambah Pengguna Baru</strong></h4>
                                <p class="mb-0 opacity-75">Tambahkan data pengguna baru ke sistem</p>
                            </div>
                        </div>
                        <div>
                            <a href="user.php" class="btn btn-light btn-sm shadow-sm">
                                <i class="fa fa-arrow-left mr-1"></i> Kembali
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body bg-light">
                        <!-- Pesan Error -->
                        <?php if(isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-exclamation-circle fa-2x mr-3"></i>
                                    <div>
                                        <h5 class="alert-heading mb-1">Kesalahan!</h5>
                                        <p class="mb-0"><?= $_SESSION['error'] ?></p>
                                    </div>
                                </div>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>
                        
                        <!-- Pesan Success -->
                        <?php if(isset($_SESSION['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-check-circle fa-2x mr-3"></i>
                                    <div>
                                        <h5 class="alert-heading mb-1">Sukses!</h5>
                                        <p class="mb-0"><?= $_SESSION['success'] ?></p>
                                    </div>
                                </div>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>

                        <!-- Form Tambah User -->
                        <form method="POST" id="tambahForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <!-- Nama Lengkap -->
                                    <div class="form-group">
                                        <label for="nama" class="font-weight-bold">
                                            <i class="fa fa-user mr-2 text-primary"></i>Nama Lengkap 
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="nama" name="nama" required 
                                               placeholder="Masukkan nama"
                                               value="<?= isset($form_data['nama']) ? htmlspecialchars($form_data['nama']) : '' ?>">
                                        <small class="form-text text-muted">Nama lengkap pengguna sistem</small>
                                    </div>
                                    
                                    <!-- Username -->
                                    <div class="form-group">
                                        <label for="username" class="font-weight-bold">
                                            <i class="fa fa-at mr-2 text-primary"></i>Username 
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control" id="username" name="username" required 
                                               placeholder="Masukkan username"
                                               value="<?= isset($form_data['username']) ? htmlspecialchars($form_data['username']) : '' ?>">
                                        <small class="form-text text-muted">Digunakan untuk login ke sistem</small>
                                    </div>
                                    
                                    <!-- Password -->
                                    <div class="form-group">
                                        <label for="password" class="font-weight-bold">
                                            <i class="fa fa-lock mr-2 text-primary"></i>Password 
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="password" class="form-control" id="password" name="password" required 
                                               placeholder="Masukkan password">
                                        <small class="form-text text-muted">Password minimal 6 karakter</small>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <!-- Role -->
                                    <div class="form-group">
                                        <label for="role" class="font-weight-bold">
                                            <i class="fa fa-user-tag mr-2 text-primary"></i>Role / Jabatan 
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control" id="role" name="role" required>
                                            <option value="">-- Pilih Role --</option>
                                            <option value="superadmin" <?= (isset($form_data['role']) && $form_data['role'] == 'superadmin') ? 'selected' : '' ?>>Super Admin</option>
                                            <option value="admin" <?= (isset($form_data['role']) && $form_data['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                                            <option value="kasir" <?= (isset($form_data['role']) && $form_data['role'] == 'kasir') ? 'selected' : '' ?>>Kasir</option>
                                            <option value="gudang" <?= (isset($form_data['role']) && $form_data['role'] == 'gudang') ? 'selected' : '' ?>>Staff Gudang</option>
                                            <option value="manajer" <?= (isset($form_data['role']) && $form_data['role'] == 'manajer') ? 'selected' : '' ?>>Manajer</option>
                                        </select>
                                        <small class="form-text text-muted">Tentukan hak akses pengguna</small>
                                    </div>
                                    
                                    <!-- Status -->
                                    <div class="form-group">
                                        <label for="status" class="font-weight-bold">
                                            <i class="fa fa-circle mr-2 text-primary"></i>Status 
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control" id="status" name="status" required>
                                            <option value="aktif" <?= (isset($form_data['status']) && $form_data['status'] == 'aktif') ? 'selected' : '' ?>>Aktif</option>
                                            <option value="nonaktif" <?= (isset($form_data['status']) && $form_data['status'] == 'nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
                                        </select>
                                        <small class="form-text text-muted">Status pengguna dalam sistem</small>
                                    </div>
                                    
                                    <!-- Konfirmasi Password -->
                                    <div class="form-group">
                                        <label for="confirm_password" class="font-weight-bold">
                                            <i class="fa fa-lock mr-2 text-primary"></i>Konfirmasi Password 
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required 
                                               placeholder="Ulangi password untuk konfirmasi">
                                        <small class="form-text text-muted">Harus sama dengan password di atas</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tombol Aksi -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between">
                                        <a href="user.php" class="btn btn-secondary">
                                            <i class="fa fa-times mr-1"></i> Batal
                                        </a>
                                        <div class="btn-group">
                                            <button type="reset" class="btn btn-outline-secondary">
                                                <i class="fa fa-redo mr-1"></i> Reset Form
                                            </button>
                                            <button type="submit" class="btn btn-primary ml-2">
                                                <i class="fa fa-save mr-1"></i> Simpan Data
                                            </button>
                                        </div>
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

<?php include 'sidebar.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('tambahForm');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    
    // Validasi real-time untuk password
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        const feedback = this.nextElementSibling;
        
        if (password.length > 0 && password.length < 6) {
            this.classList.add('is-invalid');
            feedback.textContent = 'Password minimal 6 karakter!';
            feedback.className = 'form-text text-danger';
        } else {
            this.classList.remove('is-invalid');
            feedback.textContent = 'Password minimal 6 karakter';
            feedback.className = 'form-text text-muted';
        }
    });
    
    // Validasi konfirmasi password
    confirmPasswordInput.addEventListener('input', function() {
        const password = passwordInput.value;
        const confirmPassword = this.value;
        const feedback = this.nextElementSibling;
        
        if (confirmPassword.length > 0 && password !== confirmPassword) {
            this.classList.add('is-invalid');
            feedback.textContent = 'Password tidak sama!';
            feedback.className = 'form-text text-danger';
        } else {
            this.classList.remove('is-invalid');
            feedback.textContent = 'Harus sama dengan password di atas';
            feedback.className = 'form-text text-muted';
        }
    });
    
    // Validasi form saat submit
    form.addEventListener('submit', function(e) {
        let isValid = true;
        
        // Validasi semua required fields
        const requiredFields = form.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        // Validasi password
        const password = passwordInput.value;
        const confirmPassword = confirmPasswordInput.value;
        
        if (password.length < 6) {
            passwordInput.classList.add('is-invalid');
            isValid = false;
        }
        
        if (password !== confirmPassword) {
            confirmPasswordInput.classList.add('is-invalid');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            alert('Harap periksa kembali data yang Anda masukkan!\nPastikan semua field diisi dengan benar.');
            return false;
        }
        
        return true;
    });
    
    // Reset form validation on input
    form.querySelectorAll('input, select').forEach(field => {
        field.addEventListener('input', function() {
            this.classList.remove('is-invalid');
        });
    });
});
</script>

<?php 
include 'footer.php'; 
?>