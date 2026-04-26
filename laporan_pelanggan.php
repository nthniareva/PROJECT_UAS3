<?php
session_start();
require 'config/koneksi.php';

$page_title = "Laporan Pelanggan";
include 'header.php';

// Filter parameter
$filter_bulan = isset($_GET['bulan']) ? intval($_GET['bulan']) : 0;
$filter_tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');

// Query data dengan filter
$where_clause = "";
if ($filter_bulan > 0) {
    $where_clause = "WHERE MONTH(created_at) = $filter_bulan AND YEAR(created_at) = $filter_tahun";
} elseif ($filter_tahun > 0) {
    $where_clause = "WHERE YEAR(created_at) = $filter_tahun";
}

// Query data pelanggan
$query = "SELECT * FROM pelanggan $where_clause ORDER BY created_at DESC";
$pelanggan = $koneksi->query($query);

// Query statistik
$total_query = "SELECT COUNT(*) as total FROM pelanggan $where_clause";
$total_result = $koneksi->query($total_query);
$total = $total_result->fetch_assoc()['total'];

// Query untuk chart
$chart_query = "SELECT 
    MONTH(created_at) as bulan,
    COUNT(*) as jumlah 
    FROM pelanggan 
    WHERE YEAR(created_at) = $filter_tahun
    GROUP BY MONTH(created_at)
    ORDER BY bulan";
$chart_data = $koneksi->query($chart_query);

// Siapkan data untuk chart
$chart_labels = [];
$chart_values = [];
for ($i = 1; $i <= 12; $i++) {
    $chart_labels[] = date('F', mktime(0, 0, 0, $i, 1));
    $chart_values[] = 0;
}

while ($row = $chart_data->fetch_assoc()) {
    $chart_values[$row['bulan'] - 1] = $row['jumlah'];
}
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
    background: #3b82f6;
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

/* ========== FILTER SECTION ========== */
.filter-section {
    background: #f8fafc;
    padding: 25px 30px;
    border-bottom: 1px solid #e2e8f0;
}

.filter-title {
    color: #334155;
    font-weight: 600;
    margin-bottom: 20px;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-form {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    gap: 20px;
}

.filter-group {
    display: flex;
    flex-direction: column;
    min-width: 200px;
}

.filter-label {
    color: #64748b;
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 8px;
}

.filter-control {
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 10px 15px;
    font-size: 14px;
    background: white;
    transition: all 0.2s;
}

.filter-control:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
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
    border-color: #3b82f6;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.08);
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
    background: #f1f5f9;
}

.stat-icon i {
    font-size: 18px;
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

/* ========== CHART SECTION ========== */
.chart-section {
    padding: 25px 30px;
    background: white;
    border-bottom: 1px solid #e2e8f0;
}

.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.chart-title {
    color: #334155;
    font-weight: 600;
    font-size: 16px;
    margin: 0;
}

.chart-container {
    height: 300px;
    position: relative;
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
    background: #3b82f6;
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
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

.btn-primary:hover {
    background: #2563eb;
    border-color: #2563eb;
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
    color: #3b82f6;
    border-color: #3b82f6;
}

.btn-outline:hover {
    background: #3b82f6;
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

/* ========== BADGE STYLING ========== */
.badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
}

.badge-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}

.badge-secondary {
    background: #f1f5f9;
    color: #475569;
    border: 1px solid #e2e8f0;
}

.badge-info {
    background: #dbeafe;
    color: #1e40af;
    border: 1px solid #93c5fd;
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
    
    .filter-form {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-group {
        min-width: 100%;
    }
    
    .stats-grid {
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
    .filter-section,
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
                        <h3><i class="fa fa-chart-bar mr-2"></i> Laporan Data Pelanggan</h3>
                        <p>Analisis dan statistik pelanggan terperinci</p>
                    </div>
                    <div class="header-actions">
                        <a href="pelanggan.php" class="btn btn-light btn-sm">
                            <i class="fa fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <button class="btn btn-light btn-sm" onclick="window.print()">
                            <i class="fa fa-print mr-1"></i> Cetak
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-title">
                    <i class="fa fa-filter"></i> Filter Laporan
                </div>
                <form method="GET" action="" class="filter-form">
                    <div class="filter-group">
                        <label class="filter-label">Bulan</label>
                        <select class="filter-control" id="bulan" name="bulan">
                            <option value="0">Semua Bulan</option>
                            <?php for ($i = 1; $i <= 12; $i++): ?>
                                <option value="<?= $i ?>" <?= $filter_bulan == $i ? 'selected' : '' ?>>
                                    <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label class="filter-label">Tahun</label>
                        <select class="filter-control" id="tahun" name="tahun">
                            <?php for ($i = date('Y'); $i >= 2020; $i--): ?>
                                <option value="<?= $i ?>" <?= $filter_tahun == $i ? 'selected' : '' ?>>
                                    <?= $i ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <div style="height: 24px;"></div> <!-- Spacer -->
                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fa fa-search mr-1"></i> Terapkan Filter
                            </button>
                            <a href="laporan_pelanggan.php" class="btn btn-secondary btn-sm">
                                <i class="fa fa-refresh mr-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <!-- Total Pelanggan -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-title">TOTAL PELANGGAN</div>
                        <div class="stat-icon">
                            <i class="fa fa-users text-primary"></i>
                        </div>
                    </div>
                    <div class="stat-value"><?= number_format($total) ?></div>
                    <div class="stat-trend">
                        <?php
                        $bulan_lalu = $koneksi->query("SELECT COUNT(*) as total FROM pelanggan WHERE MONTH(created_at) = MONTH(DATE_SUB(NOW(), INTERVAL 1 MONTH)) AND YEAR(created_at) = YEAR(DATE_SUB(NOW(), INTERVAL 1 MONTH))")->fetch_assoc()['total'];
                        $selisih = $total - $bulan_lalu;
                        if ($selisih > 0) {
                            echo '<span class="trend-up"><i class="fa fa-arrow-up mr-1"></i>+'.$selisih.'</span>';
                        } elseif ($selisih < 0) {
                            echo '<span class="trend-down"><i class="fa fa-arrow-down mr-1"></i>'.$selisih.'</span>';
                        } else {
                            echo '<span class="trend-neutral"><i class="fa fa-minus mr-1"></i>0</span>';
                        }
                        ?>
                        <span class="text-muted">vs bulan lalu</span>
                    </div>
                </div>

                <!-- Rata-rata/Bulan -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-title">RATA-RATA/BULAN</div>
                        <div class="stat-icon">
                            <i class="fa fa-chart-line text-success"></i>
                        </div>
                    </div>
                    <div class="stat-value">
                        <?php
                        $avg_query = "SELECT COUNT(*) / COUNT(DISTINCT DATE_FORMAT(created_at, '%Y-%m')) as avg FROM pelanggan";
                        $avg_result = $koneksi->query($avg_query);
                        $average = $avg_result->fetch_assoc()['avg'];
                        echo number_format($average, 1);
                        ?>
                    </div>
                    <div class="stat-subtext">Pelanggan baru per bulan</div>
                </div>

                <!-- Bulan Tertinggi -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-title">BULAN TERTINGGI</div>
                        <div class="stat-icon">
                            <i class="fa fa-trophy text-warning"></i>
                        </div>
                    </div>
                    <div class="stat-value">
                        <?php
                        $max_query = "SELECT MONTH(created_at) as bulan, COUNT(*) as jumlah 
                                     FROM pelanggan 
                                     WHERE YEAR(created_at) = $filter_tahun
                                     GROUP BY MONTH(created_at) 
                                     ORDER BY jumlah DESC 
                                     LIMIT 1";
                        $max_result = $koneksi->query($max_query);
                        if ($max_row = $max_result->fetch_assoc()) {
                            echo date('F', mktime(0, 0, 0, $max_row['bulan'], 1));
                        } else {
                            echo "-";
                        }
                        ?>
                    </div>
                    <div class="stat-subtext">
                        <?php 
                        if (isset($max_row)) echo $max_row['jumlah'];
                        else echo "0";
                        ?> pelanggan
                    </div>
                </div>

                <!-- Update Terakhir -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-title">UPDATE TERAKHIR</div>
                        <div class="stat-icon">
                            <i class="fa fa-calendar-alt text-info"></i>
                        </div>
                    </div>
                    <div class="stat-value">
                        <?php
                        $last_update = $koneksi->query("SELECT MAX(created_at) as last_update FROM pelanggan")->fetch_assoc()['last_update'];
                        if ($last_update) {
                            echo date('d M Y', strtotime($last_update));
                        } else {
                            echo "-";
                        }
                        ?>
                    </div>
                    <div class="stat-subtext">Pendaftaran terakhir</div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="chart-section">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fa fa-chart-area mr-2"></i> Grafik Pertumbuhan Pelanggan (<?= $filter_tahun ?>)
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="pelangganChart"></canvas>
                </div>
            </div>

            <!-- Table Section -->
            <div class="table-section">
                <div class="table-header">
                    <div class="table-title">
                        <i class="fa fa-table mr-2"></i> Detail Data Pelanggan
                    </div>
                    <div class="table-badge">
                        <i class="fa fa-users mr-1"></i> <?= number_format($pelanggan->num_rows) ?> Data
                    </div>
                </div>

                <?php if ($pelanggan->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="20%">Nama Pelanggan</th>
                                    <th width="15%">Telepon</th>
                                    <th width="20%">Email</th>
                                    <th width="25%">Alamat</th>
                                    <th width="15%" class="text-center">Tanggal Daftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php while($row = $pelanggan->fetch_assoc()): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($row['nama_pelanggan']) ?></strong>
                                        <br>
                                        <small class="text-muted">ID: PLG-<?= str_pad($row['id_pelanggan'], 4, '0', STR_PAD_LEFT) ?></small>
                                    </td>
                                    <td>
                                        <?php if($row['telepon']): ?>
                                            <span class="badge badge-success">
                                                <i class="fa fa-phone mr-1"></i>
                                                <?= htmlspecialchars($row['telepon']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($row['email']): ?>
                                            <i class="fa fa-envelope mr-1 text-primary"></i>
                                            <?= htmlspecialchars($row['email']) ?>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($row['alamat']): ?>
                                            <i class="fa fa-map-marker-alt mr-1 text-danger"></i>
                                            <?= htmlspecialchars(mb_strimwidth($row['alamat'], 0, 50, '...')) ?>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">-</span>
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
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fa fa-users"></i>
                        </div>
                        <div class="empty-text">
                            <h5>Tidak ada data pelanggan</h5>
                            <p>Tidak ditemukan data pelanggan dengan filter yang dipilih</p>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Simple Clean Chart
const ctx = document.getElementById('pelangganChart').getContext('2d');
const pelangganChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($chart_labels) ?>,
        datasets: [{
            label: 'Jumlah Pelanggan',
            data: <?= json_encode($chart_values) ?>,
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            borderColor: '#3b82f6',
            borderWidth: 2,
            pointBackgroundColor: '#3b82f6',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 6,
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                },
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            }
        }
    }
});

// Export to Excel
function exportToExcel() {
    const table = document.querySelector('.data-table');
    const html = table.outerHTML;
    
    const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `Laporan_Pelanggan_<?= date('Y-m-d') ?>.xls`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    alert('Laporan berhasil diekspor ke Excel!');
}

// Print function
function printReport() {
    window.print();
}
</script>

<?php include 'footer.php';
include 'sidebar.php';
?>