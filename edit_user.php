<?php
// edit_user.php
require_once 'config/koneksi.php'; // PASTIKAN file ini ada
include 'header.php';
include 'sidebar.php'; // header.php sudah ada session_start()

$page_title = "Edit Data Pengguna";

// Cek parameter id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "ID pengguna tidak valid!";
    header("Location : user.php");
    exit();
}

$id = (int)$_GET['id'];

// Ambil data user
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $_SESSION['error'] = "Data pengguna tidak ditemukan!";
    header("Location: user.php");
    exit();
}

$user = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Sistem Management</title>
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .container {
            max-width: 100%; /* Container full width */
            padding-left: 15px;
            padding-right: 15px;
        }
        
        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
            width: 100%; /* Card full width */
            margin-bottom: 30px; /* Memberi jarak dengan footer */
        }
        
        .card-header {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            border-bottom: none;
            padding: 20px;
        }
        
        .card-body {
            padding: 30px; /* Padding yang lebih besar */
        }
        
        /* Form controls - Lebar penuh dalam container */
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            transition: all 0.3s;
            width: 100%; /* Input full width */
        }
        
        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        /* Form group styling untuk full width */
        .form-group {
            width: 100%; /* Form group full width */
            margin-bottom: 20px;
        }
        
        /* Row dalam form untuk full width */
        .row {
            width: 100%;
            margin-left: 0;
            margin-right: 0;
        }
        
        .row > .col-md-6 {
            padding-left: 15px;
            padding-right: 15px;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            width: 100%; /* Alert full width */
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            font-size: 32px;
            font-weight: bold;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        /* Footer styling */
        .page-footer {
            width: 100%;
            padding: 15px;
            color: white;
            text-align: center;
            font-size: 14px;
            margin-top: 20px;
        }
        
        /* Tombol group untuk full width */
        .d-flex.justify-content-between {
            width: 100%;
        }
        
        /* Membuat semua elemen dalam card body full width */
        .card-body > * {
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12"> <!-- Diubah menjadi col-12 untuk full width -->
                <div class="card">
                    <div class="card-header text-white">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-white p-3 mr-3 shadow">
                                <i class="fas fa-user-edit text-warning fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="mb-1"><strong>Edit Data Pengguna</strong></h4>
                                <p class="mb-0 opacity-75">Edit data: <?php echo htmlspecialchars($user['nama']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <!-- Pesan -->
                        <?php if(isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-circle fa-2x mr-3"></i>
                                <div>
                                    <h5 class="mb-1">Kesalahan!</h5>
                                    <p class="mb-0"><?php echo $_SESSION['error']; ?></p>
                                </div>
                            </div>
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                        <?php unset($_SESSION['error']); endif; ?>
                        
                        <?php if(isset($_SESSION['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle fa-2x mr-3"></i>
                                <div>
                                    <h5 class="mb-1">Sukses!</h5>
                                    <p class="mb-0"><?php echo $_SESSION['success']; ?></p>
                                </div>
                            </div>
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                        <?php unset($_SESSION['success']); endif; ?>
                        
                        <!-- Avatar -->
                        <div class="text-center mb-4">
                            <div class="user-avatar">
                                <?php echo strtoupper(substr($user['nama'], 0, 1)); ?>
                            </div>
                            <h5><?php echo htmlspecialchars($user['nama']); ?></h5>
                            <p class="text-muted">ID: USR-<?php echo str_pad($user['id'], 4, '0', STR_PAD_LEFT); ?></p>
                        </div>
                        
                        <!-- Form -->
                        <form action="proses_edit_user.php" method="POST" id="editForm">
                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><i class="fas fa-user text-primary mr-2"></i>Nama Lengkap</label>
                                        <input type="text" name="nama" class="form-control" 
                                               value="<?php echo htmlspecialchars($user['nama']); ?>" 
                                               required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label><i class="fas fa-at text-primary mr-2"></i>Username</label>
                                        <input type="text" name="username" class="form-control" 
                                               value="<?php echo htmlspecialchars($user['username']); ?>" 
                                               required>
                                        <small class="form-text text-muted">Untuk login sistem</small>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><i class="fas fa-user-tag text-primary mr-2"></i>Role</label>
                                        <select name="role" class="form-control" required>
                                            <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                            <option value="kasir" <?php echo $user['role'] == 'kasir' ? 'selected' : ''; ?>>Kasir</option>
                                            <option value="staff" <?php echo $user['role'] == 'staff' ? 'selected' : ''; ?>>Staff</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label><i class="fas fa-circle text-primary mr-2"></i>Status</label>
                                        <select name="status" class="form-control" required>
                                            <option value="aktif" <?php echo $user['status'] == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                                            <option value="nonaktif" <?php echo $user['status'] == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tombol -->
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between">
                                        <a href="user.php" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left mr-2"></i>Kembali
                                        </a>
                                        
                                        <div class="btn-group">
                                            <button type="submit" class="btn btn-warning">
                                                <i class="fas fa-save mr-2"></i>Update Data
                                            </button>
                                            
                                            <!-- <a href="reset_password.php?id=<?php echo $user['id']; ?>" 
                                               class="btn btn-danger ml-2"
                                               onclick="return confirm('Reset password untuk <?php echo addslashes($user['nama']); ?>?\\n\\nPassword akan direset ke: password123')">
                                                <i class="fas fa-key mr-2"></i>Reset Password
                                            </a> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="page-footer">
                    Development SI 24 SIM-1 | All Right Reserved Global Institute
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    $(document).ready(function() {
        // Validasi form
        $('#editForm').submit(function(e) {
            const nama = $('input[name="nama"]').val().trim();
            const username = $('input[name="username"]').val().trim();
            
            if (nama === '' || username === '') {
                e.preventDefault();
                alert('⚠️ Nama dan Username harus diisi!');
                return false;
            }
            
            if (username.length < 3) {
                e.preventDefault();
                alert('⚠️ Username minimal 3 karakter!');
                return false;
            }
            
            return true;
        });
        
        // Pastikan semua elemen form memiliki lebar yang sama dengan container
        $('.form-control, .form-group, .alert, .d-flex.justify-content-between').css('width', '100%');
    });
    </script>
</body>
</html>
<?php 
// Tutup koneksi
$koneksi->close();
include 'footer.php'; 
?>