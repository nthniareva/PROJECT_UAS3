<?php
session_start();
require 'config/koneksi.php';

$page_title = "Laporan Supplier";
include 'header.php';

// Query data supplier
$query = "SELECT s.*, 
          COUNT(b.id_barang) as jumlah_barang,
          SUM(b.stok) as total_stok_supplied,
          SUM(b.harga * b.stok) as nilai_stok
          FROM supplier s
          LEFT JOIN barang b ON s.nama_supplier LIKE CONCAT('%', 'Supplier', '%')
          GROUP BY s.id_supplier
          ORDER BY s.created_at DESC";
$supplier = $koneksi->query($query);

// Query statistik
$total_query = "SELECT 
                COUNT(*) as total_supplier,
                COUNT(DISTINCT telepon) as supplier_aktif,
                AVG(LENGTH(alamat)) as rata_detail
                FROM supplier";
$total_result = $koneksi->query($total_query);
$statistik = $total_result->fetch_assoc();

// Simulasi data pembelian dari supplier (dummy data - dalam aplikasi nyata dari tabel pembelian)
$pembelian_supplier = [
    'Supplier A' => ['transaksi' => 12, 'total' => 45000000],
    'Supplier B' => ['transaksi' => 8, 'total' => 28000000],
    'Supplier C' => ['transaksi' => 5, 'total' => 15000000],
];
?>

<style>
/* ========== RESET & BASE ========== */
body {
    background-color: #f8fafc !important;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #334155;
}

/* ========== BREADCRUMB ========== */
.breadcrumb-clean {
    background: white;
    border-radius: 10px;
    padding: 16px 20px;
    margin-bottom: 25px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    border: 1px solid #e2e8f0;
}

.breadcrumb-item a {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 500;
}

.breadcrumb-item.active {
    color: #64748b;
    font-weight: 600;
}

/* ========== MAIN CONTAINER ========== */
.main-container {
    background: white;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 25px;
    overflow: hidden;
}

/* ========== HEADER ========== */
.header-section {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    padding: 24px 30px;
    border-bottom: 1px solid #e2e8f0;
}

.header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
}

.header-title h3 {
    color: white;
    font-weight: 700;
    margin: 0;
    font-size: 22px;
}

.header-title p {
    color: rgba(255, 255, 255, 0.9);
    margin: 5px 0 0 0;
    font-size: 14px;
}

.header-actions {
    display: flex;
    gap: 10px;
}

/* ========== STATS GRID ========== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding: 25px 30px;
    background: white;
    border-bottom: 1px solid #e2e8f0;
}

.stat-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px;
    transition: all 0.2s;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
}

.stat-card:hover {
    border-color: #8b5cf6;
    box-shadow: 0 4px 12px rgba(139, 92, 246, 0.08);
}

.stat-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 15px;
}

.stat-title {
    color: #64748b;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon i {
    font-size: 18px;
    color: white;
}

.stat-value {
    font-size: 28px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 10px;
}

.stat-trend {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 14px;
}

.trend-up {
    color: #10b981;
}

.trend-down {
    color: #ef4444;
}

.trend-neutral {
    color: #64748b;
}

.stat-subtext {
    color: #64748b;
    font-size: 13px;
    margin-top: 5px;
}

/* ========== SUPPLIER PERFORMANCE ========== */
.performance-grid {
    padding: 25px 30px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}

.performance-title {
    color: #334155;
    font-weight: 600;
    font-size: 16px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.performance-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 15px;
}

.performance-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px;
    transition: all 0.2s;
}

.performance-card:hover {
    border-color: #8b5cf6;
    box-shadow: 0 4px 12px rgba(139, 92, 246, 0.08);
}

.performance-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 15px;
}

.supplier-name {
    font-weight: 700;
    color: #334155;
    font-size: 16px;
}

.supplier-rating {
    background: #fef3c7;
    color: #92400e;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.performance-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-top: 15px;
}

.stat-item {
    text-align: center;
    padding: 10px;
    background: #f8fafc;
    border-radius: 8px;
}

.stat-label {
    color: #64748b;
    font-size: 12px;
    margin-bottom: 5px;
}

.stat-number {
    font-weight: 700;
    color: #334155;
    font-size: 16px;
}

/* ========== TABLE SECTION ========== */
.table-section {
    padding: 25px 30px;
    background: white;
}

.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.table-title {
    color: #334155;
    font-weight: 600;
    font-size: 16px;
    margin: 0;
}

.table-badge {
    background: #8b5cf6;
    color: white;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
}

/* ========== TABLE STYLING ========== */
.data-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin-bottom: 20px;
}

.data-table thead th {
    background: #f8fafc;
    color: #334155;
    font-weight: 600;
    padding: 15px;
    text-align: left;
    border-bottom: 2px solid #e2e8f0;
    font-size: 14px;
}

.data-table tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: background-color 0.2s;
}

.data-table tbody tr:hover {
    background-color: #f8fafc;
}

.data-table tbody td {
    padding: 15px;
    color: #475569;
    font-size: 14px;
    border-bottom: 1px solid #f1f5f9;
}

/* ========== BADGE STATUS ========== */
.badge-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
}

.supplier-aktif {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.supplier-nonaktif {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
}

/* ========== CONTACT INFO ========== */
.contact-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #64748b;
}

.contact-item i {
    width: 16px;
    text-align: center;
    color: #8b5cf6;
}

/* ========== EMPTY STATE ========== */
.empty-state {
    text-align: center;
    padding: 40px 20px;
}

.empty-icon {
    font-size: 48px;
    color: #cbd5e1;
    margin-bottom: 15px;
}

.empty-text h5 {
    color: #64748b;
    margin-bottom: 8px;
}

.empty-text p {
    color: #94a3b8;
    font-size: 14px;
}

/* ========== FOOTER ========== */
.table-footer {
    background: #f8fafc;
    padding: 20px 30px;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.action-buttons {
    display: flex;
    gap: 10px;
}

.timestamp {
    color: #64748b;
    font-size: 13px;
}

/* ========== BUTTONS ========== */
.btn {
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 500;
    font-size: 14px;
    border: 1px solid;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-primary {
    background: #8b5cf6;
    color: white;
    border-color: #8b5cf6;
}

.btn-primary:hover {
    background: #7c3aed;
    border-color: #7c3aed;
}

.btn-secondary {
    background: white;
    color: #334155;
    border-color: #cbd5e1;
}

.btn-secondary:hover {
    background: #f8fafc;
    border-color: #94a3b8;
}

.btn-outline {
    background: white;
    color: #8b5cf6;
    border-color: #8b5cf6;
}

.btn-outline:hover {
    background: #8b5cf6;
    color: white;
}

.btn-light {
    background: white;
    color: #334155;
    border-color: #e2e8f0;
}

.btn-light:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
}

.btn-sm {
    padding: 8px 16px;
    font-size: 13px;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 768px) {
    .header-content {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .header-actions {
        width: 100%;
        justify-content: flex-start;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .performance-cards {
        grid-template-columns: 1fr;
    }
    
    .table-header,
    .table-footer {
        flex-direction: column;
        align-items: stretch;
    }
    
    .action-buttons {
        justify-content: flex-start;
    }
    
    .data-table {
        font-size: 13px;
    }
    
    .data-table thead th,
    .data-table tbody td {
        padding: 12px 10px;
    }
}

/* ========== PRINT STYLES ========== */
@media print {
    .header-actions,
    .performance-grid,
    .btn,
    .table-footer .action-buttons {
        display: none !important;
    }
    
    .main-container {
        border: none;
        box-shadow: none;
    }
    
    .data-table {
        border: 1px solid #000;
    }
    
    .data-table thead th {
        background: #f0f0f0 !important;
        border-bottom: 2px solid #000;
    }
}
</style>

<div class="content master-margin-fix">
    <div class="animated fadeIn">
        <!-- Main Container -->
        <div class="main-container">
            <!-- Header Section -->
            <div class="header-section">
                <div class="header-content">
                    <div class="header-title">
                        <h3><i class="fa fa-truck mr-2"></i> Laporan Supplier</h3>
                        <p>Data dan performa supplier pemasok barang</p>
                    </div>
                    <div class="header-actions">
                        <a href="dashboard.php" class="btn btn-light btn-sm">
                            <i class="fa fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button class="btn btn-light btn-sm" onclick="window.print()">
                            <i class="fa fa-print mr-1"></i> Cetak
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <!-- Total Supplier -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-title">TOTAL SUPPLIER</div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);">
                            <i class="fa fa-users"></i>
                        </div>
                    </div>
                    <div class="stat-value"><?= number_format($statistik['total_supplier'] ?? 0) ?></div>
                    <div class="stat-subtext">Supplier terdaftar</div>
                </div>

                <!-- Supplier Aktif -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-title">SUPPLIER AKTIF</div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                            <i class="fa fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="stat-value"><?= number_format($statistik['supplier_aktif'] ?? 0) ?></div>
                    <div class="stat-subtext">Dengan kontak valid</div>
                </div>

                <!-- Barang dari Supplier -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-title">RATA-RATA DETAIL</div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);">
                            <i class="fa fa-info-circle"></i>
                        </div>
                    </div>
                    <div class="stat-value"><?= number_format($statistik['rata_detail'] ?? 0, 0) ?></div>
                    <div class="stat-subtext">Karakter informasi supplier</div>
                </div>

                <!-- Update Terakhir -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-title">UPDATE TERAKHIR</div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                            <i class="fa fa-calendar-alt"></i>
                        </div>
                    </div>
                    <div class="stat-value">
                        <?php
                        $last_update = $koneksi->query("SELECT MAX(created_at) as last_update FROM supplier")->fetch_assoc()['last_update'];
                        if ($last_update) {
                            echo date('d M', strtotime($last_update));
                        } else {
                            echo '-';
                        }
                        ?>
                    </div>
                    <div class="stat-subtext">Pendaftaran supplier</div>
                </div>
            </div>

            <!-- Supplier Performance (Simulasi) -->
            <div class="performance-grid">
                <div class="performance-title">
                    <i class="fa fa-chart-line"></i> Performa Supplier (Estimasi)
                </div>
                <div class="performance-cards">
                    <?php foreach($pembelian_supplier as $nama_supplier => $data): ?>
                    <div class="performance-card">
                        <div class="performance-header">
                            <div class="supplier-name"><?= $nama_supplier ?></div>
                            <div class="supplier-rating">
                                <?php 
                                $rating = rand(35, 50) / 10;
                                echo number_format($rating, 1) . ' ★';
                                ?>
                            </div>
                        </div>
                        
                        <div class="contact-info">
                            <div class="contact-item">
                                <i class="fa fa-map-marker-alt"></i>
                                <span>Alamat lengkap supplier...</span>
                            </div>
                            <div class="contact-item">
                                <i class="fa fa-phone"></i>
                                <span>08xxxxxxxxxx</span>
                            </div>
                            <div class="contact-item">
                                <i class="fa fa-envelope"></i>
                                <span>supplier@email.com</span>
                            </div>
                        </div>
                        
                        <div class="performance-stats">
                            <div class="stat-item">
                                <div class="stat-label">Transaksi</div>
                                <div class="stat-number"><?= $data['transaksi'] ?></div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Total Pembelian</div>
                                <div class="stat-number">Rp <?= number_format($data['total'] / 1000000, 1) ?>Jt</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Rating</div>
                                <div class="stat-number"><?= number_format($rating, 1) ?>/5</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-label">Kepatuhan</div>
                                <div class="stat-number"><?= rand(85, 98) ?>%</div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Table Section -->
            <div class="table-section">
                <div class="table-header">
                    <div class="table-title">
                        <i class="fa fa-table mr-2"></i> Detail Data Supplier
                    </div>
                    <div class="table-badge">
                        <i class="fa fa-truck mr-1"></i> <?= number_format($supplier->num_rows) ?> Supplier
                    </div>
                </div>

                <?php if ($supplier->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="20%">Nama Supplier</th>
                                    <th width="20%">Kontak</th>
                                    <th width="30%">Alamat</th>
                                    <th width="15%" class="text-center">Tanggal Daftar</th>
                                    <th width="10%" class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php while($row = $supplier->fetch_assoc()): 
                                    $status = (!empty($row['telepon']) && !empty($row['email'])) ? 'aktif' : 'nonaktif';
                                ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($row['nama_supplier']) ?></strong>
                                        <br>
                                        <small class="text-muted">ID: SPL-<?= str_pad($row['id_supplier'], 3, '0', STR_PAD_LEFT) ?></small>
                                    </td>
                                    <td>
                                        <div class="contact-info">
                                            <?php if(!empty($row['telepon'])): ?>
                                                <div class="contact-item">
                                                    <i class="fa fa-phone"></i>
                                                    <span><?= htmlspecialchars($row['telepon']) ?></span>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <?php if(!empty($row['email'])): ?>
                                                <div class="contact-item">
                                                    <i class="fa fa-envelope"></i>
                                                    <span><?= htmlspecialchars($row['email']) ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if(!empty($row['alamat'])): ?>
                                            <i class="fa fa-map-marker-alt mr-1 text-danger"></i>
                                            <?= htmlspecialchars(mb_strimwidth($row['alamat'], 0, 60, '...')) ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-info">
                                            <i class="fa fa-calendar mr-1"></i>
                                            <?= date('d/m/Y', strtotime($row['created_at'])) ?>
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            <?= date('H:i', strtotime($row['created_at'])) ?>
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <?php if($status == 'aktif'): ?>
                                            <span class="badge-status supplier-aktif">
                                                <i class="fa fa-check-circle mr-1"></i>
                                                Aktif
                                            </span>
                                        <?php else: ?>
                                            <span class="badge-status supplier-nonaktif">
                                                <i class="fa fa-times-circle mr-1"></i>
                                                Nonaktif
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fa fa-truck"></i>
                        </div>
                        <div class="empty-text">
                            <h5>Tidak ada data supplier</h5>
                            <p>Belum ada supplier yang terdaftar</p>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Table Footer -->
                <div class="table-footer">
                    <div class="action-buttons">
                        <button class="btn btn-outline btn-sm" onclick="exportToExcel()">
                            <i class="fa fa-file-excel mr-1"></i> Export Excel
                        </button>
                        <button class="btn btn-outline btn-sm" onclick="window.print()">
                            <i class="fa fa-print mr-1"></i> Cetak Laporan
                        </button>
                    </div>
                    <div class="timestamp">
                        <i class="fa fa-clock mr-1"></i>
                        Dicetak pada: <?= date('d F Y H:i:s') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Export to Excel
function exportToExcel() {
    const table = document.querySelector('.data-table');
    const html = table.outerHTML;
    
    const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `Laporan_Supplier_<?= date('Y-m-d') ?>.xls`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    alert('Laporan berhasil diekspor ke Excel!');
}

// Print function
function printReport() {
    window.print();
}

// Rating system simulation
function simulateRating(supplierId) {
    // This would be connected to actual rating data in a real application
    const ratings = [3.5, 4.0, 4.5, 5.0];
    return ratings[Math.floor(Math.random() * ratings.length)];
}
</script>

<?php include 'footer.php';
include 'sidebar.php';
?>