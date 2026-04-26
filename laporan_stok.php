<?php
session_start();
include 'header.php';
require 'config/koneksi.php';

$page_title = "Laporan Stok Barang";

// Filter parameter dengan validasi
$filter_kategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$filter_stok = isset($_GET['stok']) ? $_GET['stok'] : 'semua';

// Validasi input
$filter_stok = in_array($filter_stok, ['semua', 'habis', 'menipis', 'aman']) ? $filter_stok : 'semua';

// Query data dengan filter
$where_clause = "WHERE 1=1";
if ($filter_kategori != '') {
    $where_clause .= " AND barang.kategori = '$filter_kategori'";
}
if ($filter_stok == 'habis') {
    $where_clause .= " AND barang.stok = 0";
} elseif ($filter_stok == 'menipis') {
    $where_clause .= " AND barang.stok > 0 AND barang.stok <= 10";
} elseif ($filter_stok == 'aman') {
    $where_clause .= " AND barang.stok > 10";
}

// Query data barang
$query = "SELECT barang.*
          FROM barang
          $where_clause
          ORDER BY barang.kategori, barang.nama_barang";
$barang = $koneksi->query($query);

// Query statistik
$total_query = "SELECT 
                COUNT(*) as total_barang,
                SUM(stok) as total_stok,
                SUM(CASE WHEN stok = 0 THEN 1 ELSE 0 END) as barang_habis,
                SUM(CASE WHEN stok > 0 AND stok <= 10 THEN 1 ELSE 0 END) as barang_menipis,
                SUM(CASE WHEN stok > 10 THEN 1 ELSE 0 END) as barang_aman,
                SUM(harga * stok) as total_nilai_stok
                FROM barang
                WHERE 1=1 " . ($filter_kategori != '' ? "AND kategori = '$filter_kategori'" : "");
$total_result = $koneksi->query($total_query);
$statistik = $total_result ? $total_result->fetch_assoc() : [];

// Query untuk chart per kategori
$chart_query = $koneksi->query("
    SELECT COALESCE(kategori, 'Lainnya') as kategori, COUNT(*) as jumlah
    FROM barang 
    WHERE kategori IS NOT NULL AND kategori != ''
    " . ($filter_kategori != '' ? "AND kategori = '$filter_kategori'" : "") . "
    GROUP BY kategori
    ORDER BY jumlah DESC
");

// Siapkan data untuk chart
$kategori_labels = [];
$kategori_data = [];

if ($chart_query && $chart_query->num_rows > 0) {
    while ($row = $chart_query->fetch_assoc()) {
        $kategori_labels[] = $row['kategori'];
        $kategori_data[] = intval($row['jumlah']);
    }
} else {
    $kategori_labels = ['Belum Ada Data'];
    $kategori_data = [0];
}

// Query untuk chart status stok
$status_query = $koneksi->query("
    SELECT 
        SUM(CASE WHEN stok = 0 THEN 1 ELSE 0 END) as habis,
        SUM(CASE WHEN stok > 0 AND stok <= 10 THEN 1 ELSE 0 END) as menipis,
        SUM(CASE WHEN stok > 10 THEN 1 ELSE 0 END) as aman
    FROM barang
    WHERE 1=1 " . ($filter_kategori != '' ? "AND kategori = '$filter_kategori'" : "")
);
$status_data = $status_query ? $status_query->fetch_assoc() : ['habis' => 0, 'menipis' => 0, 'aman' => 0];

// Data untuk grafik penjualan 7 hari terakhir
$penjualan_query = $koneksi->query("
    SELECT 
        DATE(created_at) as tanggal,
        SUM(total_harga) as total_penjualan
    FROM pesanan
    WHERE DATE(created_at) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        AND status = 'selesai'
    GROUP BY DATE(created_at)
    ORDER BY tanggal DESC
");

$tanggal_labels = [];
$penjualan_data = [];

// Default data jika tidak ada penjualan
for ($i = 6; $i >= 0; $i--) {
    $date = date('d M', strtotime("-$i days"));
    $tanggal_labels[] = $date;
    $penjualan_data[] = 0;
}

// Data penjualan aktual
$total_penjualan_7hari = 0;
if ($penjualan_query && $penjualan_query->num_rows > 0) {
    while ($row = $penjualan_query->fetch_assoc()) {
        $date_index = array_search(date('d M', strtotime($row['tanggal'])), $tanggal_labels);
        if ($date_index !== false) {
            $penjualan_data[$date_index] = floatval($row['total_penjualan']);
            $total_penjualan_7hari += $row['total_penjualan'];
        }
    }
}

// Data untuk distribusi kategori barang
$distribusi_query = $koneksi->query("
    SELECT 
        COALESCE(kategori, 'Lainnya') as kategori, 
        COUNT(*) as jumlah_barang,
        SUM(stok) as total_stok
    FROM barang 
    WHERE kategori IS NOT NULL AND kategori != '' AND kategori != 'Kategori: Bumbu Dapur'
    GROUP BY kategori
    ORDER BY jumlah_barang DESC
");

$dist_kategori_labels = [];
$dist_jumlah_data = [];
$dist_warna_grafik = [];

// Warna untuk pie chart
$colors = ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1', '#17a2b8', '#e83e8c', '#fd7e14'];

$counter = 0;
$total_barang_dist = 0;
if ($distribusi_query && $distribusi_query->num_rows > 0) {
    while ($row = $distribusi_query->fetch_assoc()) {
        $dist_kategori_labels[] = $row['kategori'];
        $dist_jumlah_data[] = intval($row['jumlah_barang']);
        $dist_warna_grafik[] = $colors[$counter % count($colors)];
        $total_barang_dist += $row['jumlah_barang'];
        $counter++;
    }
} else {
    $dist_kategori_labels = ['Belum Ada Data'];
    $dist_jumlah_data = [0];
    $dist_warna_grafik = ['#cccccc'];
}

// Hitung persentase untuk setiap kategori distribusi
$dist_persentase_data = [];
foreach ($dist_jumlah_data as $jumlah) {
    $persentase = ($total_barang_dist > 0) ? ($jumlah / $total_barang_dist) * 100 : 0;
    $dist_persentase_data[] = number_format($persentase, 1);
}

// Ambil daftar kategori
$kategori_list_query = $koneksi->query("SELECT DISTINCT kategori FROM barang WHERE kategori IS NOT NULL AND kategori != '' ORDER BY kategori");

// Format angka
$total_barang = isset($statistik['total_barang']) ? number_format($statistik['total_barang']) : '0';
$total_stok = isset($statistik['total_stok']) ? number_format($statistik['total_stok']) : '0';
$total_nilai_stok = isset($statistik['total_nilai_stok']) ? number_format($statistik['total_nilai_stok'], 0, ',', '.') : '0';
$barang_menipis = isset($statistik['barang_menipis']) ? number_format($statistik['barang_menipis']) : '0';
$barang_habis = isset($statistik['barang_habis']) ? number_format($statistik['barang_habis']) : '0';
$barang_aman = isset($statistik['barang_aman']) ? number_format($statistik['barang_aman']) : '0';

// Query informasi database
$total_barang_db = $koneksi->query("SELECT COUNT(*) as total FROM barang")->fetch_assoc()['total'];
$total_pesanan = $koneksi->query("SELECT COUNT(*) as total FROM pesanan WHERE status='selesai'")->fetch_assoc()['total'];
$total_pelanggan = $koneksi->query("SELECT COUNT(*) as total FROM pelanggan")->fetch_assoc()['total'];
$total_supplier = $koneksi->query("SELECT COUNT(*) as total FROM supplier")->fetch_assoc()['total'];
?>
<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang=""> <!--<![endif]-->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Laporan Stok - Sistem Pemesanan Barang</title>
    <meta name="description" content="Sistem Pemesanan Barang">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="https://i.imgur.com/QRAUqs9.png">
    <link rel="shortcut icon" href="https://i.imgur.com/QRAUqs9.png">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/normalize.css@8.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.2.0/css/flag-icon.min.css">
    <link rel="stylesheet" href="assets/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.css">

    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>

</head>
<body>

    <!-- Breadcrumbs -->
    <div class="breadcrumbs">
        <div class="breadcrumbs-inner">
            <div class="row m-0">
                <div class="col-sm-4">
                    <div class="page-header float-left">
                        <div class="page-title">
                            <h1>Laporan Stok</h1>
                        </div>
                    </div>
                </div>
                <div class="col-sm-8">
                    <div class="page-header float-right">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="dashboard.php">Dashboard</a></li>
                                <li><a href="#">Laporan</a></li>
                                <li class="active">Laporan Stok</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="content">
        <div class="animated fadeIn">
            
            <!-- Statistik Cards -->
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-1">
                                    <i class="fa fa-cubes"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><?= $total_barang ?></div>
                                        <div class="stat-heading">Total Barang</div>
                                        <div class="stat-trend mt-2">
                                            <small class="text-muted">Semua kategori</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-2">
                                    <i class="fa fa-layer-group"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><?= $total_stok ?></div>
                                        <div class="stat-heading">Total Stok</div>
                                        <div class="stat-trend mt-2">
                                            <small class="text-muted">Unit tersedia</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-3">
                                    <i class="fa fa-money"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text">Rp <?= $total_nilai_stok ?></div>
                                        <div class="stat-heading">Nilai Stok</div>
                                        <div class="stat-trend mt-2">
                                            <small class="text-muted">Total nilai barang</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-4">
                                    <i class="fa fa-exclamation-triangle"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><?= $barang_menipis ?></div>
                                        <div class="stat-heading">Stok Menipis</div>
                                        <div class="stat-trend mt-2">
                                            <small class="text-muted">Perlu restok</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Header dengan Filter -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <strong class="card-title"><i class="fa fa-boxes mr-2"></i>Laporan Stok Barang</strong>
                            <div class="action-buttons">
                                <a href="dashboard.php" class="btn btn-secondary btn-sm">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </a>
                                <button class="btn btn-primary btn-sm" onclick="exportToExcel()">
                                    <i class="fa fa-file-excel"></i> Excel
                                </button>
                                <button class="btn btn-primary btn-sm" onclick="exportCharts()">
                                    <i class="fa fa-download"></i> Export Grafik
                                </button>
                                <button class="btn btn-primary btn-sm" onclick="window.print()">
                                    <i class="fa fa-print"></i> Cetak
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            
                            <!-- Filter Section -->
                            <form method="GET" action="" class="form-inline mb-4">
                                <div class="form-group mr-3 mb-2">
                                    <label class="mr-2">Kategori:</label>
                                    <select class="form-control form-control-sm" id="kategori" name="kategori">
                                        <option value="">Semua Kategori</option>
                                        <?php 
                                        if ($kategori_list_query) {
                                            $kategori_list_query->data_seek(0);
                                            while($kat = $kategori_list_query->fetch_assoc()): 
                                        ?>
                                            <option value="<?= htmlspecialchars($kat['kategori']) ?>" <?= $filter_kategori == $kat['kategori'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($kat['kategori']) ?>
                                            </option>
                                        <?php endwhile; } ?>
                                    </select>
                                </div>
                                
                                <div class="form-group mr-3 mb-2">
                                    <label class="mr-2">Status Stok:</label>
                                    <select class="form-control form-control-sm" id="stok" name="stok">
                                        <option value="semua" <?= $filter_stok == 'semua' ? 'selected' : '' ?>>Semua Stok</option>
                                        <option value="habis" <?= $filter_stok == 'habis' ? 'selected' : '' ?>>Stok Habis (0)</option>
                                        <option value="menipis" <?= $filter_stok == 'menipis' ? 'selected' : '' ?>>Stok Menipis (≤10)</option>
                                        <option value="aman" <?= $filter_stok == 'aman' ? 'selected' : '' ?>>Stok Aman (>10)</option>
                                    </select>
                                </div>
                                
                                <button type="submit" class="btn btn-success btn-sm mr-2 mb-2">
                                    <i class="fa fa-search"></i> Filter
                                </button>
                                <a href="laporan_stok.php" class="btn btn-secondary btn-sm mb-2">
                                    <i class="fa fa-redo"></i> Reset
                                </a>
                            </form>
                            
                            <!-- Row 1: Grafik Penjualan & Status Stok -->
                            <div class="row mt-4">
                                <!-- Grafik Penjualan 7 Hari Terakhir -->
                                <div class="col-lg-8">
                                    <div class="card">
                                        <div class="card-header">
                                            <strong class="card-title"><i class="fa fa-chart-line mr-2"></i>Grafik Penjualan 7 Hari Terakhir</strong>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="penjualanChart" height="250"></canvas>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Status Stok -->
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-header">
                                            <strong class="card-title"><i class="fa fa-chart-bar mr-2"></i>Status Stok</strong>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="statusStokChart" height="200"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Row 2: Distribusi Kategori -->
                            <div class="row mt-4">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <strong class="card-title"><i class="fa fa-chart-pie mr-2"></i>Distribusi Kategori Barang</strong>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <canvas id="distribusiChart" height="250"></canvas>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered">
                                                            <thead class="thead-light">
                                                                <tr>
                                                                    <th>Kategori</th>
                                                                    <th class="text-center">Jumlah Barang</th>
                                                                    <th class="text-center">Persentase</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach($dist_kategori_labels as $index => $kategori): 
                                                                    $jumlah = $dist_jumlah_data[$index];
                                                                    $persentase = $dist_persentase_data[$index];
                                                                ?>
                                                                <tr>
                                                                    <td>
                                                                        <span class="badge" style="background-color: <?= $dist_warna_grafik[$index] ?>; color: white;">
                                                                            <?= htmlspecialchars($kategori) ?>
                                                                        </span>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <strong><?= number_format($jumlah) ?></strong>
                                                                    </td>
                                                                    <td>
                                                                        <div class="clearfix">
                                                                            <span class="float-left"><?= $persentase ?>%</span>
                                                                            <span class="float-right text-muted"><?= number_format($jumlah) ?> barang</span>
                                                                        </div>
                                                                        <div class="progress progress-xs">
                                                                            <div class="progress-bar" role="progressbar" 
                                                                                 style="width: <?= $persentase ?>%; background-color: <?= $dist_warna_grafik[$index] ?>;">
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Barang dengan Stok Menipis -->
                            <?php if($barang_menipis > 0): ?>
                            <div class="row mt-4">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <strong class="card-title"><i class="fa fa-exclamation-triangle mr-2 text-warning"></i>Peringatan Stok Menipis</strong>
                                            <a href="barang.php?filter=menipis" class="btn btn-warning btn-sm float-right">Lihat Semua</a>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <?php 
                                                // Query stok menipis
                                                $stok_menipis_query = $koneksi->query("
                                                    SELECT * FROM barang 
                                                    WHERE stok > 0 AND stok <= 10 
                                                    " . ($filter_kategori != '' ? "AND kategori = '$filter_kategori'" : "") . "
                                                    ORDER BY stok ASC LIMIT 5
                                                ");
                                                ?>
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th class="serial">No</th>
                                                            <th>Nama Barang</th>
                                                            <th>Kategori</th>
                                                            <th>Stok</th>
                                                            <th>Harga</th>
                                                            <th>Nilai Stok</th>
                                                            <th>Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        if($stok_menipis_query->num_rows > 0){
                                                            $counter = 1;
                                                            while($row = $stok_menipis_query->fetch_assoc()){
                                                                $nilai_stok = $row['harga'] * $row['stok'];
                                                        ?>
                                                        <tr>
                                                            <td class="serial"><?php echo $counter; ?>.</td>
                                                            <td><strong><?php echo htmlspecialchars($row['nama_barang']); ?></strong></td>
                                                            <td>
                                                                <span class="badge badge-info">
                                                                    <?php echo htmlspecialchars($row['kategori']); ?>
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <span class="badge badge-warning"><?php echo $row['stok']; ?> unit</span>
                                                            </td>
                                                            <td><strong>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></strong></td>
                                                            <td><strong>Rp <?php echo number_format($nilai_stok, 0, ',', '.'); ?></strong></td>
                                                            <td>
                                                                <a href="edit_barang.php?id=<?php echo $row['id_barang']; ?>" class="btn btn-sm btn-primary" title="Restok">
                                                                    <i class="fa fa-plus-circle"></i> Restok
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        <?php $counter++; } } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Informasi Database -->
                            <div class="row mt-4">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <strong class="card-title"><i class="fa fa-database mr-2"></i>Informasi Database</strong>
                                        </div>
                                        <div class="card-body">
                                            <div class="row text-center">
                                                <div class="col-md-3 mb-3">
                                                    <div class="border rounded p-3">
                                                        <i class="fa fa-box fa-2x text-primary mb-2"></i>
                                                        <h4><?= number_format($total_barang_db) ?></h4>
                                                        <p class="text-muted mb-0">Total Barang</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <div class="border rounded p-3">
                                                        <i class="fa fa-shopping-cart fa-2x text-success mb-2"></i>
                                                        <h4><?= number_format($total_pesanan) ?></h4>
                                                        <p class="text-muted mb-0">Total Pesanan</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <div class="border rounded p-3">
                                                        <i class="fa fa-users fa-2x text-warning mb-2"></i>
                                                        <h4><?= number_format($total_pelanggan) ?></h4>
                                                        <p class="text-muted mb-0">Total Pelanggan</p>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 mb-3">
                                                    <div class="border rounded p-3">
                                                        <i class="fa fa-truck fa-2x text-info mb-2"></i>
                                                        <h4><?= number_format($total_supplier) ?></h4>
                                                        <p class="text-muted mb-0">Total Supplier</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tabel Detail Stok -->
                            <div class="row mt-4">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <strong class="card-title"><i class="fa fa-table mr-2"></i>Detail Stok Barang</strong>
                                            <span class="badge badge-primary"><?= number_format($barang ? $barang->num_rows : 0) ?> Barang</span>
                                        </div>
                                        <div class="card-body">
                                            <?php if ($barang && $barang->num_rows > 0): ?>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-striped" id="dataTable">
                                                        <thead>
                                                            <tr>
                                                                <th class="serial">#</th>
                                                                <th>Kode Barang</th>
                                                                <th>Nama Barang</th>
                                                                <th>Kategori</th>
                                                                <th>Stok</th>
                                                                <th>Harga</th>
                                                                <th>Nilai Stok</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php 
                                                            $no = 1; 
                                                            $barang->data_seek(0);
                                                            while($row = $barang->fetch_assoc()): 
                                                                $status_stok = '';
                                                                if ($row['stok'] == 0) {
                                                                    $status_stok = 'badge-danger';
                                                                    $status_text = 'Habis';
                                                                } elseif ($row['stok'] <= 10) {
                                                                    $status_stok = 'badge-warning';
                                                                    $status_text = 'Menipis';
                                                                } else {
                                                                    $status_stok = 'badge-success';
                                                                    $status_text = 'Aman';
                                                                }
                                                                $nilai_stok = $row['harga'] * $row['stok'];
                                                            ?>
                                                            <tr>
                                                                <td class="serial"><?= $no++ ?></td>
                                                                <td><strong><?= htmlspecialchars($row['kode_barang']) ?></strong></td>
                                                                <td>
                                                                    <strong><?= htmlspecialchars($row['nama_barang']) ?></strong>
                                                                    <?php if(!empty($row['deskripsi'])): ?>
                                                                        <br>
                                                                        <small class="text-muted"><?= htmlspecialchars(mb_strimwidth($row['deskripsi'], 0, 50, '...')) ?></small>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td>
                                                                    <span class="badge badge-info">
                                                                        <?= htmlspecialchars($row['kategori']) ?>
                                                                    </span>
                                                                </td>
                                                                <td>
                                                                    <span class="badge <?= $status_stok ?>">
                                                                        <?= number_format($row['stok']) ?> unit
                                                                    </span>
                                                                    <br>
                                                                    <small class="text-muted"><?= $status_text ?></small>
                                                                </td>
                                                                <td>
                                                                    <strong>Rp <?= number_format($row['harga'], 0, ',', '.') ?></strong>
                                                                </td>
                                                                <td>
                                                                    <strong class="text-dark">Rp <?= number_format($nilai_stok, 0, ',', '.') ?></strong>
                                                                </td>
                                                            </tr>
                                                            <?php endwhile; ?>
                                                        </tbody>
                                                        <tfoot>
                                                            <tr class="bg-light">
                                                                <td colspan="4" class="text-right"><strong>Total:</strong></td>
                                                                <td><strong><?= $total_stok ?> unit</strong></td>
                                                                <td></td>
                                                                <td><strong class="text-danger">Rp <?= $total_nilai_stok ?></strong></td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            <?php else: ?>
                                                <div class="text-center py-5">
                                                    <i class="fa fa-box fa-3x text-muted mb-3"></i>
                                                    <h4 class="text-muted">Tidak ada data stok</h4>
                                                    <p class="text-muted">Tidak ditemukan barang dengan filter yang dipilih</p>
                                                    <a href="laporan_stok.php" class="btn btn-primary">
                                                        <i class="fa fa-redo"></i> Reset Filter
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- .animated -->
    </div><!-- .content -->

    <div class="clearfix"></div>

    <!-- FOOTER -->
    <?php 
    include 'footer.php';
    include 'sidebar.php';
    ?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
    jQuery(document).ready(function($) {
        "use strict";
        
        // Data dari PHP
        const tanggalLabels = <?= json_encode($tanggal_labels) ?>;
        const penjualanData = <?= json_encode($penjualan_data) ?>;
        const kategoriLabels = <?= json_encode($kategori_labels) ?>;
        const kategoriData = <?= json_encode($kategori_data) ?>;
        const distKategoriLabels = <?= json_encode($dist_kategori_labels) ?>;
        const distJumlahData = <?= json_encode($dist_jumlah_data) ?>;
        const distWarnaGrafik = <?= json_encode($dist_warna_grafik) ?>;
        const statusStokData = [<?= $status_data['habis'] ?? 0 ?>, <?= $status_data['menipis'] ?? 0 ?>, <?= $status_data['aman'] ?? 0 ?>];
        const statusStokLabels = ['Stok Habis', 'Stok Menipis', 'Stok Aman'];
        
        // Format Rupiah
        function formatRupiah(angka) {
            if (!angka) return 'Rp 0';
            angka = parseFloat(angka);
            return 'Rp ' + angka.toLocaleString('id-ID');
        }
        
        // 1. GRAFIK PENJUALAN 7 HARI TERAKHIR
        if (document.getElementById('penjualanChart')) {
            const ctx = document.getElementById('penjualanChart').getContext('2d');
            const penjualanChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: tanggalLabels,
                    datasets: [{
                        label: 'Penjualan',
                        data: penjualanData,
                        backgroundColor: 'rgba(0, 123, 255, 0.1)',
                        borderColor: '#007bff',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#007bff',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { callback: value => formatRupiah(value) },
                            grid: { color: 'rgba(0,0,0,0.05)' }
                        },
                        x: { grid: { color: 'rgba(0,0,0,0.05)' } }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: context => formatRupiah(context.raw) } }
                    },
                    interaction: { intersect: false, mode: 'index' }
                }
            });
        }
        
        // 2. GRAFIK STATUS STOK
        if (document.getElementById('statusStokChart')) {
            const ctx2 = document.getElementById('statusStokChart').getContext('2d');
            const statusColors = ['#dc3545', '#ffc107', '#28a745'];
            const statusStokChart = new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: statusStokLabels,
                    datasets: [{
                        label: 'Jumlah Barang',
                        data: statusStokData,
                        backgroundColor: statusColors,
                        borderColor: statusColors,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: true, callbacks: { label: context => context.label + ': ' + context.raw + ' barang' } }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } },
                        x: { ticks: { maxRotation: 0 } }
                    }
                }
            });
        }
        
        // 3. GRAFIK DISTRIBUSI KATEGORI
        if (document.getElementById('distribusiChart')) {
            const ctx3 = document.getElementById('distribusiChart').getContext('2d');
            const distribusiChart = new Chart(ctx3, {
                type: 'doughnut',
                data: {
                    labels: distKategoriLabels,
                    datasets: [{
                        data: distJumlahData,
                        backgroundColor: distWarnaGrafik,
                        borderColor: '#ffffff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '60%',
                    plugins: {
                        legend: { position: 'right', labels: { boxWidth: 12, padding: 15, usePointStyle: true } },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                    return `${label}: ${value} barang (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }
        
        // Fungsi export ke Excel
        window.exportToExcel = function() {
            const table = document.getElementById('dataTable');
            if (!table) {
                alert('Tidak ada data untuk diekspor!');
                return;
            }
            
            const html = table.outerHTML;
            const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
            const link = document.createElement('a');
            link.href = URL.createObjectURL(blob);
            link.download = `Laporan_Stok_<?= date('Y-m-d') ?>.xls`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            showNotification('success', 'Laporan berhasil diekspor ke Excel!');
        }
        
        // Fungsi untuk export grafik
        window.exportCharts = function() {
            const modal = `
                <div class="modal fade" id="exportModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Export Grafik</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body text-center">
                                <div class="mb-3">
                                    <i class="fa fa-chart-line fa-3x text-primary mb-3"></i>
                                    <h5>Pilih Format Export</h5>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <button onclick="exportAsImage()" class="btn btn-primary btn-block mb-2">
                                            <i class="fa fa-image"></i> Gambar (PNG)
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button onclick="exportAsPDF()" class="btn btn-danger btn-block mb-2">
                                            <i class="fa fa-file-pdf"></i> PDF
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            $('body').append(modal);
            $('#exportModal').modal('show');
        };
        
        // Fungsi untuk export sebagai gambar
        window.exportAsImage = function() {
            html2canvas(document.querySelector(".card"), { scale: 2, useCORS: true, logging: true })
                .then(canvas => {
                    const link = document.createElement('a');
                    link.download = `Laporan_Stok_<?= date('Y-m-d') ?>.png`;
                    link.href = canvas.toDataURL('image/png');
                    link.click();
                    $('#exportModal').modal('hide');
                    showNotification('success', 'Grafik berhasil diekspor sebagai PNG!');
                });
        };
        
        // Fungsi untuk export sebagai PDF
        window.exportAsPDF = function() {
            html2canvas(document.querySelector(".card"), { scale: 2, useCORS: true })
                .then(canvas => {
                    const { jsPDF } = window.jspdf;
                    const doc = new jsPDF('p', 'mm', 'a4');
                    const imgData = canvas.toDataURL('image/png');
                    const imgWidth = 190;
                    const imgHeight = canvas.height * imgWidth / canvas.width;
                    
                    doc.addImage(imgData, 'PNG', 10, 10, imgWidth, imgHeight);
                    doc.save(`Laporan_Stok_<?= date('Y-m-d') ?>.pdf`);
                    
                    $('#exportModal').modal('hide');
                    showNotification('success', 'Grafik berhasil diekspor sebagai PDF!');
                });
        };
        
        // Fungsi untuk menampilkan notifikasi
        function showNotification(type, message) {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show`;
            notification.style.position = 'fixed';
            notification.style.top = '20px';
            notification.style.right = '20px';
            notification.style.zIndex = '9999';
            notification.style.minWidth = '300px';
            notification.innerHTML = `
                <strong>${type === 'success' ? 'Sukses!' : 'Info!'}</strong> ${message}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            `;
            
            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 3000);
        }
        
        // Animasi hover pada stat card
        $('.stat-card').hover(
            function() { $(this).css('transform', 'translateY(-5px)').css('transition', 'all 0.3s ease'); },
            function() { $(this).css('transform', 'translateY(0)'); }
        );
        
        // Match height untuk card
        $('.card').matchHeight();
    });
    </script>
</body>
</html>