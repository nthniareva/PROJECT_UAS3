<?php 
session_start();
include 'header.php';
//memproteksi akses
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

require 'config/koneksi.php';

// Query untuk data statistik REAL dari database
// Total barang
$query_barang = $koneksi->query("SELECT COUNT(*) as total FROM barang");
$total_barang = $query_barang->fetch_assoc()['total'];

// Total transaksi hari ini
$tanggal_hari_ini = date('Y-m-d');
$query_transaksi_hari_ini = $koneksi->query("SELECT COUNT(*) as total FROM pesanan WHERE DATE(created_at) = '$tanggal_hari_ini'");
$total_transaksi_hari_ini = $query_transaksi_hari_ini->fetch_assoc()['total'];

// Total pendapatan bulan ini
$bulan_ini = date('Y-m');
$query_pendapatan = $koneksi->query("SELECT SUM(total_harga) as total FROM pesanan WHERE DATE_FORMAT(created_at, '%Y-%m') = '$bulan_ini'");
$result_pendapatan = $query_pendapatan->fetch_assoc();
$total_pendapatan = $result_pendapatan['total'] ?? 0;
if(empty($total_pendapatan)) $total_pendapatan = 0;

// Barang dengan stok rendah (< 10)
$query_stok_rendah = $koneksi->query("SELECT COUNT(*) as total FROM barang WHERE stok < 10");
$total_stok_rendah = $query_stok_rendah->fetch_assoc()['total'];

// HITUNG PERSENTASE
// 1. Pendapatan bulan lalu
$bulan_lalu = date('Y-m', strtotime('-1 month'));
$query_pendapatan_bulan_lalu = $koneksi->query("SELECT COALESCE(SUM(total_harga), 0) as total FROM pesanan WHERE DATE_FORMAT(created_at, '%Y-%m') = '$bulan_lalu'");
$result_bulan_lalu = $query_pendapatan_bulan_lalu->fetch_assoc();
$total_pendapatan_bulan_lalu = $result_bulan_lalu['total'] ?? 0;

$persentase_pendapatan = 0;
if($total_pendapatan_bulan_lalu > 0) {
    $persentase_pendapatan = (($total_pendapatan - $total_pendapatan_bulan_lalu) / $total_pendapatan_bulan_lalu) * 100;
}

// 2. Transaksi kemarin
$kemarin = date('Y-m-d', strtotime('-1 day'));
$query_transaksi_kemarin = $koneksi->query("SELECT COUNT(*) as total FROM pesanan WHERE DATE(created_at) = '$kemarin'");
$total_transaksi_kemarin = $query_transaksi_kemarin->fetch_assoc()['total'];

$persentase_transaksi = 0;
if($total_transaksi_kemarin > 0) {
    $persentase_transaksi = (($total_transaksi_hari_ini - $total_transaksi_kemarin) / $total_transaksi_kemarin) * 100;
}

// 3. Barang bulan lalu
$query_barang_bulan_lalu = $koneksi->query("SELECT COUNT(*) as total FROM barang");
$total_barang_bulan_lalu = $query_barang_bulan_lalu->fetch_assoc()['total'];

$persentase_barang = 0;
if($total_barang_bulan_lalu > 0) {
    $persentase_barang = (($total_barang - $total_barang_bulan_lalu) / $total_barang_bulan_lalu) * 100;
}

// 4. Stok rendah bulan lalu
$query_stok_rendah_bulan_lalu = $koneksi->query("SELECT COUNT(*) as total FROM barang WHERE stok < 10");
$total_stok_rendah_bulan_lalu = $query_stok_rendah_bulan_lalu->fetch_assoc()['total'];

$persentase_stok = 0;
if($total_stok_rendah_bulan_lalu > 0) {
    $persentase_stok = (($total_stok_rendah - $total_stok_rendah_bulan_lalu) / $total_stok_rendah_bulan_lalu) * 100;
}

// Data untuk grafik 7 hari terakhir
$query_grafik_7hari = $koneksi->query("
    SELECT DATE(created_at) as tanggal, COALESCE(SUM(total_harga), 0) as total
    FROM pesanan 
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY tanggal ASC
");

$labels_grafik = [];
$data_grafik = [];

// Buat array untuk 7 hari terakhir
for($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $labels_grafik[] = date('d M', strtotime($date));
    $data_grafik[$date] = 0;
}

// Isi data dari database
while($row = $query_grafik_7hari->fetch_assoc()) {
    $date = $row['tanggal'];
    if(isset($data_grafik[$date])) {
        $data_grafik[$date] = floatval($row['total']);
    }
}

// Konversi ke array berurutan
$data_grafik_values = array_values($data_grafik);

// Transaksi terbaru untuk tabel
$query_transaksi_terbaru = $koneksi->query("
    SELECT p.*, GROUP_CONCAT(dp.nama_barang SEPARATOR ', ') as barang_list, 
           SUM(dp.qty) as total_qty, SUM(dp.subtotal) as total_barang
    FROM pesanan p 
    LEFT JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan
    GROUP BY p.id_pesanan
    ORDER BY p.created_at DESC LIMIT 5
");

// Barang terlaris
$query_barang_terlaris = $koneksi->query("
    SELECT b.nama_barang, COALESCE(SUM(dp.qty), 0) as total_terjual, b.kategori, b.id_barang
    FROM barang b
    LEFT JOIN detail_pesanan dp ON b.id_barang = dp.id_barang
    LEFT JOIN pesanan p ON dp.id_pesanan = p.id_pesanan AND p.status = 'selesai'
    GROUP BY b.id_barang, b.nama_barang, b.kategori
    ORDER BY total_terjual DESC, b.nama_barang ASC LIMIT 5
");

// Distribusi barang berdasarkan kategori
$query_distribusi_kategori = $koneksi->query("
    SELECT COALESCE(kategori, 'Lainnya') as kategori, COUNT(*) as jumlah
    FROM barang 
    GROUP BY kategori
    ORDER BY jumlah DESC
");

$kategori_labels = [];
$kategori_data = [];

while($row = $query_distribusi_kategori->fetch_assoc()) {
    $kategori_labels[] = $row['kategori'];
    $kategori_data[] = intval($row['jumlah']);
}

// Stok rendah list
$query_stok_rendah_list = $koneksi->query("
    SELECT * FROM barang 
    WHERE stok < 10 
    ORDER BY stok ASC LIMIT 5
");
?>
<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang=""> <!--<![endif]-->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Dashboard - Sistem Pemesanan Barang</title>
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

        <div class="content">
            <div class="animated fadeIn">
                <!-- Statistik Cards -->
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="stat-widget-five">
                                    <div class="stat-icon dib flat-color-1">
                                        <i class="fa fa-money"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="text-left dib">
                                            <div class="stat-text">Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></div>
                                            <div class="stat-heading">Pendapatan Bulan Ini</div>
                                            <div class="stat-trend mt-2">
                                                <?php if($persentase_pendapatan > 0): ?>
                                                    <i class="fa fa-arrow-up text-success"></i>
                                                    <span class="text-success">+<?php echo number_format($persentase_pendapatan, 1); ?>%</span>
                                                <?php elseif($persentase_pendapatan < 0): ?>
                                                    <i class="fa fa-arrow-down text-danger"></i>
                                                    <span class="text-danger"><?php echo number_format($persentase_pendapatan, 1); ?>%</span>
                                                <?php else: ?>
                                                    <i class="fa fa-minus text-muted"></i>
                                                    <span class="text-muted">0%</span>
                                                <?php endif; ?>
                                                <small class="text-muted">vs bulan lalu</small>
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
                                        <i class="fa fa-shopping-cart"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="text-left dib">
                                            <div class="stat-text"><?php echo $total_transaksi_hari_ini; ?></div>
                                            <div class="stat-heading">Transaksi Hari Ini</div>
                                            <div class="stat-trend mt-2">
                                                <?php if($persentase_transaksi > 0): ?>
                                                    <i class="fa fa-arrow-up text-success"></i>
                                                    <span class="text-success">+<?php echo number_format($persentase_transaksi, 1); ?>%</span>
                                                <?php elseif($persentase_transaksi < 0): ?>
                                                    <i class="fa fa-arrow-down text-danger"></i>
                                                    <span class="text-danger"><?php echo number_format($persentase_transaksi, 1); ?>%</span>
                                                <?php else: ?>
                                                    <i class="fa fa-minus text-muted"></i>
                                                    <span class="text-muted">0%</span>
                                                <?php endif; ?>
                                                <small class="text-muted">vs kemarin</small>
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
                                        <i class="fa fa-cubes"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="text-left dib">
                                            <div class="stat-text"><?php echo $total_barang; ?></div>
                                            <div class="stat-heading">Total Barang</div>
                                            <div class="stat-trend mt-2">
                                                <?php if($persentase_barang > 0): ?>
                                                    <i class="fa fa-arrow-up text-success"></i>
                                                    <span class="text-success">+<?php echo number_format($persentase_barang, 1); ?>%</span>
                                                <?php elseif($persentase_barang < 0): ?>
                                                    <i class="fa fa-arrow-down text-danger"></i>
                                                    <span class="text-danger"><?php echo number_format($persentase_barang, 1); ?>%</span>
                                                <?php else: ?>
                                                    <i class="fa fa-minus text-muted"></i>
                                                    <span class="text-muted">0%</span>
                                                <?php endif; ?>
                                                <small class="text-muted">vs bulan lalu</small>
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
                                            <div class="stat-text"><?php echo $total_stok_rendah; ?></div>
                                            <div class="stat-heading">Stok Rendah</div>
                                            <div class="stat-trend mt-2">
                                                <?php if($persentase_stok > 0): ?>
                                                    <i class="fa fa-arrow-up text-success"></i>
                                                    <span class="text-success">+<?php echo number_format($persentase_stok, 1); ?>%</span>
                                                <?php elseif($persentase_stok < 0): ?>
                                                    <i class="fa fa-arrow-down text-danger"></i>
                                                    <span class="text-danger"><?php echo number_format($persentase_stok, 1); ?>%</span>
                                                <?php else: ?>
                                                    <i class="fa fa-minus text-muted"></i>
                                                    <span class="text-muted">0%</span>
                                                <?php endif; ?>
                                                <small class="text-muted">vs bulan lalu</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Statistik Cards -->
                
                <!-- Chart dan Data -->
                <div class="row">
                    <!-- Grafik Penjualan -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <strong class="card-title"><i class="fa fa-chart-line mr-2"></i>Grafik Penjualan 7 Hari Terakhir</strong>
                            </div>
                            <div class="card-body">
                                <div style="height: 300px;">
                                    <canvas id="traffic-chart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Distribusi Kategori -->
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <strong class="card-title"><i class="fa fa-chart-pie mr-2"></i>Distribusi Kategori Barang</strong>
                            </div>
                            <div class="card-body">
                                <div style="height: 250px;">
                                    <canvas id="flotPie1"></canvas>
                                </div>
                                <div class="mt-3">
                                    <?php foreach($kategori_labels as $index => $label): 
                                        $percentage = ($total_barang > 0) ? ($kategori_data[$index] / $total_barang) * 100 : 0;
                                    ?>
                                    <div class="mb-2">
                                        <div class="clearfix">
                                            <span class="pull-left"><?php echo htmlspecialchars($label); ?></span>
                                            <small class="pull-right text-muted"><?php echo $kategori_data[$index]; ?> barang (<?php echo number_format($percentage, 1); ?>%)</small>
                                        </div>
                                        <div class="progress progress-xs">
                                            <div class="progress-bar" role="progressbar" style="width: <?php echo $percentage; ?>%" 
                                                 aria-valuenow="<?php echo $percentage; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Transaksi Terbaru -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <strong class="card-title"><i class="fa fa-history mr-2"></i>Transaksi Terbaru</strong>
                                <a href="output_pesanan.php" class="btn btn-primary btn-sm float-right">Lihat Semua</a>
                            </div>
                            <div class="table-stats order-table ov-h">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="serial">#</th>
                                            <th>No. Pesanan</th>
                                            <th>Pelanggan</th>
                                            <th>Tanggal</th>
                                            <th>Barang</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if($query_transaksi_terbaru->num_rows > 0){
                                            $counter = 1;
                                            while($row = $query_transaksi_terbaru->fetch_assoc()){
                                                $status_class = [
                                                    'baru' => 'badge-pending',
                                                    'diproses' => 'badge-processing',
                                                    'selesai' => 'badge-complete',
                                                    'dibatalkan' => 'badge-danger'
                                                ][$row['status']];
                                                
                                                $status_text = [
                                                    'baru' => 'Baru',
                                                    'diproses' => 'Diproses',
                                                    'selesai' => 'Selesai',
                                                    'dibatalkan' => 'Dibatalkan'
                                                ][$row['status']];
                                        ?>
                                        <tr>
                                            <td class="serial"><?php echo $counter; ?>.</td>
                                            <td><strong><?php echo htmlspecialchars($row['nomor_pesanan']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
                                            <td><?php echo date('d M Y H:i', strtotime($row['created_at'])); ?></td>
                                            <td>
                                                <?php 
                                                $barang_list = $row['barang_list'] ?: 'Tidak ada barang';
                                                echo strlen($barang_list) > 30 ? htmlspecialchars(substr($barang_list, 0, 30) . '...') : htmlspecialchars($barang_list);
                                                ?>
                                            </td>
                                            <td><strong>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></strong></td>
                                            <td><span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                                            <td>
                                                <a href="detail_pesanan.php?id=<?php echo $row['id_pesanan']; ?>" class="btn btn-sm btn-info" title="Lihat Detail">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php
                                                $counter++;
                                            }
                                        } else {
                                        ?>
                                        <tr>
                                            <td colspan="8" class="text-center">
                                                <i class="fa fa-shopping-cart fa-3x text-muted mb-3"></i>
                                                <p class="text-muted">Belum ada transaksi</p>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Barang Terlaris & Stok Rendah -->
                <div class="row">
                    <!-- Barang Terlaris -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <strong class="card-title"><i class="fa fa-star mr-2"></i>5 Barang Terlaris</strong>
                                <a href="barang.php" class="btn btn-primary btn-sm float-right">Lihat Semua</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th class="serial">#</th>
                                                <th>Nama Barang</th>
                                                <th>Kategori</th>
                                                <th>Terjual</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if($query_barang_terlaris->num_rows > 0){
                                                $rank = 1;
                                                while($row = $query_barang_terlaris->fetch_assoc()){
                                            ?>
                                            <tr>
                                                <td class="serial"><?php echo $rank; ?>.</td>
                                                <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                                                <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                                                <td><span class="badge badge-info"><?php echo $row['total_terjual']; ?></span></td>
                                                <td>
                                                    <a href="edit_barang.php?id=<?php echo $row['id_barang']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <a href="barang.php#detail-<?php echo $row['id_barang']; ?>" class="btn btn-sm btn-info" title="Lihat">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                                    $rank++;
                                                }
                                            } else {
                                                echo '<tr><td colspan="5" class="text-center">
                                                    <i class="fa fa-star fa-3x text-muted mb-3"></i>
                                                    <p class="text-muted">Belum ada data penjualan</p>
                                                </td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Stok Rendah -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <strong class="card-title"><i class="fa fa-exclamation-triangle mr-2"></i>Peringatan Stok Rendah</strong>
                                <a href="barang.php?filter=stok_rendah" class="btn btn-danger btn-sm float-right">Lihat Semua</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-dark">
                                        <thead>
                                            <tr>
                                                <th class="serial">#</th>
                                                <th>Nama Barang</th>
                                                <th>Kategori</th>
                                                <th>Stok</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if($query_stok_rendah_list->num_rows > 0){
                                                $counter = 1;
                                                while($row = $query_stok_rendah_list->fetch_assoc()){
                                            ?>
                                            <tr>
                                                <td class="serial"><?php echo $counter; ?>.</td>
                                                <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                                                <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                                                <td><span class="badge badge-danger"><?php echo $row['stok']; ?> unit</span></td>
                                                <td>
                                                    <a href="edit_barang.php?id=<?php echo $row['id_barang']; ?>" class="btn btn-sm btn-primary" title="Restok">
                                                        <i class="fa fa-plus-circle"></i> Restok
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                                    $counter++;
                                                }
                                            } else {
                                                echo '<tr><td colspan="5" class="text-center">
                                                    <i class="fa fa-check-circle fa-3x text-success mb-3"></i>
                                                    <p class="text-success">Semua stok dalam kondisi aman!</p>
                                                </td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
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

    </div><!-- /#right-panel -->

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    
    <script>
    jQuery(document).ready(function($) {
        "use strict";
        
        // Data dari PHP
        const labels = <?php echo json_encode($labels_grafik); ?>;
        const salesData = <?php echo json_encode($data_grafik_values); ?>;
        const kategoriLabels = <?php echo json_encode($kategori_labels); ?>;
        const kategoriData = <?php echo json_encode($kategori_data); ?>;
        
        // Format Rupiah
        function formatRupiah(angka) {
            if (!angka) return 'Rp 0';
            angka = parseFloat(angka);
            return 'Rp ' + angka.toLocaleString('id-ID');
        }
        
        // 1. GRAFIK PENJUALAN 7 HARI TERAKHIR
        if (document.getElementById('traffic-chart')) {
            const ctx = document.getElementById('traffic-chart').getContext('2d');
            
            const trafficChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pendapatan',
                        data: salesData,
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Pendapatan: ' + formatRupiah(context.raw);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    if (value >= 1000000) {
                                        return 'Rp ' + (value / 1000000).toFixed(1) + ' jt';
                                    } else if (value >= 1000) {
                                        return 'Rp ' + (value / 1000).toFixed(0) + ' rb';
                                    }
                                    return 'Rp ' + value;
                                }
                            }
                        }
                    }
                }
            });
        }
        
        // 2. GRAFIK DISTRIBUSI KATEGORI
        if (document.getElementById('flotPie1')) {
            const pieCtx = document.getElementById('flotPie1').getContext('2d');
            
            const pieColors = ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1'];
            
            const pieChart = new Chart(pieCtx, {
                type: 'doughnut',
                data: {
                    labels: kategoriLabels,
                    datasets: [{
                        data: kategoriData,
                        backgroundColor: pieColors,
                        borderColor: '#ffffff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '60%',
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }
        
        // Fungsi untuk membuat semua elemen card menjadi klikable
        $('.stat-widget-five').on('click', function() {
            const cardText = $(this).find('.stat-heading').text().trim();
            
            // Arahkan ke halaman yang sesuai berdasarkan judul card
            switch(cardText) {
                case 'Pendapatan Bulan Ini':
                    window.location.href = 'laporan_penjualan.php';
                    break;
                case 'Transaksi Hari Ini':
                    window.location.href = 'output_pesanan.php';
                    break;
                case 'Total Barang':
                    window.location.href = 'barang.php';
                    break;
                case 'Stok Rendah':
                    window.location.href = 'barang.php?filter=stok_rendah';
                    break;
            }
        });
        
        // Tambahkan efek hover pada card
        $('.stat-widget-five').css('cursor', 'pointer');
        $('.stat-widget-five').hover(
            function() {
                $(this).closest('.card').css('transform', 'translateY(-5px)');
                $(this).closest('.card').css('box-shadow', '0 10px 20px rgba(0,0,0,0.1)');
            },
            function() {
                $(this).closest('.card').css('transform', 'translateY(0)');
                $(this).closest('.card').css('box-shadow', '0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24)');
            }
        );
    });
    </script>
</body>
</html>