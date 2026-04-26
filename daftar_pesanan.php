<?php
require 'config/koneksi.php';
include 'header.php';

$page_title = "Daftar Pesanan";
$status = isset($_GET['status']) ? $_GET['status'] : 'baru';

$query = "SELECT p.*, 
          COUNT(d.id_detail) as jumlah_item,
          GROUP_CONCAT(b.nama_barang SEPARATOR ', ') as barang_pesanan
          FROM pesanan p
          LEFT JOIN detail_pesanan d ON p.id_pesanan = d.id_pesanan
          LEFT JOIN barang b ON d.id_barang = b.id_barang
          WHERE p.status = '$status'
          GROUP BY p.id_pesanan
          ORDER BY p.created_at DESC";

$result = $koneksi->query($query);
?>

<!-- Tambahkan CSS untuk konsistensi dengan halaman pelanggan -->
<style>
/* CSS Konsisten dengan halaman pelanggan */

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

.content.master-margin-fix {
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

.card-header {
    border-radius: 10px 10px 0 0 !important;
    padding: 1rem 1.5rem;
    font-weight: 600;
}

.card-body {
    padding: 1.5rem;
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

/* Info cards - Konsisten dengan pelanggan */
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
    border-left: 4px solid #17a2b8 !important;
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

/* Status Cards - Custom untuk daftar pesanan */
.status-card {
    display: block;
    padding: 1.25rem 1rem;
    background: white;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 2px solid #e0e0e0;
    position: relative;
    overflow: hidden;
    height: 100%;
}

.status-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-decoration: none;
    border-color: #3498db;
}

.status-card.active {
    border-color: #3498db;
    background: #f8fafc;
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.1);
}

.status-content {
    display: flex;
    align-items: center;
}

.status-icon {
    width: 50px;
    height: 50px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1rem;
    font-size: 1.2rem;
}

.bg-primary-light { 
    background-color: #e3f2fd !important; 
    color: #3498db !important;
}
.bg-warning-light { 
    background-color: #fff3cd !important; 
    color: #f39c12 !important;
}
.bg-success-light { 
    background-color: #d4edda !important; 
    color: #2ecc71 !important;
}
.bg-danger-light { 
    background-color: #f8d7da !important; 
    color: #e74c3c !important;
}

.status-info h6 {
    margin-bottom: 0.25rem;
    color: #2c3e50;
    font-weight: 600;
    font-size: 1rem;
}

.status-info small {
    color: #95a5a6;
    font-size: 0.85rem;
}

.status-indicator {
    position: absolute;
    top: 0;
    right: 0;
    width: 6px;
    height: 100%;
    border-radius: 0 8px 8px 0;
}

.bg-primary { background-color: #3498db !important; }
.bg-warning { background-color: #f39c12 !important; }
.bg-success { background-color: #2ecc71 !important; }
.bg-danger { background-color: #e74c3c !important; }

/* Table styling - Konsisten dengan pelanggan */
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

/* Avatar circles - Konsisten dengan pelanggan */
.rounded-circle.bg-primary {
    background-color: #3498db !important;
    box-shadow: 0 3px 6px rgba(52, 152, 219, 0.3);
    font-weight: bold;
    font-size: 16px;
}

.order-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e3f2fd;
    color: #3498db;
}

/* Button styling - Konsisten dengan pelanggan */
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
    box-shadow: 0 4px 8px rgba(52,152,219,0.3);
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

/* Button group aksi - Konsisten dengan pelanggan */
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
    box-shadow: 0 4px 8px rgba(243,156,18,0.3);
}

.btn-danger {
    background-color: #e74c3c;
    color: white;
}

.btn-danger:hover {
    background-color: #c0392b;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(231,76,60,0.3);
}

.btn-info {
    background-color: #17a2b8;
    color: white;
}

.btn-info:hover {
    background-color: #138496;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(23,162,184,0.3);
}

/* Action buttons */
.action-buttons .btn {
    width: 36px;
    height: 36px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.btn-outline-primary {
    border-color: #3498db;
    color: #3498db;
}

.btn-outline-primary:hover {
    background-color: #3498db;
    color: white;
}

.btn-outline-warning {
    border-color: #f39c12;
    color: #f39c12;
}

.btn-outline-warning:hover {
    background-color: #f39c12;
    color: white;
}

.btn-outline-danger {
    border-color: #e74c3c;
    color: #e74c3c;
}

.btn-outline-danger:hover {
    background-color: #e74c3c;
    color: white;
}

/* Alert styling - Konsisten dengan pelanggan */
.alert {
    border-radius: 8px;
    border: none;
    padding: 15px 20px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

.alert-success {
    background-color: #d5edda;
    color: #155724;
    border-left: 4px solid #2ecc71;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border-left: 4px solid #e74c3c;
}

.alert-info {
    background-color: #d1ecf1;
    color: #0c5460;
    border-left: 4px solid #17a2b8;
}

/* Empty state - Konsisten dengan pelanggan */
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

/* Badge styling */
.badge {
    border-radius: 10rem;
    padding: 0.35em 0.65em;
    font-size: 0.75em;
    font-weight: 600;
}

.badge-pill {
    padding: 8px 15px;
    font-size: 14px;
    border-radius: 20px;
}

.badge.bg-primary { background-color: #3498db !important; }
.badge.bg-info { background-color: #17a2b8 !important; }
.badge.bg-warning { background-color: #f39c12 !important; }
.badge.bg-success { background-color: #2ecc71 !important; }
.badge.bg-danger { background-color: #e74c3c !important; }

/* Status badges */
.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 500;
    font-size: 0.85rem;
    min-width: 100px;
    text-align: center;
    display: inline-block;
}

.status-baru { background: #e3f2fd; color: #3498db; }
.status-diproses { background: #fff3cd; color: #f39c12; }
.status-selesai { background: #d4edda; color: #2ecc71; }
.status-dibatalkan { background: #f8d7da; color: #e74c3c; }

/* Modal styling - Konsisten dengan pelanggan */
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

/* Text styling - Konsisten dengan pelanggan */
.text-muted {
    color: #95a5a6 !important;
}

.text-primary {
    color: #3498db !important;
}

.text-success {
    color: #2ecc71 !important;
}

.text-danger {
    color: #e74c3c !important;
}

.text-warning {
    color: #f39c12 !important;
}

.text-info {
    color: #17a2b8 !important;
}

.text-dark {
    color: #2c3e50 !important;
}

/* Footer tetap di bawah */
footer {
    background-color: #2c3e50;
    color: white;
    padding: 20px 0;
    text-align: center;
    margin-top: auto;
    width: 100%;
}

/* Loading overlay */
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.85);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.loading-spinner {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    min-width: 200px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Notification container */
.notification-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
}

.custom-notification {
    min-width: 300px;
    max-width: 400px;
    margin-bottom: 10px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Responsive - Konsisten dengan pelanggan */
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
    
    .status-card {
        margin-bottom: 1rem;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 0.5rem !important;
    }
    
    .action-buttons .btn {
        width: 32px;
        height: 32px;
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
                                <i class="fa fa-shopping-cart text-primary fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="mb-1"><strong>Daftar Pesanan</strong></h4>
                                <p class="mb-0 opacity-75">Kelola semua pesanan berdasarkan status</p>
                            </div>
                        </div>
                        <div>
                            <a href="pesanan_baru.php" class="btn btn-light btn-sm shadow-sm">
                                <i class="fa fa-plus-circle mr-1"></i> Pesanan Baru
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body bg-light">
                        <!-- Status Filter Cards -->
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body p-3">
                                <div class="row g-2">
                                    <div class="col-md-3">
                                        <a href="?status=baru" class="status-card <?php echo $status == 'baru' ? 'active' : ''; ?>">
                                            <div class="status-content">
                                                <div class="status-icon bg-primary-light">
                                                    <i class="fa fa-clock text-primary"></i>
                                                </div>
                                                <div class="status-info">
                                                    <h6 class="mb-1">Baru</h6>
                                                    <small>Pesanan baru masuk</small>
                                                </div>
                                            </div>
                                            <?php if($status == 'baru'): ?>
                                            <div class="status-indicator bg-primary"></div>
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <a href="?status=diproses" class="status-card <?php echo $status == 'diproses' ? 'active' : ''; ?>">
                                            <div class="status-content">
                                                <div class="status-icon bg-warning-light">
                                                    <i class="fa fa-cogs text-warning"></i>
                                                </div>
                                                <div class="status-info">
                                                    <h6 class="mb-1">Diproses</h6>
                                                    <small>Sedang diproses</small>
                                                </div>
                                            </div>
                                            <?php if($status == 'diproses'): ?>
                                            <div class="status-indicator bg-warning"></div>
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <a href="?status=selesai" class="status-card <?php echo $status == 'selesai' ? 'active' : ''; ?>">
                                            <div class="status-content">
                                                <div class="status-icon bg-success-light">
                                                    <i class="fa fa-check-circle text-success"></i>
                                                </div>
                                                <div class="status-info">
                                                    <h6 class="mb-1">Selesai</h6>
                                                    <small>Pesanan selesai</small>
                                                </div>
                                            </div>
                                            <?php if($status == 'selesai'): ?>
                                            <div class="status-indicator bg-success"></div>
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <a href="?status=dibatalkan" class="status-card <?php echo $status == 'dibatalkan' ? 'active' : ''; ?>">
                                            <div class="status-content">
                                                <div class="status-icon bg-danger-light">
                                                    <i class="fa fa-times-circle text-danger"></i>
                                                </div>
                                                <div class="status-info">
                                                    <h6 class="mb-1">Dibatalkan</h6>
                                                    <small>Pesanan dibatalkan</small>
                                                </div>
                                            </div>
                                            <?php if($status == 'dibatalkan'): ?>
                                            <div class="status-indicator bg-danger"></div>
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Pesanan Table -->
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <h5 class="mb-0 d-flex align-items-center">
                                        <i class="fa fa-list text-primary mr-2"></i>
                                        Pesanan <?php echo ucfirst($status); ?>
                                        <span class="badge bg-primary ml-2"><?php echo $result->num_rows; ?> pesanan</span>
                                    </h5>
                                </div>
                                <div class="search-box">
                                    <div class="input-group shadow-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-white">
                                                <i class="fa fa-search text-muted"></i>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control" id="searchInput" 
                                               placeholder="Cari nomor pesanan atau pelanggan...">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body p-0">
                                <?php if ($result->num_rows > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0" id="pesananTable">
                                        <thead class="thead-light">
                                            <tr>
                                                <th width="50">#</th>
                                                <th>No. Pesanan</th>
                                                <th>Pelanggan</th>
                                                <th>Items</th>
                                                <th class="text-center">Total</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center" width="150">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $no = 1;
                                            while ($row = $result->fetch_assoc()): 
                                                $total_format = 'Rp ' . number_format($row['total_harga'], 0, ',', '.');
                                                $barang_text = strlen($row['barang_pesanan']) > 40 ? substr($row['barang_pesanan'], 0, 40) . '...' : $row['barang_pesanan'];
                                            ?>
                                            <tr class="table-row" id="row-<?php echo $row['id_pesanan']; ?>">
                                                <td class="text-center text-muted"><?php echo $no++; ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="order-icon me-3">
                                                            <i class="fa fa-receipt"></i>
                                                        </div>
                                                        <div>
                                                            <strong class="d-block"><?php echo $row['nomor_pesanan']; ?></strong>
                                                            <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="customer-info">
                                                        <h6 class="mb-1 text-dark"><?php echo $row['nama_pelanggan']; ?></h6>
                                                        <small class="text-muted">Kasir: <?php echo $row['nama_kasir']; ?></small>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="items-info">
                                                        <p class="mb-1 text-truncate" style="max-width: 200px;"><?php echo $barang_text; ?></p>
                                                        <span class="badge bg-info">
                                                            <i class="fa fa-cube me-1"></i><?php echo $row['jumlah_item']; ?> item
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="amount fw-bold text-primary"><?php echo $total_format; ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge status-badge status-<?php echo $row['status']; ?>">
                                                        <?php echo strtoupper($row['status']); ?>
                                                    </span>
                                                </td>
                                                <td class="text-center align-middle">
                                            <div class="btn-group btn-group-sm shadow-sm" role="group">
                                                <!-- <button class="btn btn-info btn-detail" 
                                                        onclick="showDetail(<?= $row['id_pesanan'] ?>)" 
                                                        data-toggle="tooltip" 
                                                        title="Detail Pesanan">
                                                    <i class="fa fa-eye"></i>
                                                </button> -->
                                                
                                                <?php if ($row['status'] == 'baru'): ?>
                                                <button class="btn btn-warning btn-proses" 
                                                        onclick="prosesPesanan(<?= $row['id_pesanan'] ?>)" 
                                                        data-toggle="tooltip" 
                                                        title="Proses Pesanan">
                                                    <i class="fa fa-play"></i>
                                                </button>
                                                <?php endif; ?>
                                                
                                                <button class="btn btn-danger btn-hapus" 
                                                        onclick="hapusPesanan(<?= $row['id_pesanan'] ?>, '<?= htmlspecialchars(addslashes($row['nomor_pesanan'])) ?>')" 
                                                        data-toggle="tooltip" 
                                                        title="Hapus Pesanan">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php else: ?>
                                <div class="empty-state text-center py-5">
                                    <div class="empty-icon mb-4">
                                        <i class="fa fa-shopping-cart fa-4x text-muted"></i>
                                    </div>
                                    <h5 class="empty-title mb-3 text-muted">Tidak ada pesanan <?php echo $status; ?></h5>
                                    <p class="empty-subtitle text-muted mb-4">Belum ada pesanan dengan status ini</p>
                                    <?php if ($status == 'baru'): ?>
                                    <a href="pesanan_baru.php" class="btn btn-primary shadow-sm">
                                        <i class="fa fa-plus mr-2"></i>Buat Pesanan Baru
                                    </a>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-3">
                                <div class="text-muted">
                                    <i class="fa fa-info-circle mr-1 text-primary"></i>
                                    Menampilkan <strong><span id="dataCount"><?= $result->num_rows ?></span></strong> pesanan
                                </div>
                                <button class="btn btn-outline-secondary shadow-sm" onclick="window.print()">
                                    <i class="fa fa-print mr-2"></i>Cetak
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Pesanan -->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title"><i class="fa fa-info-circle mr-2"></i>Detail Pesanan</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body p-0" id="modalDetailContent">
                <!-- Content akan diisi via AJAX -->
            </div>
        </div>
    </div>
</div>

<?php include 'sidebar.php';?>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner">
        <div class="spinner-border text-primary" role="status">
            <span class="sr-only">Loading...</span>
        </div>
        <p class="mt-3 mb-0 font-weight-bold">Memproses...</p>
    </div>
</div>

<!-- Notification Container -->
<div class="notification-container" id="notificationContainer"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// =============================================
// FUNGSI UTAMA
// =============================================
function prosesPesanan(id_pesanan) {
    if (confirm('Mulai proses pesanan ini?')) {
        showLoading('Memproses pesanan...');
        
        $.ajax({
            url: 'update_status.php',
            type: 'POST',
            data: { id_pesanan: id_pesanan, status: 'diproses' },
            dataType: 'json',
            success: function(response) {
                hideLoading();
                if (response.success) {
                    showNotification('success', response.message);
                    // Hapus baris dari tabel
                    $('#row-' + id_pesanan).fadeOut(500, function() {
                        $(this).remove();
                        // Update count
                        let count = $('#pesananTable tbody tr').length;
                        $('.badge.bg-primary').text(count + ' pesanan');
                        $('.card-footer .text-muted strong').text(count);
                    });
                } else {
                    showNotification('error', response.message);
                }
            },
            error: function() {
                hideLoading();
                showNotification('error', 'Terjadi kesalahan koneksi');
            }
        });
    }
}

function hapusPesanan(id_pesanan, nomor_pesanan) {
    if (confirm('Hapus pesanan ' + nomor_pesanan + '?')) {
        showLoading('Menghapus pesanan...');
        
        $.ajax({
            url: 'hapus_pesanan.php',
            type: 'POST',
            data: { id_pesanan: id_pesanan },
            dataType: 'json',
            success: function(response) {
                hideLoading();
                if (response.success) {
                    showNotification('success', response.message);
                    // Hapus baris dari tabel
                    $('#row-' + id_pesanan).fadeOut(500, function() {
                        $(this).remove();
                        // Update count
                        let count = $('#pesananTable tbody tr').length;
                        $('.badge.bg-primary').text(count + ' pesanan');
                        $('.card-footer .text-muted strong').text(count);
                    });
                } else {
                    showNotification('error', response.message);
                }
            },
            error: function() {
                hideLoading();
                showNotification('error', 'Terjadi kesalahan koneksi');
            }
        });
    }
}

function showDetail(id_pesanan) {
    showLoading('Memuat detail...');
    
    $.ajax({
        url: 'get_detail_pesanan.php',
        type: 'GET',
        data: { id_pesanan: id_pesanan },
        success: function(response) {
            hideLoading();
            $('#modalDetailContent').html(response);
            $('#detailModal').modal('show');
        },
        error: function() {
            hideLoading();
            showNotification('error', 'Gagal memuat detail');
        }
    });
}

// =============================================
// FUNGSI UTILITAS
// =============================================
function showNotification(type, message) {
    const container = document.getElementById('notificationContainer');
    
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show custom-notification`;
    
    notification.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fa fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} fa-lg mr-3 text-${type}"></i>
            <div class="flex-grow-1" style="font-size: 0.9rem;">${message}</div>
            <button type="button" class="close ml-3" onclick="this.parentElement.parentElement.remove()">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    `;
    
    container.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 3000);
}

function showLoading(text = 'Memproses...') {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        overlay.querySelector('p').textContent = text;
        overlay.style.display = 'flex';
    }
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) overlay.style.display = 'none';
}

// =============================================
// INISIALISASI
// =============================================
$(document).ready(function() {
    // Search functionality
    $('#searchInput').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#pesananTable tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
    
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
});
</script>

<?php include 'footer.php'; ?>