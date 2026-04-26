<?php
require 'config/koneksi.php';
include 'header.php';

// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = "Master Data Pengguna";

// Tampilkan pesan sukses/error dari session
if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa fa-check-circle fa-2x mr-3"></i>
                <div>
                    <h5 class="alert-heading mb-1">Sukses!</h5>
                    <p class="mb-0">' . $_SESSION['success'] . '</p>
                </div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
          </div>';
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa fa-exclamation-circle fa-2x mr-3"></i>
                <div>
                    <h5 class="alert-heading mb-1">Kesalahan!</h5>
                    <p class="mb-0">' . $_SESSION['error'] . '</p>
                </div>
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
          </div>';
    unset($_SESSION['error']);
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

/* Search section */
.input-group {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.input-group-text {
    background-color: white;
    border-color: #e0e0e0;
}

.form-control {
    border-color: #e0e0e0;
    padding: 10px 15px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
    outline: none;
}

/* Info cards */
.card.border-left-primary {
    border-left: 4px solid #3498db !important;
    background-color: white;
    transition: all 0.3s ease;
    cursor: pointer;
}

.card.border-left-success {
    border-left: 4px solid #2ecc71 !important;
    background-color: white;
    transition: all 0.3s ease;
    cursor: pointer;
}

.card.border-left-warning {
    border-left: 4px solid #f39c12 !important;
    background-color: white;
    transition: all 0.3s ease;
    cursor: pointer;
}

.card.border-left-info {
    border-left: 4px solid #00bcd4 !important;
    background-color: white;
    transition: all 0.3s ease;
    cursor: pointer;
}

.card.border-left-primary:hover,
.card.border-left-success:hover,
.card.border-left-warning:hover,
.card.border-left-info:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

/* Table styling */
.table-responsive {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

.table {
    margin-bottom: 0;
}

.table thead.thead-light {
    background-color: #f8f9fa;
}

.table thead th {
    border-bottom: 2px solid #e0e0e0;
    padding: 15px 12px;
    font-weight: 600;
    color: #2c3e50;
}

.table tbody tr {
    border-bottom: 1px solid #f0f0f0;
    transition: all 0.2s ease;
}

.table tbody tr:hover {
    background-color: #f8fafd;
    transform: translateX(3px);
}

.table tbody td {
    padding: 12px;
    vertical-align: middle;
}

/* Avatar circles */
.rounded-circle.bg-primary {
    background-color: #3498db !important;
    box-shadow: 0 3px 6px rgba(52, 152, 219, 0.3);
    font-weight: bold;
    font-size: 18px;
}

/* Button styling */
.btn {
    border-radius: 6px;
    padding: 8px 16px;
    font-weight: 500;
    transition: all 0.3s ease;
    border: none;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 14px;
}

.btn-light {
    background-color: white;
    color: #3498db;
    border: 1px solid #e0e0e0;
}

.btn-light:hover {
    background-color: #f8f9fa;
    border-color: #3498db;
}

.btn-primary {
    background-color: #3498db;
}

.btn-primary:hover {
    background-color: #2980b9;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
}

.btn-outline-primary {
    color: #3498db;
    border: 2px solid #3498db;
    background-color: white;
}

.btn-outline-primary:hover {
    background-color: #3498db;
    color: white;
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

.btn-outline-info {
    color: #17a2b8;
    border: 2px solid #17a2b8;
    background-color: white;
}

.btn-outline-info:hover {
    background-color: #17a2b8;
    color: white;
    transform: translateY(-2px);
}

/* Button group aksi */
.btn-group-sm .btn {
    padding: 6px 10px;
    margin: 0 2px;
    border-radius: 5px;
}

.btn-warning {
    background-color: #f39c12;
    color: white;
}

.btn-warning:hover {
    background-color: #d68910;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(243, 156, 18, 0.3);
}

.btn-danger {
    background-color: #e74c3c;
    color: white;
}

.btn-danger:hover {
    background-color: #c0392b;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(231, 76, 60, 0.3);
}

.btn-info {
    background-color: #17a2b8;
    color: white;
}

.btn-info:hover {
    background-color: #138496;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(23, 162, 184, 0.3);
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

/* Empty state */
.empty-state {
    padding: 50px 20px;
    text-align: center;
}

.empty-state i {
    color: #bdc3c7;
    opacity: 0.7;
}

.empty-state h4 {
    color: #7f8c8d;
    margin-top: 15px;
}

.empty-state p {
    color: #95a5a6;
    margin-bottom: 20px;
}

/* Modal styling */
.modal-content {
    border-radius: 10px;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.modal-header {
    border-bottom: 2px solid rgba(255,255,255,0.2);
}

.modal-footer {
    border-top: 1px solid #e0e0e0;
}

/* Badge styling */
.badge {
    font-size: 12px;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.badge-primary {
    background: linear-gradient(135deg, #3498db, #2980b9);
    border: 1px solid #2980b9;
}

.badge-success {
    background: linear-gradient(135deg, #2ecc71, #27ae60);
    border: 1px solid #27ae60;
}

.badge-danger {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    border: 1px solid #c0392b;
}

.badge-warning {
    background: linear-gradient(135deg, #f39c12, #e67e22);
    border: 1px solid #e67e22;
}

.badge-secondary {
    background: linear-gradient(135deg, #95a5a6, #7f8c8d);
    border: 1px solid #7f8c8d;
}

/* Text styling */
.text-muted {
    color: #95a5a6 !important;
}

.text-primary {
    color: #3498db !important;
}

.text-dark {
    color: #2c3e50 !important;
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
    
    .btn-group-sm {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    
    .btn-group-sm .btn {
        margin: 2px 0;
        width: 100%;
        text-align: center;
    }
    
    .table-responsive {
        font-size: 14px;
    }
    
    .table td, .table th {
        padding: 8px 6px;
    }
    
    .btn-lg {
        width: 100%;
        margin-bottom: 10px;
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
                                <i class="fa fa-users text-primary fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="mb-1"><strong>Master Data Pengguna</strong></h4>
                                <p class="mb-0 opacity-75">Kelola data pengguna sistem dengan mudah dan cepat</p>
                            </div>
                        </div>
                        <div>
                            <a href="tambah_user.php" class="btn btn-light btn-sm shadow-sm">
                                <i class="fa fa-plus mr-1"></i> Tambah Pengguna
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body bg-light">
                        <!-- Search Section -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="input-group shadow-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-white border-right-0">
                                            <i class="fa fa-search text-primary"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control border-left-0" placeholder="Cari nama pengguna atau username..." id="searchInput">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button" id="btnSearch">
                                            <i class="fa fa-search mr-1"></i> Cari
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 text-right">
                                <button class="btn btn-outline-secondary btn-sm mr-2" onclick="printTable()">
                                    <i class="fa fa-print mr-1"></i> Cetak
                                </button>
                                <button class="btn btn-outline-info btn-sm" id="btnRefresh">
                                    <i class="fa fa-refresh mr-1"></i> Refresh
                                </button>
                            </div>
                        </div>
                        
                        <!-- Info Summary -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card border-left-primary shadow h-100 py-2 border-0">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Total Pengguna</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php 
                                                    $total = $koneksi->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
                                                    echo $total;
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fa fa-users fa-2x text-primary opacity-25"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-left-success shadow h-100 py-2 border-0">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                    Admin</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php 
                                                    $admin = $koneksi->query("SELECT COUNT(*) as total FROM users WHERE role = 'admin'")->fetch_assoc()['total'];
                                                    echo $admin;
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fa fa-user-shield fa-2x text-success opacity-25"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-left-warning shadow h-100 py-2 border-0">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                    Kasir</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php 
                                                    $kasir = $koneksi->query("SELECT COUNT(*) as total FROM users WHERE role = 'kasir'")->fetch_assoc()['total'];
                                                    echo $kasir;
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fa fa-cash-register fa-2x text-warning opacity-25"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-left-info shadow h-100 py-2 border-0">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                    Aktif</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php 
                                                    $aktif = $koneksi->query("SELECT COUNT(*) as total FROM users WHERE status = 'aktif'")->fetch_assoc()['total'];
                                                    echo $aktif;
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fa fa-check-circle fa-2x text-info opacity-25"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Table Pengguna -->
                        <div class="table-responsive">
                            <table class="table table-hover" id="userTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="5%" class="text-center">No</th>
                                        <th width="20%">Nama Pengguna</th>
                                        <th width="15%">Username</th>
                                        <th width="15%">Role / Jabatan</th>
                                        <th width="15%">Status</th>
                                        <th width="15%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody">
                                    <?php
                                    // Query data pengguna dengan sorting role
                                    $query = "SELECT * FROM users ORDER BY 
                                              CASE role 
                                                  WHEN 'superadmin' THEN 1
                                                  WHEN 'admin' THEN 2
                                                  WHEN 'kasir' THEN 3
                                                  ELSE 4 
                                              END, 
                                              id DESC";
                                    $users = $koneksi->query($query);
                                    $totalRows = $users->num_rows;
                                    
                                    $no = 1;
                                    while($row = $users->fetch_assoc()){
                                        // Tentukan warna badge berdasarkan role
                                        $badge_class = '';
                                        $badge_icon = '';
                                        switch($row['role']) {
                                            case 'superadmin':
                                                $badge_class = 'badge-danger';
                                                $badge_icon = 'fa-crown';
                                                break;
                                            case 'admin':
                                                $badge_class = 'badge-primary';
                                                $badge_icon = 'fa-user-shield';
                                                break;
                                            case 'kasir':
                                                $badge_class = 'badge-success';
                                                $badge_icon = 'fa-cash-register';
                                                break;
                                            default:
                                                $badge_class = 'badge-secondary';
                                                $badge_icon = 'fa-user';
                                        }
                                        
                                        // Tentukan status
                                        $status_class = $row['status'] == 'aktif' ? 'badge-success' : 'badge-danger';
                                        $status_text = $row['status'] == 'aktif' ? 'Aktif' : 'Nonaktif';
                                    ?>
                                    <tr class="user-row" 
                                        data-id="<?= $row['id'] ?>"
                                        data-nama="<?= htmlspecialchars($row['nama']) ?>"
                                        data-username="<?= htmlspecialchars($row['username']) ?>"
                                        data-role="<?= $row['role'] ?>"
                                        data-status="<?= $row['status'] ?>">
                                        <td class="text-center align-middle"><?= $no++ ?></td>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3">
                                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                        <?= strtoupper(substr($row['nama'], 0, 1)) ?>
                                                    </div>
                                                </div>
                                                <div>
                                                    <strong class="nama-user"><?= htmlspecialchars($row['nama']) ?></strong>
                                                    <br>
                                                    <small class="text-muted">ID: USR-<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div>
                                                <span class="h6 text-dark">
                                                    <i class="fa fa-user mr-1 text-primary"></i>
                                                    <?= htmlspecialchars($row['username']) ?>
                                                </span>
                                                <br>
                                                <small class="text-muted">Username login</small>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div>
                                                <span class="badge <?= $badge_class ?> p-2">
                                                    <i class="fa <?= $badge_icon ?> mr-1"></i>
                                                    <?= ucfirst($row['role']) ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div>
                                                <span class="badge <?= $status_class ?> p-2">
                                                    <i class="fa <?= $row['status'] == 'aktif' ? 'fa-check-circle' : 'fa-times-circle' ?> mr-1"></i>
                                                    <?= $status_text ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle">
                                            <div class="btn-group btn-group-sm shadow-sm" role="group">
                                                <!-- Tombol Edit -->
                                                <a href="edit_user.php?id=<?= $row['id'] ?>" 
                                                   class="btn btn-warning btn-edit" 
                                                   data-toggle="tooltip" 
                                                   title="Edit Pengguna">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                
                                                <!-- Tombol Hapus -->
                                                <a href="hapus_user.php?id=<?= $row['id'] ?>" 
                                                   class="btn btn-danger btn-delete" 
                                                   data-toggle="tooltip" 
                                                   title="Hapus Pengguna"
                                                   onclick="return confirm('Hapus pengguna <?= addslashes(htmlspecialchars($row['nama'])) ?>?\\n\\nData akan dihapus PERMANEN!')">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                    
                                    <?php if($totalRows == 0): ?>
                                    <tr id="emptyState">
                                        <td colspan="6" class="text-center py-5">
                                            <div class="empty-state">
                                                <i class="fa fa-users fa-4x text-muted mb-3"></i>
                                                <h4 class="text-muted">Belum Ada Data Pengguna</h4>
                                                <p class="text-muted">Mulai dengan menambahkan pengguna baru</p>
                                                <a href="tambah_user.php" class="btn btn-primary mt-2 shadow-sm">
                                                    <i class="fa fa-plus mr-1"></i> Tambah Pengguna Pertama
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Counter Data -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="text-muted mb-0">
                                        <i class="fa fa-info-circle mr-1 text-primary"></i>
                                        Menampilkan <strong><span id="dataCount"><?= $totalRows ?></span></strong> data pengguna
                                    </p>
                                    <div>
                                        <?php if($totalRows > 0): ?>
                                        <a href="laporan_user.php" class="btn btn-outline-primary btn-sm mr-2">
                                            <i class="fa fa-chart-bar mr-1"></i> Laporan Pengguna
                                        </a>
                                        <button class="btn btn-outline-secondary btn-sm" onclick="printTable()">
                                            <i class="fa fa-print mr-1"></i> Cetak
                                        </button>
                                        <?php endif; ?>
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

<!-- Modal Detail Pengguna -->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="detailModalLabel"><i class="fa fa-info-circle mr-2"></i> Detail Pengguna</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="card bg-light" style="border: none;">
                            <div class="card-body py-4">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto" 
                                     style="width: 80px; height: 80px; font-size: 32px;" 
                                     id="avatarModal">
                                    <!-- Avatar akan diisi dengan JavaScript -->
                                </div>
                                <h5 class="mt-3" id="modalNama">-</h5>
                                <p class="text-muted" id="modalId">ID: -</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%" class="bg-light">Nama Lengkap</th>
                                <td id="detailNama">-</td>
                            </tr>
                            <tr>
                                <th class="bg-light">ID Pengguna</th>
                                <td id="detailId">-</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Username</th>
                                <td id="detailUsername">-</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Role</th>
                                <td id="detailRole">-</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Status</th>
                                <td id="detailStatus">-</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <a href="#" id="btnEditModal" class="btn btn-primary">
                    <i class="fa fa-edit mr-1"></i> Edit Pengguna
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'sidebar.php';?>

<script>
// Fungsi konfirmasi hapus
function confirmDelete(namaUser) {
    return confirm(`Apakah Anda yakin ingin menghapus pengguna:\n\n"${namaUser}"\n\nData akan dihapus PERMANEN!`);
}

// Fungsi cetak tabel
function printTable() {
    var printWindow = window.open('', '_blank');
    printWindow.document.write('<html><head><title>Daftar Pengguna</title>');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
    printWindow.document.write('h1 { text-align: center; color: #3498db; }');
    printWindow.document.write('table { width: 100%; border-collapse: collapse; margin-top: 20px; }');
    printWindow.document.write('th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }');
    printWindow.document.write('th { background-color: #f8f9fc; }');
    printWindow.document.write('.badge { padding: 4px 8px; border-radius: 10px; font-size: 12px; }');
    printWindow.document.write('</style>');
    printWindow.document.write('</head><body>');
    
    printWindow.document.write('<h1>DAFTAR PENGGUNA SISTEM</h1>');
    printWindow.document.write('<p>Tanggal: ' + new Date().toLocaleDateString('id-ID') + '</p>');
    
    // Clone tabel untuk print
    var table = document.getElementById('userTable').cloneNode(true);
    
    // Hapus kolom aksi
    var rows = table.getElementsByTagName('tr');
    for (var i = 0; i <rows.length; i++) {
        var cells = rows[i].cells;
        if (cells.length > 0) {
            cells[cells.length - 1].remove(); // Hapus kolom terakhir (aksi)
        }
    }
    
    printWindow.document.write(table.outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

// Fungsi untuk menampilkan detail pengguna
function showUserDetail(button) {
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');
    const username = button.getAttribute('data-username');
    const role = button.getAttribute('data-role');
    const status = button.getAttribute('data-status');
    
    // Set avatar
    const avatarModal = document.getElementById('avatarModal');
    if (avatarModal) {
        avatarModal.textContent = nama ? nama.charAt(0).toUpperCase() : '?';
        // Set warna berdasarkan role
        if (role === 'superadmin') avatarModal.style.background = 'linear-gradient(135deg, #9b59b6, #8e44ad)';
        else if (role === 'admin') avatarModal.style.background = 'linear-gradient(135deg, #3498db, #2980b9)';
        else if (role === 'kasir') avatarModal.style.background = 'linear-gradient(135deg, #2ecc71, #27ae60)';
        else avatarModal.style.background = 'linear-gradient(135deg, #95a5a6, #7f8c8d)';
    }
    
    // Set data lainnya
    const modalNama = document.getElementById('modalNama');
    const modalId = document.getElementById('modalId');
    const detailNama = document.getElementById('detailNama');
    const detailId = document.getElementById('detailId');
    const detailUsername = document.getElementById('detailUsername');
    const detailRole = document.getElementById('detailRole');
    const detailStatus = document.getElementById('detailStatus');
    const btnEditModal = document.getElementById('btnEditModal');
    
    if (modalNama) modalNama.textContent = nama || '-';
    if (modalId) modalId.textContent = 'ID: USR-' + String(id).padStart(4, '0');
    if (detailNama) detailNama.textContent = nama || '-';
    if (detailId) detailId.textContent = 'USR-' + String(id).padStart(4, '0');
    if (detailUsername) detailUsername.textContent = username || '-';
    if (detailRole) detailRole.textContent = role ? role.charAt(0).toUpperCase() + role.slice(1) : '-';
    if (detailStatus) {
        detailStatus.textContent = status === 'aktif' ? 'Aktif' : 'Nonaktif';
        detailStatus.className = status === 'aktif' ? 'badge badge-success' : 'badge badge-danger';
    }
    if (btnEditModal) btnEditModal.href = 'edit_user.php?id=' + id;
    
    // Tampilkan modal menggunakan jQuery Bootstrap
    $('#detailModal').modal('show');
}

// Tunggu sampai DOM siap
document.addEventListener('DOMContentLoaded', function() {
    console.log("Script pengguna dimuat...");
    
    // Fungsi untuk update counter
    function updateCounter() {
        const visibleRows = document.querySelectorAll('.user-row:not([style*="display: none"])');
        const countElement = document.getElementById('dataCount');
        if (countElement) {
            countElement.textContent = visibleRows.length;
        }
        console.log("Total pengguna terlihat:", visibleRows.length);
    }
    
    // Fungsi search
    function performSearch(searchTerm) {
        console.log("Mencari:", searchTerm);
        searchTerm = searchTerm.toLowerCase().trim();
        
        if (searchTerm === '') {
            document.querySelectorAll('.user-row').forEach(row => {
                row.style.display = '';
            });
            updateCounter();
            return;
        }
        
        let foundAny = false;
        
        document.querySelectorAll('.user-row').forEach(row => {
            const namaElement = row.querySelector('.nama-user');
            const namaUser = namaElement ? namaElement.textContent.toLowerCase() : '';
            const username = row.getAttribute('data-username') || '';
            
            const matchesSearch = namaUser.includes(searchTerm) || 
                                 username.toLowerCase().includes(searchTerm);
            
            if (matchesSearch) {
                row.style.display = '';
                foundAny = true;
            } else {
                row.style.display = 'none';
            }
        });
        
        // Update counter
        updateCounter();
    }
    
    // Event Listeners
    
    // Search button click
    document.getElementById('btnSearch').addEventListener('click', function() {
        const searchTerm = document.getElementById('searchInput').value;
        performSearch(searchTerm);
    });
    
    // Search input keyup (real-time)
    document.getElementById('searchInput').addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            performSearch(this.value);
        } else {
            // Real-time search dengan delay
            clearTimeout(window.searchTimeout);
            window.searchTimeout = setTimeout(() => {
                performSearch(this.value);
            }, 300);
        }
    });
    
    // Refresh button
    document.getElementById('btnRefresh').addEventListener('click', function() {
        window.location.reload();
    });
    
    // Initialize tooltips
    if (typeof $ !== 'undefined') {
        $(function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
    }
    
    // Inisialisasi awal
    updateCounter();
    console.log("Event listeners pengguna dipasang!");
});

// Pastikan semua tombol edit berfungsi
document.querySelectorAll('.btn-edit').forEach(button => {
    button.addEventListener('click', function(e) {
        console.log("Tombol edit diklik:", this.href);
        // Biarkan link berjalan normal
    });
});

// Pastikan semua tombol hapus berfungsi
document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', function(e) {
        console.log("Tombol hapus diklik:", this.href);
        // Biarkan link berjalan normal dengan konfirmasi
    });
});

// Pastikan tombol cetak berfungsi
document.querySelectorAll('button[onclick*="print"]').forEach(button => {
    button.addEventListener('click', function() {
        console.log("Tombol cetak diklik");
    });
});

// Pastikan tombol refresh berfungsi
document.getElementById('btnRefresh').addEventListener('click', function() {
    console.log("Tombol refresh diklik");
    window.location.reload();
});

// Pastikan tombol search berfungsi
document.getElementById('btnSearch').addEventListener('click', function() {
    console.log("Tombol search diklik");
    const searchTerm = document.getElementById('searchInput').value;
    performSearch(searchTerm);
});
</script>

<?php include 'footer.php'; ?>