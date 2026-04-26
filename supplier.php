<?php
require 'config/koneksi.php';
include 'header.php';

$page_title = "Master Data Supplier";
?>

<div class="content">
    <div class="animated fadeIn">
        <!-- Card Header -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow border-0">
                    <div class="card-header bg-gradient-success text-white d-flex justify-content-between align-items-center py-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-white p-3 mr-3 shadow-sm">
                                <i class="fa fa-truck text-success fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="mb-1"><strong>Master Data Supplier</strong></h4>
                                <p class="mb-0 opacity-75">Kelola data supplier dengan mudah dan cepat</p>
                            </div>
                        </div>
                        <div>
                            <a href="tambah_supplier.php" class="btn btn-light btn-sm shadow-sm">
                                <i class="fa fa-plus mr-1"></i> Tambah Supplier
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
                                            <i class="fa fa-search text-success"></i>
                                        </span>
                                    </div>
                                    <input type="text" class="form-control border-left-0" placeholder="Cari nama supplier..." id="searchInput">
                                    <div class="input-group-append">
                                        <button class="btn btn-success" type="button" id="btnSearch">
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
                                <div class="card border-left-success shadow h-100 py-2 border-0">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                    Total Supplier</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php 
                                                    $total = $koneksi->query("SELECT COUNT(*) as total FROM supplier")->fetch_assoc()['total'];
                                                    echo $total;
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fa fa-truck fa-2x text-success opacity-25"></i>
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
                                                    Punya Email</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php 
                                                    $email = $koneksi->query("SELECT COUNT(*) as total FROM supplier WHERE email IS NOT NULL AND email != ''")->fetch_assoc()['total'];
                                                    echo $email;
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fa fa-envelope fa-2x text-primary opacity-25"></i>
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
                                                    Baru Bulan Ini</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php 
                                                    $bulan_ini = $koneksi->query("SELECT COUNT(*) as total FROM supplier WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())")->fetch_assoc()['total'];
                                                    echo $bulan_ini;
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fa fa-calendar fa-2x text-warning opacity-25"></i>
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
                                                    Telepon Lengkap</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php 
                                                    $telepon = $koneksi->query("SELECT COUNT(*) as total FROM supplier WHERE telepon IS NOT NULL AND telepon != ''")->fetch_assoc()['total'];
                                                    echo $telepon;
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fa fa-phone fa-2x text-info opacity-25"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Table Supplier -->
                        <div class="table-responsive">
                            <table class="table table-hover" id="supplierTable">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="5%" class="text-center">No</th>
                                        <th width="20%">Nama Supplier</th>
                                        <th width="15%">Telepon</th>
                                        <th width="20%">Email</th>
                                        <th width="25%">Alamat</th>
                                        <th width="10%" class="text-center">Tanggal Daftar</th>
                                        <th width="15%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody">
                                    <?php
                                    // Query data supplier
                                    $query = "SELECT * FROM supplier ORDER BY id_supplier DESC";
                                    $supplier = $koneksi->query($query);
                                    $totalRows = $supplier->num_rows;
                                    
                                    $no = 1;
                                    while($row = $supplier->fetch_assoc()){
                                    ?>
                                    <tr class="supplier-row" 
                                        data-id="<?= $row['id_supplier'] ?>"
                                        data-nama="<?= htmlspecialchars($row['nama_supplier']) ?>"
                                        data-telepon="<?= htmlspecialchars($row['telepon'] ?? '') ?>"
                                        data-email="<?= htmlspecialchars($row['email'] ?? '') ?>"
                                        data-alamat="<?= htmlspecialchars($row['alamat'] ?? '') ?>"
                                        data-tanggal="<?= date('d F Y H:i', strtotime($row['created_at'])) ?>">
                                        <td class="text-center align-middle"><?= $no++ ?></td>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3">
                                                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                        <?= strtoupper(substr($row['nama_supplier'], 0, 1)) ?>
                                                    </div>
                                                </div>
                                                <div>
                                                    <strong class="nama-supplier"><?= htmlspecialchars($row['nama_supplier']) ?></strong>
                                                    <br>
                                                    <small class="text-muted">ID: SUP-<?= str_pad($row['id_supplier'], 4, '0', STR_PAD_LEFT) ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div>
                                                <?php if($row['telepon']): ?>
                                                <span class="h6 text-dark">
                                                    <i class="fa fa-phone mr-1 text-success"></i>
                                                    <?= htmlspecialchars($row['telepon']) ?>
                                                </span>
                                                <br>
                                                <small class="text-muted">WhatsApp</small>
                                                <?php else: ?>
                                                <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div>
                                                <?php if($row['email']): ?>
                                                <span class="text-dark">
                                                    <i class="fa fa-envelope mr-1 text-success"></i>
                                                    <?= htmlspecialchars($row['email']) ?>
                                                </span>
                                                <br>
                                                <small class="text-muted">Email aktif</small>
                                                <?php else: ?>
                                                <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="align-middle">
                                            <div>
                                                <?php if($row['alamat']): ?>
                                                <span class="text-dark">
                                                    <i class="fa fa-map-marker mr-1 text-success"></i>
                                                    <?= htmlspecialchars(mb_strimwidth($row['alamat'], 0, 50, '...')) ?>
                                                </span>
                                                <br>
                                                <small class="text-muted">Alamat lengkap</small>
                                                <?php else: ?>
                                                <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle">
                                            <div>
                                                <span class="text-dark"><?= date('d/m/Y', strtotime($row['created_at'])) ?></span>
                                                <br>
                                                <small class="text-muted"><?= date('H:i', strtotime($row['created_at'])) ?></small>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle">
                                            <div class="btn-group btn-group-sm shadow-sm" role="group">
                                                <a href="edit_supplier.php?id=<?= $row['id_supplier'] ?>" 
                                                   class="btn btn-warning btn-edit" 
                                                   data-toggle="tooltip" 
                                                   title="Edit Supplier">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a href="hapus_supplier.php?id=<?= $row['id_supplier'] ?>" 
                                                   class="btn btn-danger btn-delete" 
                                                   onclick="return confirmDelete('<?= htmlspecialchars(addslashes($row['nama_supplier'])) ?>')"
                                                   data-toggle="tooltip" 
                                                   title="Hapus Supplier">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                    
                                    <?php if($totalRows == 0): ?>
                                    <tr id="emptyState">
                                        <td colspan="7" class="text-center py-5">
                                            <div class="empty-state">
                                                <i class="fa fa-truck fa-4x text-muted mb-3"></i>
                                                <h4 class="text-muted">Belum Ada Data Supplier</h4>
                                                <p class="text-muted">Mulai dengan menambahkan supplier baru</p>
                                                <a href="tambah_supplier.php" class="btn btn-success mt-2 shadow-sm">
                                                    <i class="fa fa-plus mr-1"></i> Tambah Supplier Pertama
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
                                        <i class="fa fa-info-circle mr-1 text-success"></i>
                                        Menampilkan <strong><span id="dataCount"><?= $totalRows ?></span></strong> data supplier
                                    </p>
                                    <div>
                                        <?php if($totalRows > 0): ?>
                                        <a href="laporan_supplier.php" class="btn btn-outline-success btn-sm mr-2">
                                            <i class="fa fa-chart-bar mr-1"></i> Laporan Supplier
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

<!-- Modal Detail Supplier -->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-gradient-success text-white">
                <h5 class="modal-title" id="detailModalLabel"><i class="fa fa-info-circle mr-2"></i> Detail Supplier</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="card bg-light" style="border: none;">
                            <div class="card-body py-5">
                                <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center mx-auto" 
                                     style="width: 120px; height: 120px; font-size: 48px;" 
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
                                <th width="30%" class="bg-light">Nama Supplier</th>
                                <td id="detailNama">-</td>
                            </tr>
                            <tr>
                                <th class="bg-light">ID Supplier</th>
                                <td id="detailId">-</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Telepon/WhatsApp</th>
                                <td id="detailTelepon">-</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Email</th>
                                <td id="detailEmail">-</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Alamat</th>
                                <td id="detailAlamat">-</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tanggal Daftar</th>
                                <td id="detailTanggal">-</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <a href="#" id="btnEditModal" class="btn btn-success">
                    <i class="fa fa-edit mr-1"></i> Edit Supplier
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'sidebar.php';?>

<style>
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

/* Header dan card - Warna utama berdasarkan card header */
.card-header.bg-gradient-success {
    background: linear-gradient(135deg, #4e73df 0%, #6a8bff 100%) !important;
    border-bottom: 3px solid #2e59d9;
    padding: 1.5rem !important;
}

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
    border-color: #4e73df;
    box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.2);
    outline: none;
}

/* Info cards - Warna disesuaikan dengan tema biru */
.card.border-left-success {
    border-left: 4px solid #4e73df !important;
    background-color: white;
    transition: all 0.3s ease;
    cursor: pointer;
}

.card.border-left-primary {
    border-left: 4px solid #4e73df !important;
    background-color: white;
    transition: all 0.3s ease;
    cursor: pointer;
}

.card.border-left-warning {
    border-left: 4px solid #ffb74d !important;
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

.card.border-left-success:hover,
.card.border-left-primary:hover,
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

/* Avatar circles - Warna biru */
.rounded-circle.bg-success {
    background-color: #4e73df !important;
    box-shadow: 0 3px 6px rgba(78, 115, 223, 0.3);
    font-weight: bold;
    font-size: 18px;
}

/* Button styling - Warna utama biru */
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
    color: #4e73df;
    border: 1px solid #e0e0e0;
}

.btn-light:hover {
    background-color: #f8f9fa;
    border-color: #4e73df;
}

/* BUTTON UTAMA - Warna biru */
.btn-success {
    background-color: #4e73df !important;
    border-color: #4e73df !important;
}

.btn-success:hover {
    background-color: #2e59d9 !important;
    border-color: #2e59d9 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(78, 115, 223, 0.3);
}

.btn-outline-success {
    color: #4e73df;
    border: 2px solid #4e73df;
    background-color: white;
}

.btn-outline-success:hover {
    background-color: #4e73df;
    color: white;
    border-color: #4e73df;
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
    background-color: #ffb74d;
    color: white;
    border-color: #ffb74d;
}

.btn-warning:hover {
    background-color: #ffa726;
    border-color: #ffa726;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(255, 183, 77, 0.3);
}

.btn-danger {
    background-color: #f44336;
    color: white;
    border-color: #f44336;
}

.btn-danger:hover {
    background-color: #d32f2f;
    border-color: #d32f2f;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(244, 67, 54, 0.3);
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
    background: linear-gradient(135deg, #4e73df 0%, #6a8bff 100%) !important;
    border-bottom: 2px solid rgba(255,255,255,0.2);
}

.modal-footer {
    border-top: 1px solid #e0e0e0;
}

/* Text styling - Warna teks biru */
.text-muted {
    color: #95a5a6 !important;
}

.text-success {
    color: #4e73df !important;
}

.text-dark {
    color: #2c3e50 !important;
}

/* Ikon dengan warna biru */
.fa-truck.text-success,
.fa-search.text-success,
.fa-phone.text-success,
.fa-envelope.text-success,
.fa-map-marker.text-success,
.fa-info-circle.text-success {
    color: #4e73df !important;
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

/* Efek tambahan untuk konsistensi warna */
.bg-gradient-primary {
    background: linear-gradient(135deg, #4e73df 0%, #6a8bff 100%) !important;
}

/* Warna latar belakang untuk elemen hover */
.table-hover tbody tr:hover {
    background-color: #f0f5ff !important;
}

/* Border color untuk input focus */
input:focus, select:focus, textarea:focus {
    border-color: #4e73df !important;
}

/* Badge dengan warna tema */
.badge-success {
    background-color: #4e73df !important;
}

/* Pagination warna tema */
.page-item.active .page-link {
    background-color: #4e73df;
    border-color: #4e73df;
}

.page-link {
    color: #4e73df;
}

.page-link:hover {
    color: #2e59d9;
}

/* Alert dengan warna tema */
.alert-success {
    background-color: #e8f4ff;
    border-color: #4e73df;
    color: #2c3e50;
}
</style>

<script>
// Fungsi konfirmasi hapus
function confirmDelete(namaSupplier) {
    return confirm(`Apakah Anda yakin ingin menghapus supplier:\n\n"${namaSupplier}"\n\nData yang sudah dihapus tidak dapat dikembalikan!`);
}

// Fungsi cetak tabel
function printTable() {
    var printWindow = window.open('', '_blank');
    printWindow.document.write('<html><head><title>Daftar Supplier</title>');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
    printWindow.document.write('h1 { text-align: center; color: #3498db; }');
    printWindow.document.write('table { width: 100%; border-collapse: collapse; margin-top: 20px; }');
    printWindow.document.write('th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }');
    printWindow.document.write('th { background-color: #f8f9fc; }');
    printWindow.document.write('</style>');
    printWindow.document.write('</head><body>');
    
    printWindow.document.write('<h1>DAFTAR SUPPLIER</h1>');
    printWindow.document.write('<p>Tanggal: ' + new Date().toLocaleDateString('id-ID') + '</p>');
    
    // Clone tabel untuk print
    var table = document.getElementById('supplierTable').cloneNode(true);
    
    // Hapus kolom aksi
    var rows = table.getElementsByTagName('tr');
    for (var i = 0; i < rows.length; i++) {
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

// Fungsi untuk menampilkan detail supplier
function showSupplierDetail(button) {
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');
    const telepon = button.getAttribute('data-telepon');
    const email = button.getAttribute('data-email');
    const alamat = button.getAttribute('data-alamat');
    const tanggal = button.getAttribute('data-tanggal');
    
    console.log("Detail supplier:", { id, nama, telepon, email, alamat, tanggal });
    
    // Set avatar
    const avatarModal = document.getElementById('avatarModal');
    if (avatarModal) {
        avatarModal.textContent = nama ? nama.charAt(0).toUpperCase() : '?';
    }
    
    // Set data lainnya
    const modalNama = document.getElementById('modalNama');
    const modalId = document.getElementById('modalId');
    const detailNama = document.getElementById('detailNama');
    const detailId = document.getElementById('detailId');
    const detailTelepon = document.getElementById('detailTelepon');
    const detailEmail = document.getElementById('detailEmail');
    const detailAlamat = document.getElementById('detailAlamat');
    const detailTanggal = document.getElementById('detailTanggal');
    const btnEditModal = document.getElementById('btnEditModal');
    
    if (modalNama) modalNama.textContent = nama || '-';
    if (modalId) modalId.textContent = 'ID: SUP-' + String(id).padStart(4, '0');
    if (detailNama) detailNama.textContent = nama || '-';
    if (detailId) detailId.textContent = 'SUP-' + String(id).padStart(4, '0');
    if (detailTelepon) detailTelepon.textContent = telepon || '-';
    if (detailEmail) detailEmail.textContent = email || '-';
    if (detailAlamat) detailAlamat.textContent = alamat || '-';
    if (detailTanggal) detailTanggal.textContent = tanggal || '-';
    if (btnEditModal) btnEditModal.href = 'edit_supplier.php?id=' + id;
    
    // Tampilkan modal menggunakan jQuery Bootstrap
    $('#detailModal').modal('show');
}

// Tunggu sampai DOM siap
document.addEventListener('DOMContentLoaded', function() {
    console.log("Script supplier dimuat...");
    
    // Fungsi untuk update counter
    function updateCounter() {
        const visibleRows = document.querySelectorAll('.supplier-row:not([style*="display: none"])');
        const countElement = document.getElementById('dataCount');
        if (countElement) {
            countElement.textContent = visibleRows.length;
        }
        console.log("Total supplier terlihat:", visibleRows.length);
    }
    
    // Fungsi search
    function performSearch(searchTerm) {
        console.log("Mencari:", searchTerm);
        searchTerm = searchTerm.toLowerCase().trim();
        
        if (searchTerm === '') {
            document.querySelectorAll('.supplier-row').forEach(row => {
                row.style.display = '';
            });
            updateCounter();
            return;
        }
        
        let foundAny = false;
        
        document.querySelectorAll('.supplier-row').forEach(row => {
            const namaElement = row.querySelector('.nama-supplier');
            const namaSupplier = namaElement ? namaElement.textContent.toLowerCase() : '';
            const telepon = row.getAttribute('data-telepon') || '';
            const email = row.getAttribute('data-email') || '';
            
            const matchesSearch = namaSupplier.includes(searchTerm) || 
                                 telepon.toLowerCase().includes(searchTerm) || 
                                 email.toLowerCase().includes(searchTerm);
            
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
    
    // Pastikan semua tombol aksi berfungsi
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function(e) {
            console.log("Tombol edit diklik:", this.href);
            // Link sudah bekerja dengan benar
        });
    });
    
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            console.log("Tombol hapus diklik:", this.href);
            // Konfirmasi sudah ditangani oleh onclick attribute
        });
    });
    
    // Tambahkan event listener untuk mencegah default behavior jika diperlukan
    document.querySelectorAll('a[href="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
        });
    });
});

// Handler untuk modal detail (alternatif menggunakan jQuery)
$(document).ready(function() {
    // Pastikan modal bisa ditutup dengan tombol close
    $('.modal .close, .modal .btn-secondary').on('click', function() {
        $(this).closest('.modal').modal('hide');
    });
    
    // Tambahkan efek hover pada tombol aksi
    $('.btn-group-sm .btn').hover(
        function() {
            $(this).css({
                'transform': 'translateY(-2px)',
                'box-shadow': '0 3px 8px rgba(0,0,0,0.1)'
            });
        },
        function() {
            $(this).css({
                'transform': 'translateY(0)',
                'box-shadow': 'none'
            });
        }
    );
});
</script>

<?php include 'footer.php'; ?>