<?php
require 'config/koneksi.php';
include 'header.php';

$page_title = "Pesanan Diproses";

// Query pesanan dengan status diproses
$query = "SELECT p.*, 
          COUNT(d.id_detail) as jumlah_item,
          GROUP_CONCAT(b.nama_barang SEPARATOR ', ') as barang_pesanan
          FROM pesanan p
          LEFT JOIN detail_pesanan d ON p.id_pesanan = d.id_pesanan
          LEFT JOIN barang b ON d.id_barang = b.id_barang
          WHERE p.status = 'diproses'
          GROUP BY p.id_pesanan
          ORDER BY p.created_at DESC";

$result = $koneksi->query($query);

// Hitung statistik
$total_items = 0;
$total_value = 0;
$pesanan_data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $total_items += $row['jumlah_item'];
        $total_value += $row['total_harga'];
        $pesanan_data[] = $row;
    }
}
?>

<!-- CSS konsisten dengan pelanggan -->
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
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%) !important;
    border-bottom: none;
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

/* Info cards - Warna konsisten */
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

/* Warna utama konsisten */
.text-primary { color: #3498db !important; }
.text-success { color: #000603ff !important; }
.text-warning { color: #f39c12 !important; }
.text-danger { color: #e74c3c !important; }
.text-info { color: #17a2b8 !important; }

.bg-primary { background-color: #3498db !important; }
.bg-success { background-color: #020b06ff !important; }
.bg-warning { background-color: #f39c12 !important; }
.bg-danger { background-color: #e74c3c !important; }
.bg-info { background-color: #17a2b8 !important; }

/* Light variants */
.bg-primary-light { background-color: #e3f2fd !important; }
.bg-success-light { background-color: #d4edda !important; }
.bg-warning-light { background-color: #fff3cd !important; }
.bg-danger-light { background-color: #f8d7da !important; }
.bg-info-light { background-color: #d1ecf1 !important; }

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

/* Button styling - Warna konsisten */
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

.btn-success {
    background-color: #2ecc71;
    color: white;
}

.btn-success:hover {
    background-color: #27ae60;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(46, 204, 113, 0.3);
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

.btn-outline-success {
    border-color: #2ecc71;
    color: #2ecc71;
}

.btn-outline-success:hover {
    background-color: #2ecc71;
    color: white;
}

/* Alert styling */
.alert {
    border-radius: 8px;
    border: none;
    padding: 15px 20px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border-left: 4px solid #2ecc71;
}

.alert-warning {
    background-color: #fff3cd;
    color: #856404;
    border-left: 4px solid #f39c12;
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

/* Badge styling - Warna konsisten */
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
.badge.bg-secondary { background-color: #6c757d !important; }

/* Status badges - Warna konsisten */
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

/* Modal styling */
.modal-content {
    border-radius: 10px;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.modal-header {
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    color: white;
    border-bottom: none;
}

.modal-footer {
    border-top: 1px solid #e0e0e0;
}

/* Text styling */
.text-muted {
    color: #95a5a6 !important;
}

.text-dark {
    color: #2c3e50 !important;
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

/* Responsive */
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
                                <i class="fa fa-cogs text-warning fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="mb-1"><strong>Pesanan Diproses</strong></h4>
                                <p class="mb-0 opacity-75">Kelola pesanan yang sedang dalam proses pengerjaan</p>
                            </div>
                        </div>
                        <div>
                            <a href="daftar_pesanan.php?status=diproses" class="btn btn-light btn-sm shadow-sm mr-2">
                                <i class="fa fa-arrow-left mr-1"></i> Kembali ke Daftar
                            </a>
                            <a href="daftar_pesanan.php?status=baru" class="btn btn-outline-light btn-sm shadow-sm">
                                <i class="fa fa-clock mr-1"></i> Lihat Pesanan Baru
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
                                    <input type="text" class="form-control border-left-0" placeholder="Cari nomor pesanan atau pelanggan..." id="searchInput">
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
                                <div class="card border-left-warning shadow h-100 py-2 border-0">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                    Dalam Proses</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php echo count($pesanan_data); ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fa fa-hourglass-half fa-2x text-warning opacity-25"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-left-primary shadow h-100 py-2 border-0">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Total Barang</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php echo $total_items; ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fa fa-shopping-cart fa-2x text-primary opacity-25"></i>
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
                                                    Total Nilai</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    Rp <?php echo number_format($total_value, 0, ',', '.'); ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fa fa-money-bill-wave fa-2x text-success opacity-25"></i>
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
                                                    Rata-rata</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php echo count($pesanan_data) > 0 ? ceil($total_items / count($pesanan_data)) : 0; ?> item/pesanan
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fa fa-chart-bar fa-2x text-info opacity-25"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pesanan Table -->
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <h5 class="mb-0 d-flex align-items-center">
                                        <i class="fa fa-list text-warning mr-2"></i>
                                        Daftar Pesanan Diproses
                                        <span class="badge bg-warning ml-2"><?php echo count($pesanan_data); ?> pesanan</span>
                                    </h5>
                                </div>
                                <div class="search-box">
                                    <div class="input-group shadow-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-white">
                                                <i class="fa fa-search text-muted"></i>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control" id="tableSearchInput" 
                                               placeholder="Cari nomor pesanan atau pelanggan...">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body p-0">
                                <?php if (count($pesanan_data) > 0): ?>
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
                                            foreach ($pesanan_data as $row): 
                                                $total_format = 'Rp ' . number_format($row['total_harga'], 0, ',', '.');
                                                $barang_text = strlen($row['barang_pesanan']) > 40 ? substr($row['barang_pesanan'], 0, 40) . '...' : $row['barang_pesanan'];
                                                $avatar_letter = strtoupper(substr($row['nama_pelanggan'], 0, 1));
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
                                                    <div class="d-flex align-items-center">
                                                        <div class="mr-3">
                                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                                                <?php echo $avatar_letter; ?>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-1 text-dark"><?php echo htmlspecialchars($row['nama_pelanggan']); ?></h6>
                                                            <small class="text-muted">Kasir: <?php echo htmlspecialchars($row['nama_kasir']); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="items-info">
                                                        <p class="mb-1 text-truncate" style="max-width: 200px;"><?php echo htmlspecialchars($barang_text); ?></p>
                                                        <span class="badge bg-primary">
                                                            <i class="fa fa-cube me-1"></i><?php echo $row['jumlah_item']; ?> item
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="amount fw-bold text-success"><?php echo $total_format; ?></span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge status-badge status-diproses">
                                                        DIPROSES
                                                    </span>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <div class="btn-group btn-group-sm shadow-sm" role="group">
                                                        <button class="btn btn-info btn-detail" onclick="showDetail(<?php echo $row['id_pesanan']; ?>)" 
                                                        data-toggle="tooltip" title="Detail Pesanan">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    
                                                    <button class="btn btn-success btn-selesai" onclick="selesaikanPesanan(<?php echo $row['id_pesanan']; ?>, '<?php echo htmlspecialchars(addslashes($row['nomor_pesanan'])); ?>')" data-toggle="tooltip" title="Selesaikan Pesanan">
                                                        <i class="fa fa-check"></i>
                                                    </button>
                                                    
                                                    <button class="btn btn-danger btn-batal" onclick="batalPesanan(<?php echo $row['id_pesanan']; ?>, '<?php echo htmlspecialchars(addslashes($row['nomor_pesanan'])); ?>')" data-toggle="tooltip" title="Batalkan Pesanan">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                </div>
                                            </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php else: ?>
                                <div class="empty-state text-center py-5">
                                    <div class="empty-icon mb-4">
                                        <i class="fa fa-cogs fa-4x text-muted"></i>
                                    </div>
                                    <h5 class="empty-title mb-3 text-muted">Tidak ada pesanan diproses</h5>
                                    <p class="empty-subtitle text-muted mb-4">
                                        Saat ini tidak ada pesanan yang sedang dalam proses pengerjaan.
                                        Semua pesanan sudah selesai atau belum ada yang diproses.
                                    </p>
                                    <div class="mt-3">
                                        <a href="daftar_pesanan.php?status=baru" class="btn btn-primary mr-2">
                                            <i class="fa fa-clock mr-1"></i> Lihat Pesanan Baru
                                        </a>
                                        <a href="pesanan_baru.php" class="btn btn-success">
                                            <i class="fa fa-plus mr-1"></i> Buat Pesanan Baru
                                        </a>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (count($pesanan_data) > 0): ?>
                            <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-3">
                                <div class="text-muted">
                                    <i class="fa fa-info-circle mr-1 text-primary"></i>
                                    Menampilkan <strong><span id="dataCount"><?php echo count($pesanan_data); ?></span></strong> pesanan diproses
                                </div>
                                <div>
                                    <a href="laporan_pesanan.php?status=diproses" class="btn btn-outline-primary btn-sm mr-2">
                                        <i class="fa fa-chart-bar mr-1"></i> Laporan Pesanan
                                    </a>
                                    <button class="btn btn-outline-secondary btn-sm" onclick="printTable()">
                                        <i class="fa fa-print mr-1"></i> Cetak
                                    </button>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="detailModalLabel"><i class="fa fa-info-circle mr-2"></i> Detail Pesanan</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modalDetailContent">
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
function selesaikanPesanan(id_pesanan, nomor_pesanan) {
    if (confirm('Tandai pesanan ' + nomor_pesanan + ' sebagai selesai?')) {
        showLoading('Menyelesaikan pesanan...');
        
        $.ajax({
            url: 'update_status.php',
            type: 'POST',
            data: {
                id_pesanan: id_pesanan,
                status: 'selesai'
            },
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
                        $('.badge.bg-warning').text(count + ' pesanan');
                        $('#dataCount').text(count);
                    });
                } else {
                    showNotification('error', 'Gagal: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                hideLoading();
                showNotification('error', 'Terjadi kesalahan koneksi');
            }
        });
    }
}

function batalPesanan(id_pesanan, nomor_pesanan) {
    if (confirm('Batalkan pesanan ' + nomor_pesanan + '? Pesanan akan dipindahkan ke status "Dibatalkan".')) {
        showLoading('Membatalkan pesanan...');
        
        $.ajax({
            url: 'update_status.php',
            type: 'POST',
            data: {
                id_pesanan: id_pesanan,
                status: 'dibatalkan'
            },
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
                        $('.badge.bg-warning').text(count + ' pesanan');
                        $('#dataCount').text(count);
                    });
                } else {
                    showNotification('error', 'Gagal: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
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
// FUNGSI PENCARIAN DAN UTILITAS
// =============================================
function performTableSearch(searchTerm) {
    searchTerm = searchTerm.toLowerCase().trim();
    
    if (searchTerm === '') {
        $('#pesananTable tbody tr').show();
        updateTableCounter();
        return;
    }
    
    let foundAny = false;
    
    $('#pesananTable tbody tr.table-row').each(function() {
        const nomorPesanan = $(this).find('td:nth-child(2)').text().toLowerCase();
        const namaPelanggan = $(this).find('td:nth-child(3) h6').text().toLowerCase();
        
        const matchesSearch = nomorPesanan.includes(searchTerm) || 
                             namaPelanggan.includes(searchTerm);
        
        if (matchesSearch) {
            $(this).show();
            foundAny = true;
        } else {
            $(this).hide();
        }
    });
    
    updateTableCounter();
}

function updateTableCounter() {
    const visibleRows = $('#pesananTable tbody tr.table-row:visible').length;
    $('#dataCount').text(visibleRows);
}

function printTable() {
    var printWindow = window.open('', '_blank');
    printWindow.document.write('<html><head><title>Pesanan Diproses</title>');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
    printWindow.document.write('h1 { text-align: center; color: #f39c12; margin-bottom: 30px; }');
    printWindow.document.write('table { width: 100%; border-collapse: collapse; margin-top: 20px; }');
    printWindow.document.write('th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }');
    printWindow.document.write('th { background-color: #f8f9fc; }');
    printWindow.document.write('.status-badge { padding: 5px 10px; border-radius: 15px; font-size: 12px; }');
    printWindow.document.write('.status-diproses { background: #fff3cd; color: #f39c12; }');
    printWindow.document.write('</style>');
    printWindow.document.write('</head><body>');
    
    printWindow.document.write('<h1>PESANAN DIPROSES</h1>');
    printWindow.document.write('<p style="text-align: center; color: #666;">Tanggal cetak: ' + new Date().toLocaleDateString('id-ID') + '</p>');
    
    // Clone tabel untuk print
    var table = document.getElementById('pesananTable').cloneNode(true);
    
    // Hapus kolom aksi
    var rows = table.getElementsByTagName('tr');
    for (var i = 0; i < rows.length; i++) {
        var cells = rows[i].cells;
        if (cells.length >= 7) {
            cells[6].remove(); // Hapus kolom aksi (terakhir)
        }
    }
    
    printWindow.document.write(table.outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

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
    console.log("Script pesanan diproses dimuat...");
    
    // Event Listeners
    $('#btnSearch').on('click', function() {
        const searchTerm = $('#searchInput').val();
        performTableSearch(searchTerm);
    });
    
    $('#tableSearchInput').on('keyup', function(e) {
        if (e.key === 'Enter') {
            performTableSearch($(this).val());
        } else {
            // Real-time search dengan delay
            clearTimeout(window.searchTimeout);
            window.searchTimeout = setTimeout(() => {
                performTableSearch($(this).val());
            }, 300);
        }
    });
    
    $('#searchInput').on('keyup', function(e) {
        if (e.key === 'Enter') {
            performTableSearch($(this).val());
        }
    });
    
    $('#btnRefresh').on('click', function() {
        window.location.reload();
    });
    
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Inisialisasi awal
    updateTableCounter();
    console.log("Event listeners pesanan diproses dipasang!");
});
</script>