<?php
session_start();
require 'config/koneksi.php';

$page_title = "Laporan Keuangan";
include 'header.php';

// Filter parameter dengan validasi
$filter_bulan = isset($_GET['bulan']) ? intval($_GET['bulan']) : 0;
$filter_tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');

// Validasi input
if ($filter_bulan < 0 || $filter_bulan > 12) $filter_bulan = 0;
if ($filter_tahun < 2000 || $filter_tahun > 2100) $filter_tahun = date('Y');

// Query data penjualan dengan filter (hanya status selesai)
$where_clause = "WHERE YEAR(created_at) = $filter_tahun AND status = 'selesai'";
if ($filter_bulan > 0) {
    $where_clause .= " AND MONTH(created_at) = $filter_bulan";
}

// 1. TOTAL PENDAPATAN (DARI DATA ASLI)
$pendapatan_query = "SELECT 
                     SUM(total_harga) as total_pendapatan,
                     COUNT(*) as jumlah_transaksi,
                     AVG(total_harga) as rata_transaksi
                     FROM pesanan 
                     $where_clause";
$pendapatan_result = $koneksi->query($pendapatan_query);
$pendapatan = $pendapatan_result ? $pendapatan_result->fetch_assoc() : [];

// 2. DATA PENGELUARAN (DARI DATA ASLI - jika ada tabel pembelian)
// Asumsi: pengeluaran adalah total harga dari detail pesanan yang terkait dengan barang
$pengeluaran_query = "SELECT 
    SUM(d.qty * (SELECT harga FROM barang WHERE id_barang = d.id_barang)) as total_pengeluaran
    FROM detail_pesanan d
    INNER JOIN pesanan p ON d.id_pesanan = p.id_pesanan
    WHERE YEAR(p.created_at) = $filter_tahun AND p.status = 'selesai'";
if ($filter_bulan > 0) {
    $pengeluaran_query .= " AND MONTH(p.created_at) = $filter_bulan";
}

$pengeluaran_result = $koneksi->query($pengeluaran_query);
$pengeluaran_data = $pengeluaran_result ? $pengeluaran_result->fetch_assoc() : ['total_pengeluaran' => 0];

// Jika tidak ada data pengeluaran, gunakan estimasi 40% dari pendapatan
$total_pengeluaran = isset($pengeluaran_data['total_pengeluaran']) && $pengeluaran_data['total_pengeluaran'] > 0 
    ? $pengeluaran_data['total_pengeluaran'] 
    : (isset($pendapatan['total_pendapatan']) ? $pendapatan['total_pendapatan'] * 0.4 : 0);

// 3. PER METODE PEMBAYARAN (DARI DATA ASLI)
$metode_query = "SELECT metode_pembayaran, 
                 COUNT(*) as jumlah, 
                 SUM(total_harga) as total,
                 AVG(total_harga) as rata
                 FROM pesanan 
                 $where_clause
                 GROUP BY metode_pembayaran
                 ORDER BY total DESC";
$metode_data = $koneksi->query($metode_query);

// 4. CHART PENDAPATAN BULANAN (DARI DATA ASLI)
$chart_query = "SELECT 
    MONTH(created_at) as bulan,
    SUM(total_harga) as total_pendapatan,
    COUNT(*) as jumlah_transaksi
    FROM pesanan 
    WHERE YEAR(created_at) = $filter_tahun
    AND status = 'selesai'
    GROUP BY MONTH(created_at)
    ORDER BY bulan";
$chart_data = $koneksi->query($chart_query);

// 5. DATA PENGELUARAN PER KATEGORI (dari database barang dan detail pesanan)
$kategori_pengeluaran_query = "SELECT 
    b.kategori,
    SUM(d.qty * b.harga) as total_pengeluaran
    FROM detail_pesanan d
    INNER JOIN barang b ON d.id_barang = b.id_barang
    INNER JOIN pesanan p ON d.id_pesanan = p.id_pesanan
    WHERE YEAR(p.created_at) = $filter_tahun AND p.status = 'selesai'";
if ($filter_bulan > 0) {
    $kategori_pengeluaran_query .= " AND MONTH(p.created_at) = $filter_bulan";
}
$kategori_pengeluaran_query .= " GROUP BY b.kategori ORDER BY total_pengeluaran DESC";

$kategori_result = $koneksi->query($kategori_pengeluaran_query);
$pengeluaran_per_kategori = [];
$total_pengeluaran_verified = 0;

if ($kategori_result && $kategori_result->num_rows > 0) {
    while($row = $kategori_result->fetch_assoc()) {
        $pengeluaran_per_kategori[$row['kategori']] = $row['total_pengeluaran'];
        $total_pengeluaran_verified += $row['total_pengeluaran'];
    }
}

// Gunakan data verified jika ada, jika tidak gunakan estimasi
if ($total_pengeluaran_verified > 0) {
    $total_pengeluaran = $total_pengeluaran_verified;
} else {
    // Data dummy untuk pengeluaran jika tidak ada data
    $pengeluaran_per_kategori = [
        'Pembelian Barang' => $total_pengeluaran * 0.6,
        'Operasional Toko' => $total_pengeluaran * 0.2,
        'Gaji Karyawan' => $total_pengeluaran * 0.15,
        'Lain-lain' => $total_pengeluaran * 0.05
    ];
}

// Siapkan data untuk chart
$chart_labels = [];
$chart_pendapatan = [];
$chart_transaksi = [];
for ($i = 1; $i <= 12; $i++) {
    $chart_labels[] = date('F', mktime(0, 0, 0, $i, 1));
    $chart_pendapatan[] = 0;
    $chart_transaksi[] = 0;
}

if ($chart_data) {
    while ($row = $chart_data->fetch_assoc()) {
        $chart_pendapatan[$row['bulan'] - 1] = $row['total_pendapatan'];
        $chart_transaksi[$row['bulan'] - 1] = $row['jumlah_transaksi'];
    }
}

// Hitung laba bersih dan rasio
$total_pendapatan = isset($pendapatan['total_pendapatan']) ? $pendapatan['total_pendapatan'] : 0;
$laba_bersih = $total_pendapatan - $total_pengeluaran;

// Hitung rasio keuangan berdasarkan data asli
$margin = $total_pendapatan > 0 ? ($laba_bersih / $total_pendapatan) * 100 : 0;
$rasio_pengeluaran = $total_pendapatan > 0 ? ($total_pengeluaran / $total_pendapatan) * 100 : 0;

// Asumsi modal awal berdasarkan data barang (total nilai stok)
$modal_query = "SELECT SUM(harga * stok) as total_modal FROM barang";
$modal_result = $koneksi->query($modal_query);
$modal_data = $modal_result ? $modal_result->fetch_assoc() : ['total_modal' => 10000000];
$modal = $modal_data['total_modal'] ?: 10000000;

$roi = $modal > 0 ? ($laba_bersih / $modal) * 100 : 0;
$bep = isset($pendapatan['rata_transaksi']) && $pendapatan['rata_transaksi'] > 0 ? 
    ceil($total_pengeluaran / $pendapatan['rata_transaksi']) : 0;

// Format angka
$total_pendapatan_fmt = isset($pendapatan['total_pendapatan']) ? number_format($pendapatan['total_pendapatan'], 0, ',', '.') : '0';
$jumlah_transaksi_fmt = isset($pendapatan['jumlah_transaksi']) ? number_format($pendapatan['jumlah_transaksi']) : '0';
$rata_transaksi_fmt = isset($pendapatan['rata_transaksi']) ? number_format($pendapatan['rata_transaksi'], 0, ',', '.') : '0';
$total_pengeluaran_fmt = number_format($total_pengeluaran, 0, ',', '.');
$laba_bersih_fmt = number_format($laba_bersih, 0, ',', '.');
$modal_fmt = number_format($modal, 0, ',', '.');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
    /* ========== VARIABLES & RESET - SAMA DENGAN LAPORAN LAIN ========== */
    :root {
        --primary: #3498db;
        --primary-dark: #2980b9;
        --secondary: #2ecc71;
        --secondary-dark: #27ae60;
        --warning: #f39c12;
        --warning-dark: #d68910;
        --danger: #e74c3c;
        --danger-dark: #c0392b;
        --info: #17a2b8;
        --info-dark: #138496;
        --dark: #2c3e50;
        --light: #ecf0f1;
        --gray: #95a5a6;
        --gray-light: #bdc3c7;
        --white: #ffffff;
        --shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        --shadow-lg: 0 4px 15px rgba(0, 0, 0, 0.08);
        --radius: 8px;
        --radius-sm: 6px;
    }
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        background: #f8fafc;
        color: var(--dark);
        min-height: 100vh;
        padding: 15px;
        font-size: 14px;
    }
    
    /* ========== MAIN LAYOUT - SAMA ========== */
    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
    }
    
    /* ========== HEADER - SAMA ========== */
    .dashboard-header {
        background: linear-gradient(135deg, var(--warning) 0%, var(--warning-dark) 100%);
        border-radius: var(--radius);
        padding: 18px 20px;
        margin-bottom: 15px;
        color: var(--white);
        box-shadow: var(--shadow);
        position: relative;
        overflow: hidden;
    }
    
    .header-content {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .header-title h1 {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .header-title p {
        font-size: 13px;
        opacity: 0.9;
        max-width: 500px;
    }
    
    .header-actions {
        display: flex;
        gap: 8px;
    }
    
    /* ========== FILTER CARD - SAMA ========== */
    .filter-card {
        background: var(--white);
        border-radius: var(--radius);
        padding: 18px;
        margin-bottom: 15px;
        box-shadow: var(--shadow);
        border: 1px solid #e5e7eb;
    }
    
    .filter-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 15px;
        font-size: 15px;
        font-weight: 600;
        color: var(--dark);
    }
    
    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        margin-bottom: 15px;
    }
    
    .filter-group {
        display: flex;
        flex-direction: column;
    }
    
    .filter-label {
        margin-bottom: 6px;
        font-weight: 500;
        color: var(--dark);
        font-size: 12px;
    }
    
    .filter-select {
        padding: 8px 10px;
        border: 1px solid #d1d5db;
        border-radius: var(--radius-sm);
        font-size: 13px;
        transition: all 0.2s ease;
        background: var(--white);
        color: var(--dark);
        height: 36px;
    }
    
    .filter-select:focus {
        outline: none;
        border-color: var(--warning);
        box-shadow: 0 0 0 2px rgba(243, 156, 18, 0.1);
    }
    
    .filter-actions {
        display: flex;
        gap: 10px;
        margin-top: 8px;
    }
    
    /* ========== SUMMARY GRID - SAMA DENGAN LAPORAN LAIN ========== */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .summary-card {
        background: var(--white);
        border-radius: var(--radius);
        padding: 18px;
        box-shadow: var(--shadow);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        position: relative;
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }
    
    .summary-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }
    
    .summary-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
    }
    
    .summary-card.pendapatan::before { background: var(--secondary); }
    .summary-card.pengeluaran::before { background: var(--danger); }
    .summary-card.laba::before { background: var(--primary); }
    .summary-card.transaksi::before { background: var(--warning); }
    .summary-card.modal::before { background: #8b5cf6; }
    
    .summary-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }
    
    .summary-title {
        font-size: 11px;
        color: var(--gray);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }
    
    .summary-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: var(--white);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }
    
    .summary-icon.pendapatan { background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%); }
    .summary-icon.pengeluaran { background: linear-gradient(135deg, var(--danger) 0%, var(--danger-dark) 100%); }
    .summary-icon.laba { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); }
    .summary-icon.transaksi { background: linear-gradient(135deg, var(--warning) 0%, var(--warning-dark) 100%); }
    .summary-icon.modal { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); }
    
    .summary-value {
        font-size: 22px;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 8px;
    }
    
    .summary-trend {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .trend-up { color: var(--secondary); }
    .trend-down { color: var(--danger); }
    .trend-neutral { color: var(--gray); }
    
    .summary-subtext {
        font-size: 11px;
        color: var(--gray);
        margin-top: 6px;
    }
    
    /* ========== ANALISIS GRID - SAMA DENGAN STATS ========== */
    .analisis-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .analisis-card {
        background: var(--white);
        border-radius: var(--radius);
        padding: 18px;
        box-shadow: var(--shadow);
        border: 1px solid #e5e7eb;
    }
    
    .analisis-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }
    
    .analisis-title {
        font-size: 11px;
        color: var(--gray);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }
    
    .analisis-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: var(--white);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }
    
    .analisis-icon.margin { background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%); }
    .analisis-icon.rasio { background: linear-gradient(135deg, var(--danger) 0%, var(--danger-dark) 100%); }
    .analisis-icon.roi { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); }
    .analisis-icon.bep { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); }
    
    .analisis-value {
        font-size: 22px;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 8px;
    }
    
    .analisis-subtext {
        font-size: 11px;
        color: var(--gray);
        margin-top: 6px;
    }
    
    /* ========== CHART SECTION - SAMA ========== */
    .chart-card {
        background: var(--white);
        border-radius: var(--radius);
        padding: 18px;
        box-shadow: var(--shadow);
        border: 1px solid #e5e7eb;
        margin-bottom: 20px;
    }
    
    .chart-header {
        margin-bottom: 15px;
    }
    
    .chart-title {
        font-size: 15px;
        font-weight: 600;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .chart-container {
        height: 250px;
        position: relative;
    }
    
    /* ========== TABLE SECTION - SAMA ========== */
    .table-card {
        background: var(--white);
        border-radius: var(--radius);
        padding: 0;
        margin-bottom: 20px;
        box-shadow: var(--shadow);
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }
    
    .table-header {
        background: #f8fafd;
        padding: 15px 18px;
        border-bottom: 1px solid #e5e7ed;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    
    .table-title {
        font-size: 15px;
        font-weight: 600;
        color: var(--dark);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .table-badge {
        background: var(--warning);
        color: var(--white);
        padding: 6px 12px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    .table-container {
        overflow-x: auto;
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1000px;
        font-size: 13px;
    }
    
    .data-table thead th {
        background: #f8fafd;
        padding: 12px 10px;
        text-align: left;
        font-weight: 600;
        color: var(--dark);
        border-bottom: 2px solid #e5e7ed;
        font-size: 13px;
        white-space: nowrap;
    }
    
    .data-table tbody tr {
        border-bottom: 1px solid #f0f0f0;
    }
    
    .data-table tbody tr:hover {
        background: #f8fafd;
    }
    
    .data-table tbody td {
        padding: 12px 10px;
        color: var(--dark);
        font-size: 13px;
        vertical-align: middle;
    }
    
    /* ========== PROGRESS BAR - RAPIH ========== */
    .progress-container {
        width: 100%;
        height: 6px;
        background: #e2e8f0;
        border-radius: 3px;
        overflow: hidden;
        margin: 8px 0 4px 0;
    }
    
    .progress-bar {
        height: 100%;
        border-radius: 3px;
        min-width: 3px;
    }
    
    .progress-green { background: linear-gradient(90deg, var(--secondary), var(--secondary-dark)); }
    .progress-red { background: linear-gradient(90deg, var(--danger), var(--danger-dark)); }
    .progress-blue { background: linear-gradient(90deg, var(--primary), var(--primary-dark)); }
    .progress-orange { background: linear-gradient(90deg, var(--warning), var(--warning-dark)); }
    
    /* ========== BADGES - SAMA ========== */
    .badge-info {
        display: inline-block;
        padding: 4px 8px;
        background: #17a2b8;
        color: white;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 500;
        min-width: 25px;
        text-align: center;
    }
    
    .metode-badge {
        background: #e3f2fd;
        color: var(--primary-dark);
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 500;
    }
    
    /* ========== BUTTONS - SAMA ========== */
    .btn {
        padding: 8px 15px;
        border-radius: var(--radius-sm);
        font-weight: 500;
        font-size: 13px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        height: 36px;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--warning) 0%, var(--warning-dark) 100%);
        color: var(--white);
    }
    
    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(243, 156, 18, 0.2);
    }
    
    .btn-secondary {
        background: var(--white);
        color: var(--dark);
        border: 1px solid #d1d5db;
    }
    
    .btn-secondary:hover {
        background: #f9fafb;
        border-color: var(--gray-light);
    }
    
    .btn-success {
        background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-dark) 100%);
        color: var(--white);
    }
    
    .btn-light {
        background: rgba(255, 255, 255, 0.9);
        color: var(--dark);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .btn-light:hover {
        background: rgba(255, 255, 255, 0.8);
    }
    
    .btn-sm {
        padding: 6px 12px;
        font-size: 12px;
        height: 32px;
    }
    
    /* ========== TEXT UTILITIES - SAMA ========== */
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .text-left { text-align: left; }
    .text-dark { color: var(--dark); }
    .text-muted { color: var(--gray); }
    .text-success { color: var(--secondary); }
    .text-danger { color: var(--danger); }
    .text-warning { color: var(--warning); }
    .text-purple { color: #8b5cf6; }
    
    .mt-3 { margin-top: 12px; }
    .mb-0 { margin-bottom: 0; }
    
    /* ========== EMPTY STATE - SAMA ========== */
    .empty-state {
        text-align: center;
        padding: 40px 15px;
    }
    
    .empty-icon {
        font-size: 48px;
        color: var(--gray-light);
        margin-bottom: 15px;
        opacity: 0.5;
    }
    
    .empty-text h4 {
        color: var(--gray);
        margin-bottom: 8px;
        font-size: 16px;
    }
    
    .empty-text p {
        color: var(--gray);
        font-size: 13px;
        max-width: 350px;
        margin: 0 auto 18px;
    }
    
    /* ========== FOOTER - SAMA ========== */
    .table-footer {
        background: #f8fafd;
        padding: 15px 18px;
        border-top: 1px solid #e5e7ed;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
    }
    
    .timestamp {
        color: var(--gray);
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    /* ========== LOADING - SAMA ========== */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }
    
    .loading-spinner {
        background: var(--white);
        padding: 20px;
        border-radius: var(--radius);
        text-align: center;
        min-width: 150px;
    }
    
    .spinner {
        width: 40px;
        height: 40px;
        border: 3px solid var(--light);
        border-top-color: var(--warning);
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 10px;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* ========== RESPONSIVE - SAMA ========== */
    @media (max-width: 768px) {
        body {
            padding: 10px;
            font-size: 13px;
        }
        
        .dashboard-header {
            padding: 15px;
        }
        
        .header-content {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .header-title h1 {
            font-size: 18px;
        }
        
        .header-actions {
            width: 100%;
            flex-wrap: wrap;
        }
        
        .summary-grid,
        .analisis-grid {
            grid-template-columns: 1fr;
        }
        
        .chart-container {
            height: 220px;
        }
        
        .filter-grid {
            grid-template-columns: 1fr;
        }
        
        .table-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .table-footer {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .action-buttons {
            width: 100%;
            flex-wrap: wrap;
        }
        
        .btn {
            flex: 1;
            min-width: 100px;
            justify-content: center;
        }
    }
    
    /* ========== PRINT STYLES - SAMA ========== */
    @media print {
        .header-actions,
        .filter-card,
        .btn,
        .table-footer .action-buttons,
        .chart-card {
            display: none !important;
        }
        
        .summary-card,
        .analisis-card,
        .table-card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            margin-bottom: 10px !important;
        }
        
        .data-table thead th {
            background: #f0f0f0 !important;
            border-bottom: 2px solid #000 !important;
        }
    }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <div class="header-content">
                <div class="header-title">
                    <h1><i class="fas fa-chart-pie"></i> Laporan Keuangan</h1>
                    <p>Analisis pendapatan, pengeluaran, dan laba bersih berdasarkan data transaksi</p>
                </div>
                <div class="header-actions">
                    <a href="dashboard.php" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left"></i> Dashboard
                    </a>
                    <button class="btn btn-light btn-sm" onclick="exportToPDF()">
                        <i class="fas fa-file-pdf"></i> PDF
                    </button>
                    <button class="btn btn-light btn-sm" onclick="window.print()">
                        <i class="fas fa-print"></i> Cetak
                    </button>
                </div>
            </div>
        </div>

        <!-- Filter -->
        <div class="filter-card">
            <div class="filter-title">
                <i class="fas fa-filter"></i> Filter Laporan
            </div>
            <form method="GET" action="">
                <div class="filter-grid">
                    <div class="filter-group">
                        <label class="filter-label">Bulan</label>
                        <select class="filter-select" id="bulan" name="bulan">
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
                        <select class="filter-select" id="tahun" name="tahun">
                            <?php for ($i = date('Y'); $i >= 2020; $i--): ?>
                                <option value="<?= $i ?>" <?= $filter_tahun == $i ? 'selected' : '' ?>>
                                    <?= $i ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Terapkan Filter
                    </button>
                    <a href="laporan_keuangan.php" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Summary Grid -->
        <div class="summary-grid">
            <!-- Pendapatan -->
            <div class="summary-card pendapatan">
                <div class="summary-header">
                    <div class="summary-title">Total Pendapatan</div>
                    <div class="summary-icon pendapatan">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
                <div class="summary-value">Rp <?= $total_pendapatan_fmt ?></div>
                <div class="summary-subtext"><?= $jumlah_transaksi_fmt ?> transaksi (status: selesai)</div>
            </div>

            <!-- Pengeluaran -->
            <div class="summary-card pengeluaran">
                <div class="summary-header">
                    <div class="summary-title">Total Pengeluaran</div>
                    <div class="summary-icon pengeluaran">
                        <i class="fas fa-cash-register"></i>
                    </div>
                </div>
                <div class="summary-value">Rp <?= $total_pengeluaran_fmt ?></div>
                <div class="summary-subtext"><?= count($pengeluaran_per_kategori) ?> kategori pengeluaran</div>
            </div>

            <!-- Laba Bersih -->
            <div class="summary-card laba">
                <div class="summary-header">
                    <div class="summary-title">Laba Bersih</div>
                    <div class="summary-icon laba">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="summary-value">Rp <?= $laba_bersih_fmt ?></div>
                <div class="summary-trend <?= $laba_bersih >= 0 ? 'trend-up' : 'trend-down' ?>">
                    <i class="fas fa-arrow-<?= $laba_bersih >= 0 ? 'up' : 'down' ?>"></i>
                    <span>Margin: <?= number_format($margin, 1) ?>%</span>
                </div>
            </div>

            <!-- Nilai Modal -->
            <div class="summary-card modal">
                <div class="summary-header">
                    <div class="summary-title">Nilai Modal</div>
                    <div class="summary-icon modal">
                        <i class="fas fa-boxes"></i>
                    </div>
                </div>
                <div class="summary-value">Rp <?= $modal_fmt ?></div>
                <div class="summary-subtext">Total nilai stok barang</div>
            </div>
        </div>

        <!-- Analisis Grid -->
        <div class="analisis-grid">
            <div class="analisis-card">
                <div class="analisis-header">
                    <div class="analisis-title">Profit Margin</div>
                    <div class="analisis-icon margin">
                        <i class="fas fa-percent"></i>
                    </div>
                </div>
                <div class="analisis-value <?= $margin >= 0 ? 'text-success' : 'text-danger' ?>">
                    <?= number_format($margin, 1) ?>%
                </div>
                <div class="analisis-subtext">Persentase laba dari pendapatan</div>
            </div>

            <div class="analisis-card">
                <div class="analisis-header">
                    <div class="analisis-title">Rasio Pengeluaran</div>
                    <div class="analisis-icon rasio">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
                <div class="analisis-value <?= $rasio_pengeluaran <= 70 ? 'text-success' : 'text-danger' ?>">
                    <?= number_format($rasio_pengeluaran, 1) ?>%
                </div>
                <div class="analisis-subtext">Pengeluaran vs Pendapatan (ideal < 70%)</div>
            </div>

            <div class="analisis-card">
                <div class="analisis-header">
                    <div class="analisis-title">ROI (Bulanan)</div>
                    <div class="analisis-icon roi">
                        <i class="fas fa-arrow-trend-up"></i>
                    </div>
                </div>
                <div class="analisis-value <?= $roi >= 0 ? 'text-success' : 'text-danger' ?>">
                    <?= number_format($roi, 2) ?>%
                </div>
                <div class="analisis-subtext">Return on Investment (Modal: Rp <?= number_format($modal, 0, ',', '.') ?>)</div>
            </div>

            <div class="analisis-card">
                <div class="analisis-header">
                    <div class="analisis-title">Break Even Point</div>
                    <div class="analisis-icon bep">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                </div>
                <div class="analisis-value <?= $bep <= 100 ? 'text-success' : 'text-warning' ?>">
                    <?= number_format($bep) ?>
                </div>
                <div class="analisis-subtext">Transaksi untuk balik modal (rata: Rp <?= $rata_transaksi_fmt ?>/transaksi)</div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="chart-card">
            <div class="chart-header">
                <div class="chart-title">
                    <i class="fas fa-chart-area"></i> Grafik Pendapatan Tahun <?= $filter_tahun ?>
                </div>
            </div>
            <div class="chart-container">
                <canvas id="keuanganChart"></canvas>
            </div>
        </div>

        <!-- Detail Pendapatan per Metode -->
        <div class="table-card">
            <div class="table-header">
                <div class="table-title">
                    <i class="fas fa-credit-card"></i> Pendapatan per Metode Pembayaran
                </div>
                <div class="table-badge">
                    <i class="fas fa-wallet"></i> <?= $metode_data ? number_format($metode_data->num_rows) : '0' ?> Metode
                </div>
            </div>

            <?php if ($metode_data && $metode_data->num_rows > 0): ?>
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="25%">Metode Pembayaran</th>
                                <th width="20%" class="text-center">Transaksi</th>
                                <th width="25%" class="text-right">Total Pendapatan</th>
                                <th width="25%" class="text-right">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $metode_data->data_seek(0);
                            while($row = $metode_data->fetch_assoc()): 
                                $percentage = $total_pendapatan > 0 ? 
                                    ($row['total'] / $total_pendapatan) * 100 : 0;
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td>
                                    <span class="metode-badge">
                                        <?= htmlspecialchars(ucfirst($row['metode_pembayaran'])) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge-info"><?= number_format($row['jumlah']) ?></span>
                                </td>
                                <td class="text-right">
                                    <strong class="text-dark">Rp <?= number_format($row['total'], 0, ',', '.') ?></strong>
                                    <div class="progress-container">
                                        <div class="progress-bar progress-green" style="width: <?= $percentage ?>%"></div>
                                    </div>
                                    <small class="text-muted"><?= number_format($percentage, 1) ?>%</small>
                                </td>
                                <td class="text-right">
                                    <strong class="text-dark">Rp <?= number_format($row['rata'], 0, ',', '.') ?></strong>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div class="empty-text">
                        <h4>Tidak ada data metode pembayaran</h4>
                        <p>Tidak ditemukan transaksi dengan status "selesai" pada filter yang dipilih</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Detail Pengeluaran -->
        <div class="table-card">
            <div class="table-header">
                <div class="table-title">
                    <i class="fas fa-calculator"></i> Rincian Pengeluaran per Kategori Barang
                </div>
                <div class="table-badge">
                    <i class="fas fa-list"></i> <?= count($pengeluaran_per_kategori) ?> Kategori
                </div>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="40%">Kategori Pengeluaran</th>
                            <th width="30%" class="text-right">Jumlah</th>
                            <th width="25%" class="text-center">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        foreach($pengeluaran_per_kategori as $kategori => $jumlah):
                            $percentage = $total_pengeluaran > 0 ? ($jumlah / $total_pengeluaran) * 100 : 0;
                        ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td>
                                <strong class="text-dark"><?= htmlspecialchars($kategori) ?></strong>
                            </td>
                            <td class="text-right">
                                <strong class="text-danger">Rp <?= number_format($jumlah, 0, ',', '.') ?></strong>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="flex: 1;">
                                        <div class="progress-container">
                                            <div class="progress-bar progress-red" style="width: <?= $percentage ?>%"></div>
                                        </div>
                                    </div>
                                    <div style="min-width: 50px; text-align: right;">
                                        <strong><?= number_format($percentage, 1) ?>%</strong>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <tr style="background: #f8fafc; font-weight: 600;">
                            <td colspan="2" class="text-right text-dark">TOTAL PENGELUARAN</td>
                            <td class="text-right text-danger">Rp <?= number_format($total_pengeluaran, 0, ',', '.') ?></td>
                            <td class="text-center text-dark">100%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Info Data -->
        <div class="table-card">
            <div class="table-header">
                <div class="table-title">
                    <i class="fas fa-info-circle"></i> Informasi Data Laporan
                </div>
                <div class="table-badge">
                    <i class="fas fa-database"></i> Data Asli
                </div>
            </div>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="30%">Keterangan</th>
                            <th width="70%">Sumber Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Pendapatan</strong></td>
                            <td>Dari tabel <code>pesanan</code> dengan status "selesai"</td>
                        </tr>
                        <tr>
                            <td><strong>Pengeluaran</strong></td>
                            <td>Dihitung dari <code>detail_pesanan</code> x harga barang di <code>barang</code></td>
                        </tr>
                        <tr>
                            <td><strong>Nilai Modal</strong></td>
                            <td>Total nilai stok barang: Σ(harga x stok) dari tabel <code>barang</code></td>
                        </tr>
                        <tr>
                            <td><strong>Periode Data</strong></td>
                            <td>Transaksi dari: <?= date('d F Y', strtotime('2025-12-06')) ?> hingga <?= date('d F Y') ?></td>
                        </tr>
                        <tr>
                            <td><strong>Filter Aktif</strong></td>
                            <td>
                                <?php if ($filter_bulan == 0): ?>
                                    Tahun <?= $filter_tahun ?> (Semua Bulan)
                                <?php else: ?>
                                    <?= date('F', mktime(0, 0, 0, $filter_bulan, 1)) ?> <?= $filter_tahun ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Table Footer -->
        <div class="table-footer">
            <div class="action-buttons">
                <button class="btn btn-success" onclick="exportToExcel()">
                    <i class="fas fa-file-excel"></i> Export Excel
                </button>
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-print"></i> Cetak Laporan
                </button>
            </div>
            <div class="timestamp">
                <i class="fas fa-clock"></i>
                Dicetak pada: <?= date('d F Y H:i:s') ?>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner">
            <div class="spinner"></div>
            <p class="mt-3 mb-0 font-weight-bold">Memproses...</p>
        </div>
    </div>

    <script>
    // Chart Keuangan
    const ctx = document.getElementById('keuanganChart').getContext('2d');
    const keuanganChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chart_labels) ?>,
            datasets: [
                {
                    label: 'Pendapatan (Rp)',
                    data: <?= json_encode($chart_pendapatan) ?>,
                    backgroundColor: 'rgba(243, 156, 18, 0.3)',
                    borderColor: '#f39c12',
                    borderWidth: 1,
                    borderRadius: 2,
                    yAxisID: 'y'
                },
                {
                    label: 'Jumlah Transaksi',
                    data: <?= json_encode($chart_transaksi) ?>,
                    backgroundColor: 'rgba(52, 152, 219, 0.2)',
                    borderColor: '#3498db',
                    borderWidth: 1,
                    type: 'line',
                    tension: 0.3,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: {
                            size: 11
                        },
                        padding: 10
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleFont: {
                        size: 12
                    },
                    bodyFont: {
                        size: 11
                    },
                    padding: 8,
                    cornerRadius: 4,
                    callbacks: {
                        label: function(context) {
                            if (context.datasetIndex === 0) {
                                return 'Pendapatan: Rp ' + context.parsed.y.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            } else {
                                return 'Transaksi: ' + context.parsed.y + ' transaksi';
                            }
                        }
                    }
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Pendapatan (Rp)',
                        font: {
                            size: 11,
                            weight: 'bold'
                        }
                    },
                    beginAtZero: true,
                    grid: {
                        drawBorder: false
                    },
                    ticks: {
                        font: {
                            size: 10
                        },
                        callback: function(value) {
                            return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Jumlah Transaksi',
                        font: {
                            size: 11,
                            weight: 'bold'
                        }
                    },
                    beginAtZero: true,
                    grid: {
                        drawOnChartArea: false,
                    },
                    ticks: {
                        font: {
                            size: 10
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 10
                        }
                    }
                }
            }
        }
    });

    // Export Functions - SAMA DENGAN LAPORAN LAIN
    function exportToExcel() {
        showLoading('Mengekspor ke Excel...');
        
        setTimeout(() => {
            const tables = document.querySelectorAll('.data-table');
            let html = '<table>';
            
            tables.forEach((table, index) => {
                if (index > 0) {
                    html += '<tr><td colspan="10"><br><br></td></tr>';
                }
                html += table.outerHTML;
            });
            
            html += '</table>';
            
            const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = `Laporan_Keuangan_<?= date('Y-m-d') ?>.xls`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            hideLoading();
            showNotification('success', 'Laporan berhasil diekspor ke Excel!');
        }, 1000);
    }

    function exportToPDF() {
        showLoading('Menyiapkan PDF...');
        
        setTimeout(() => {
            hideLoading();
            showNotification('info', 'Fitur export PDF akan segera tersedia!');
        }, 1500);
    }

    // Utility Functions - SAMA DENGAN LAPORAN LAIN
    function showLoading(text = 'Memproses...') {
        const overlay = document.getElementById('loadingOverlay');
        if (overlay) {
            overlay.style.display = 'flex';
            if (text) {
                overlay.querySelector('p').textContent = text;
            }
        }
    }

    function hideLoading() {
        const overlay = document.getElementById('loadingOverlay');
        if (overlay) overlay.style.display = 'none';
    }

    function showNotification(type, message) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
                <span>${message}</span>
            </div>
        `;
        
        // Add to body
        document.body.appendChild(notification);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.remove();
        }, 3000);
        
        // Add CSS for notification
        if (!document.querySelector('#notification-style')) {
            const style = document.createElement('style');
            style.id = 'notification-style';
            style.textContent = `
                .notification {
                    position: fixed;
                    top: 15px;
                    right: 15px;
                    background: white;
                    padding: 10px 15px;
                    border-radius: 6px;
                    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
                    z-index: 10000;
                    animation: slideIn 0.3s ease;
                    border-left: 3px solid #f39c12;
                    font-size: 13px;
                }
                .notification.success { border-left-color: #2ecc71; }
                .notification.info { border-left-color: #3498db; }
                .notification.warning { border-left-color: #f39c12; }
                .notification.error { border-left-color: #e74c3c; }
                .notification-content {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                }
                .notification-content i {
                    font-size: 16px;
                }
                .notification.success .notification-content i { color: #2ecc71; }
                .notification.info .notification-content i { color: #3498db; }
                .notification.warning .notification-content i { color: #f39c12; }
                .notification.error .notification-content i { color: #e74c3c; }
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
            `;
            document.head.appendChild(style);
        }
    }
    </script>
</body>
</html>
<?php 
// Tutup koneksi
if (isset($koneksi)) {
    $koneksi->close();
}

include 'footer.php';
include 'sidebar.php';
?>