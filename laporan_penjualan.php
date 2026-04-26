<?php
session_start();
require 'config/koneksi.php';

$page_title = "Laporan Penjualan";
include 'header.php';

// SIDEBAR
include 'sidebar.php';

// Filter parameter dengan validasi
$filter_bulan = isset($_GET['bulan']) ? intval($_GET['bulan']) : date('m');
$filter_tahun = isset($_GET['tahun']) ? intval($_GET['tahun']) : date('Y');
$filter_status = isset($_GET['status']) ? $_GET['status'] : 'selesai';
$filter_metode = isset($_GET['metode']) ? $_GET['metode'] : '';

// Validasi input
if ($filter_bulan < 0 || $filter_bulan > 12) $filter_bulan = 0;
if ($filter_tahun < 2000 || $filter_tahun > 2100) $filter_tahun = date('Y');

// Query data dengan filter
$where_clause = "WHERE YEAR(pesanan.created_at) = $filter_tahun";
if ($filter_bulan > 0) {
    $where_clause .= " AND MONTH(pesanan.created_at) = $filter_bulan";
}
if ($filter_status != '') {
    $where_clause .= " AND pesanan.status = '$filter_status'";
}
if ($filter_metode != '') {
    $where_clause .= " AND pesanan.metode_pembayaran = '$filter_metode'";
}

// Query data penjualan
$query = "SELECT pesanan.*, 
          COUNT(detail_pesanan.id) as jumlah_item,
          GROUP_CONCAT(barang.nama_barang SEPARATOR ', ') as barang_pesanan,
          pelanggan.telepon as telp_pelanggan,
          pelanggan.alamat as alamat_pelanggan,
          pesanan.metode_pembayaran
          FROM pesanan
          LEFT JOIN detail_pesanan ON pesanan.id_pesanan = detail_pesanan.id_pesanan
          LEFT JOIN barang ON detail_pesanan.id_barang = barang.id_barang
          LEFT JOIN pelanggan ON pesanan.nama_pelanggan = pelanggan.nama_pelanggan
          $where_clause
          GROUP BY pesanan.id_pesanan
          ORDER BY pesanan.created_at DESC
          LIMIT 100";
$penjualan = $koneksi->query($query);

// Query statistik utama
$total_query = "SELECT 
                COUNT(*) as total_transaksi,
                SUM(pesanan.total_harga) as total_pendapatan,
                AVG(pesanan.total_harga) as rata_transaksi,
                MIN(pesanan.total_harga) as transaksi_terkecil,
                MAX(pesanan.total_harga) as transaksi_terbesar
                FROM pesanan $where_clause";
$total_result = $koneksi->query($total_query);
$statistik = $total_result ? $total_result->fetch_assoc() : [];

// Query untuk chart per bulan
$chart_query = "SELECT 
    MONTH(created_at) as bulan,
    COUNT(*) as jumlah_transaksi,
    SUM(total_harga) as total_pendapatan
    FROM pesanan 
    WHERE YEAR(created_at) = $filter_tahun
    AND status = 'selesai'
    GROUP BY MONTH(created_at)
    ORDER BY bulan";
$chart_data = $koneksi->query($chart_query);

// Siapkan data untuk chart
$chart_labels = [];
$chart_transaksi = [];
$chart_pendapatan = [];
for ($i = 1; $i <= 12; $i++) {
    $chart_labels[] = date('M', mktime(0, 0, 0, $i, 1));
    $chart_transaksi[] = 0;
    $chart_pendapatan[] = 0;
}

if ($chart_data) {
    while ($row = $chart_data->fetch_assoc()) {
        $chart_transaksi[$row['bulan'] - 1] = $row['jumlah_transaksi'];
        $chart_pendapatan[$row['bulan'] - 1] = $row['total_pendapatan'];
    }
}

// Query metode pembayaran
$metode_query = "SELECT metode_pembayaran, COUNT(*) as jumlah, SUM(total_harga) as total
                 FROM pesanan $where_clause GROUP BY metode_pembayaran";
$metode_data = $koneksi->query($metode_query);

// Query untuk top produk
$produk_query = "SELECT barang.nama_barang, 
                        COUNT(*) as terjual, 
                        SUM(detail_pesanan.qty) as total_qty
                 FROM detail_pesanan
                 JOIN barang ON detail_pesanan.id_barang = barang.id_barang
                 JOIN pesanan ON detail_pesanan.id_pesanan = pesanan.id_pesanan
                 WHERE YEAR(pesanan.created_at) = $filter_tahun";
if ($filter_bulan > 0) {
    $produk_query .= " AND MONTH(pesanan.created_at) = $filter_bulan";
}
if ($filter_status != '') {
    $produk_query .= " AND pesanan.status = '$filter_status'";
}
if ($filter_metode != '') {
    $produk_query .= " AND pesanan.metode_pembayaran = '$filter_metode'";
}
$produk_query .= " GROUP BY barang.id_barang
                   ORDER BY terjual DESC
                   LIMIT 5";
try {
    $produk_data = $koneksi->query($produk_query);
} catch (Exception $e) {
    $produk_query = "SELECT barang.nama_barang, 
                            COUNT(*) as terjual
                     FROM detail_pesanan
                     JOIN barang ON detail_pesanan.id_barang = barang.id_barang
                     JOIN pesanan ON detail_pesanan.id_pesanan = pesanan.id_pesanan
                     $where_clause
                     GROUP BY barang.id_barang
                     ORDER BY terjual DESC
                     LIMIT 5";
    $produk_data = $koneksi->query($produk_query);
}

// Query untuk jam sibuk
$jam_query = "SELECT HOUR(created_at) as jam, COUNT(*) as jumlah_transaksi
              FROM pesanan 
              WHERE YEAR(created_at) = $filter_tahun";
              
if ($filter_bulan > 0) {
    $jam_query .= " AND MONTH(created_at) = $filter_bulan";
}

$jam_query .= " AND status = 'selesai'
                GROUP BY HOUR(created_at)
                ORDER BY jam";
                
$jam_data = $koneksi->query($jam_query);

// Data jam sibuk
$jam_labels = [];
$jam_values = [];
for ($i = 8; $i <= 22; $i++) {
    $jam_labels[] = sprintf('%02d:00', $i);
    $jam_values[] = 0;
}

if ($jam_data) {
    while ($row = $jam_data->fetch_assoc()) {
        if ($row['jam'] >= 8 && $row['jam'] <= 22) {
            $jam_values[$row['jam'] - 8] = $row['jumlah_transaksi'];
        }
    }
}

// Hitung growth rate (vs bulan sebelumnya)
$prev_month_data = null;
if ($filter_bulan > 0) {
    $prev_month_num = $filter_bulan - 1;
    $prev_year = $filter_tahun;
    
    if ($prev_month_num == 0) {
        $prev_month_num = 12;
        $prev_year = $filter_tahun - 1;
    }
    
    $prev_month_query = "SELECT 
                         COUNT(*) as transaksi, 
                         SUM(total_harga) as pendapatan,
                         AVG(total_harga) as rata_transaksi,
                         COUNT(DISTINCT nama_pelanggan) as pelanggan
                         FROM pesanan 
                         WHERE YEAR(created_at) = $prev_year
                         AND MONTH(created_at) = $prev_month_num
                         AND status = 'selesai'";
    $prev_month_result = $koneksi->query($prev_month_query);
    $prev_month_data = $prev_month_result ? $prev_month_result->fetch_assoc() : null;
}

// Query untuk total pelanggan unik
$pelanggan_query = "SELECT COUNT(DISTINCT nama_pelanggan) as total_pelanggan FROM pesanan $where_clause";
$pelanggan_result = $koneksi->query($pelanggan_query);
$total_pelanggan = $pelanggan_result ? $pelanggan_result->fetch_assoc()['total_pelanggan'] ?? 0 : 0;

// Hitung growth untuk setiap statistik
$current_transaksi = isset($statistik['total_transaksi']) ? $statistik['total_transaksi'] : 0;
$current_pendapatan = isset($statistik['total_pendapatan']) ? $statistik['total_pendapatan'] : 0;
$current_rata = isset($statistik['rata_transaksi']) ? $statistik['rata_transaksi'] : 0;

$growth_transaksi = 0;
$growth_pendapatan = 0;
$growth_rata = 0;
$growth_pelanggan = 0;

if ($prev_month_data && isset($prev_month_data['transaksi']) && $prev_month_data['transaksi'] > 0) {
    $growth_transaksi = (($current_transaksi - $prev_month_data['transaksi']) / $prev_month_data['transaksi']) * 100;
}

if ($prev_month_data && isset($prev_month_data['pendapatan']) && $prev_month_data['pendapatan'] > 0) {
    $growth_pendapatan = (($current_pendapatan - $prev_month_data['pendapatan']) / $prev_month_data['pendapatan']) * 100;
}

if ($prev_month_data && isset($prev_month_data['rata_transaksi']) && $prev_month_data['rata_transaksi'] > 0) {
    $growth_rata = (($current_rata - $prev_month_data['rata_transaksi']) / $prev_month_data['rata_transaksi']) * 100;
}

if ($prev_month_data && isset($prev_month_data['pelanggan']) && $prev_month_data['pelanggan'] > 0) {
    $prev_pelanggan = $prev_month_data['pelanggan'];
    $growth_pelanggan = (($total_pelanggan - $prev_pelanggan) / $prev_pelanggan) * 100;
}

// Format angka
function formatRupiah($angka) {
    if (empty($angka)) return '0';
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function formatAngka($angka) {
    if (empty($angka)) return '0';
    return number_format($angka, 0, ',', '.');
}

$total_transaksi_formatted = formatAngka($current_transaksi);
$total_pendapatan_formatted = formatRupiah($current_pendapatan);
$rata_transaksi_formatted = formatRupiah($current_rata);
$total_pelanggan_formatted = formatAngka($total_pelanggan);

?>

<div class="breadcrumbs">
    <div class="breadcrumbs-inner">
        <div class="row m-0">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Laporan</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="laporan_penjualan.php">Laporan</a></li>
                            <li class="active">Laporan Penjualan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="animated fadeIn">
        <!-- Filter Section -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title"><i class="fa fa-filter mr-2"></i> Filter Laporan</strong>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="" class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Bulan</label>
                                    <select class="form-control" name="bulan">
                                        <option value="0" <?= $filter_bulan == 0 ? 'selected' : '' ?>>Semua Bulan</option>
                                        <?php for ($i = 1; $i <= 12; $i++): ?>
                                            <option value="<?= $i ?>" <?= $filter_bulan == $i ? 'selected' : '' ?>>
                                                <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tahun</label>
                                    <select class="form-control" name="tahun">
                                        <?php for ($i = date('Y'); $i >= 2020; $i--): ?>
                                            <option value="<?= $i ?>" <?= $filter_tahun == $i ? 'selected' : '' ?>>
                                                <?= $i ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Metode Bayar</label>
                                    <select class="form-control" name="metode">
                                        <option value="" <?= $filter_metode == '' ? 'selected' : '' ?>>Semua Metode</option>
                                        <option value="tunai" <?= $filter_metode == 'tunai' ? 'selected' : '' ?>>Tunai</option>
                                        <option value="transfer" <?= $filter_metode == 'transfer' ? 'selected' : '' ?>>Transfer</option>
                                        <option value="qris" <?= $filter_metode == 'qris' ? 'selected' : '' ?>>QRIS</option>
                                        <option value="debit" <?= $filter_metode == 'debit' ? 'selected' : '' ?>>Kartu Debit</option>
                                        <option value="kredit" <?= $filter_metode == 'kredit' ? 'selected' : '' ?>>Kartu Kredit</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control" name="status">
                                        <option value="selesai" <?= $filter_status == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                        <option value="diproses" <?= $filter_status == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                                        <option value="baru" <?= $filter_status == 'baru' ? 'selected' : '' ?>>Baru</option>
                                        <option value="dibatalkan" <?= $filter_status == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                                        <option value="" <?= $filter_status == '' ? 'selected' : '' ?>>Semua Status</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="form-group text-right">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-search"></i> Terapkan Filter
                                    </button>
                                    <a href="laporan_penjualan.php" class="btn btn-secondary">
                                        <i class="fa fa-redo"></i> Reset
                                    </a>
                                    <button type="button" class="btn btn-success" onclick="printReport()">
                                        <i class="fa fa-print"></i> Cetak Laporan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Area untuk Print (Hidden) -->
       <!-- Area untuk Print (Hidden) -->
<div id="printArea" class="print-area" style="display: none;">
    <!-- Container utama -->
    <div style="padding: 20px; font-family: 'Times New Roman', serif;">
        
        <!-- HEADER dengan logo -->
        <div style="text-align: center; margin-bottom: 20px; position: relative;">
            <!-- Logo di kiri -->
            <div style="position: absolute; left: 0; top: 0; width: 120px;">
                <?php
                $logo_path = 'images/TokoYan.jpg';
                if (file_exists($logo_path)) {
                    $image_data = base64_encode(file_get_contents($logo_path));
                    echo '<img src="data:image/jpeg;base64,'.$image_data.'" 
                         alt="Logo Toko" 
                         style="width: 100%; height: auto; display: block;">';
                } else {
                    echo '<div style="width: 100%; height: 80px; border: 1px solid #000; 
                          display: flex; align-items: center; justify-content: center;
                          font-weight: bold; font-size: 12px;">LOGO TOKO</div>';
                }
                ?>
            </div>
            
            <!-- Info perusahaan di tengah -->
            <div style="display: inline-block; text-align: center; margin-left: 140px;">
                <h1 style="margin: 0 0 5px 0; font-size: 22px; font-weight: bold; text-transform: uppercase;">TOKO YAN</h1>
                <p style="margin: 2px 0; font-size: 12px; font-weight: bold;">Jl. Raya Cadas – Kukun No.18, Mekarsari, Kec. Rajeg</p>
                <p style="margin: 2px 0; font-size: 12px; font-weight: bold;">Kabupaten Tangerang, Banten 15560</p>
                <p style="margin: 2px 0; font-size: 12px; font-weight: bold;">TELP: (021) 22297791 | EMAIL: INFO@TOKOYAN.COM</p>
            </div>
            
            <div style="clear: both; border-top: 2px solid #000; margin: 10px 0; padding-top: 5px;"></div>
        </div>

        <!-- Judul Laporan -->
        <div style="text-align: center; margin-bottom: 20px;">
            <h2>
                LAPORAN PENJUALAN
            </h2>
            <p style="margin: 8px 0; font-size: 14px; font-weight: bold;">
                <?php if($filter_bulan > 0): ?>
                    Periode: <?= date('F', mktime(0, 0, 0, $filter_bulan, 1)) ?> <?= $filter_tahun ?>
                <?php else: ?>
                    Tahun: <?= $filter_tahun ?>
                <?php endif; ?>
                <?php if($filter_metode != ''): ?>
                    | Metode: <?= strtoupper($filter_metode) ?>
                <?php endif; ?>
                <?php if($filter_status != '' && $filter_status != 'selesai'): ?>
                    | Status: <?= strtoupper($filter_status) ?>
                <?php endif; ?>
            </p>
        </div>

        <!-- Tabel Detail Penjualan -->
        <div style="margin-bottom: 20px;">
            <table border="1" cellpadding="4" cellspacing="0" width="100%" style="border-collapse: collapse; font-size: 10px;">
                <thead>
                    <tr>
                        <th style="border: 1px solid #000; padding: 6px; text-align: center; background: #f0f0f0; font-weight: bold; font-size: 11px;">No</th>
                        <th style="border: 1px solid #000; padding: 6px; text-align: center; background: #f0f0f0; font-weight: bold; font-size: 11px;">No. Pesanan</th>
                        <th style="border: 1px solid #000; padding: 6px; text-align: center; background: #f0f0f0; font-weight: bold; font-size: 11px;">Pelanggan</th>
                        <th style="border: 1px solid #000; padding: 6px; text-align: center; background: #f0f0f0; font-weight: bold; font-size: 11px;">Tanggal</th>
                        <th style="border: 1px solid #000; padding: 6px; text-align: center; background: #f0f0f0; font-weight: bold; font-size: 11px;">Barang</th>
                        <th style="border: 1px solid #000; padding: 6px; text-align: center; background: #f0f0f0; font-weight: bold; font-size: 11px;">Total (Rp)</th>
                        <th style="border: 1px solid #000; padding: 6px; text-align: center; background: #f0f0f0; font-weight: bold; font-size: 11px;">Status</th>
                        <th style="border: 1px solid #000; padding: 6px; text-align: center; background: #f0f0f0; font-weight: bold; font-size: 11px;">Metode</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1; 
                    $total_keseluruhan = 0;
                    if ($penjualan && $penjualan->num_rows > 0) {
                        $penjualan->data_seek(0);
                        while($row = $penjualan->fetch_assoc()): 
                            $total_keseluruhan += $row['total_harga'];
                    ?>
                    <tr>
                        <td style="border: 1px solid #000; padding: 5px; text-align: center; font-weight: bold;"><?= $no++ ?></td>
                        <td style="border: 1px solid #000; padding: 5px;"><?= htmlspecialchars($row['nomor_pesanan']) ?></td>
                        <td style="border: 1px solid #000; padding: 5px;">
                            <strong style="display: block; margin-bottom: 2px;"><?= htmlspecialchars($row['nama_pelanggan']) ?></strong>
                            <?php if(!empty($row['telp_pelanggan'])): ?>
                                <small style="font-size: 9px; color: #555;"><?= htmlspecialchars($row['telp_pelanggan']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td style="border: 1px solid #000; padding: 5px; text-align: center;">
                            <div style="margin-bottom: 2px;"><?= date('d/m/Y', strtotime($row['created_at'])) ?></div>
                            <small style="font-size: 9px; color: #555;"><?= date('H:i', strtotime($row['created_at'])) ?></small>
                        </td>
                        <td style="border: 1px solid #000; padding: 5px;">
                            <div style="margin-bottom: 2px;">
                                <?php 
                                $barang_list = $row['barang_pesanan'] ?: 'Tidak ada barang';
                                echo htmlspecialchars($barang_list);
                                ?>
                            </div>
                            <small style="font-size: 9px; color: #555;">(<?= $row['jumlah_item'] ?? 0 ?> item)</small>
                        </td>
                        <td style="border: 1px solid #000; padding: 5px; text-align: right; font-weight: bold;">
                            <?= number_format($row['total_harga'], 0, ',', '.') ?>
                        </td>
                        <td style="border: 1px solid #000; padding: 5px; text-align: center; font-weight: bold;">
                            <?= strtoupper($row['status']) ?>
                        </td>
                        <td style="border: 1px solid #000; padding: 5px; text-align: center; font-weight: bold;">
                            <?= strtoupper($row['metode_pembayaran']) ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile; 
                    } else { 
                    ?>
                    <tr>
                        <td colspan="8" style="border: 1px solid #000; padding: 12px; text-align: center; font-weight: bold; font-style: italic;">
                            TIDAK ADA DATA PENJUALAN DENGAN FILTER YANG DIPILIH
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr style="background-color: #f0f0f0;">
                        <td colspan="5" style="border: 1px solid #000; padding: 7px; text-align: right; font-weight: bold; font-size: 11px;">
                            TOTAL PENDAPATAN:
                        </td>
                        <td style="border: 1px solid #000; padding: 7px; text-align: right; font-weight: bold; font-size: 11px;">
                            Rp <?= number_format($total_keseluruhan, 0, ',', '.') ?>
                        </td>
                        <td colspan="2" style="border: 1px solid #000; padding: 7px; text-align: center; font-weight: bold; font-size: 11px;">
                            <?= $penjualan ? $penjualan->num_rows : 0 ?> TRANSAKSI
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Footer -->
        <div>
            <!-- Bagian kiri: Keterangan -->
            <div style="float: left; width: 55%; font-size: 9px;">
                <div style="font-weight: bold; margin-bottom: 5px; font-size: 10px;">KETERANGAN:</div>
                <div style="margin-left: 5px;">
                    <div style="margin-bottom: 2px;">• Laporan ini dicetak otomatis dari sistem</div>
                    <div style="margin-bottom: 2px;">• Status: SELESAI, DIPROSES, BARU, DIBATALKAN</div>
                    <div style="margin-bottom: 2px;">• Metode: TUNAI, TRANSFER, QRIS, DEBIT, KREDIT</div>
                    <div style="font-weight: bold;">• Data valid per: <span id="currentDatePrint"></span></div>
                </div>
            </div>
            
            <!-- Bagian kanan: Tanda tangan -->
            <div style="float: right; width: 40%; text-align: center; font-size: 10px;">
                <div style="margin: 25px 0 40px 0; font-weight: bold;">
                    Tangerang, <span id="ttdDatePrint"></span>
                </div>
                <div>
                    <div>
                        (___________________________)
                    </div>
                    <div style="margin-top: 5px; font-weight: bold;">MANAGER PENJUALAN</div>
                    <div style="margin-top: 3px; font-size: 11px; font-weight: bold;">TOKO YAN</div>
                </div>
            </div>
            
            <div style="clear: both;"></div>
        </div>

        <!-- Info Cetak -->
        <div style="text-align: center; margin-top: 15px; padding-top: 8px; border-top: 1px solid #ccc; font-size: 8px;">
            <div style="font-weight: bold;">
                DICETAK OLEH: <?= $_SESSION['username'] ?? 'ADMIN' ?> | 
                TANGGAL CETAK: <span id="printDateTimestamp"></span>
            </div>
        </div>
    </div>
</div>

        <!-- Statistik Cards -->
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="stat-widget-five">
                            <div class="stat-icon dib flat-color-1">
                                <i class="fa fa-shopping-cart"></i>
                            </div>
                            <div class="stat-content">
                                <div class="text-left dib">
                                    <div class="stat-text"><?= $total_transaksi_formatted ?></div>
                                    <div class="stat-heading">Total Transaksi</div>
                                    <div class="stat-trend mt-2">
                                        <?php if ($growth_transaksi > 0): ?>
                                            <i class="fa fa-arrow-up text-success"></i>
                                            <span class="text-success">+<?= number_format($growth_transaksi, 1) ?>%</span>
                                        <?php elseif ($growth_transaksi < 0): ?>
                                            <i class="fa fa-arrow-down text-danger"></i>
                                            <span class="text-danger"><?= number_format($growth_transaksi, 1) ?>%</span>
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
                                <i class="fa fa-money"></i>
                            </div>
                            <div class="stat-content">
                                <div class="text-left dib">
                                    <div class="stat-text"><?= $total_pendapatan_formatted ?></div>
                                    <div class="stat-heading">Total Pendapatan</div>
                                    <div class="stat-trend mt-2">
                                        <?php if ($growth_pendapatan > 0): ?>
                                            <i class="fa fa-arrow-up text-success"></i>
                                            <span class="text-success">+<?= number_format($growth_pendapatan, 1) ?>%</span>
                                        <?php elseif ($growth_pendapatan < 0): ?>
                                            <i class="fa fa-arrow-down text-danger"></i>
                                            <span class="text-danger"><?= number_format($growth_pendapatan, 1) ?>%</span>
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
                            <div class="stat-icon dib flat-color-3">
                                <i class="fa fa-bar-chart"></i>
                            </div>
                            <div class="stat-content">
                                <div class="text-left dib">
                                    <div class="stat-text"><?= $rata_transaksi_formatted ?></div>
                                    <div class="stat-heading">Rata Transaksi</div>
                                    <div class="stat-trend mt-2">
                                        <?php if ($growth_rata > 0): ?>
                                            <i class="fa fa-arrow-up text-success"></i>
                                            <span class="text-success">+<?= number_format($growth_rata, 1) ?>%</span>
                                        <?php elseif ($growth_rata < 0): ?>
                                            <i class="fa fa-arrow-down text-danger"></i>
                                            <span class="text-danger"><?= number_format($growth_rata, 1) ?>%</span>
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
                                <i class="fa fa-users"></i>
                            </div>
                            <div class="stat-content">
                                <div class="text-left dib">
                                    <div class="stat-text"><?= $total_pelanggan_formatted ?></div>
                                    <div class="stat-heading">Total Pelanggan</div>
                                    <div class="stat-trend mt-2">
                                        <?php if ($growth_pelanggan > 0): ?>
                                            <i class="fa fa-arrow-up text-success"></i>
                                            <span class="text-success">+<?= number_format($growth_pelanggan, 1) ?>%</span>
                                        <?php elseif ($growth_pelanggan < 0): ?>
                                            <i class="fa fa-arrow-down text-danger"></i>
                                            <span class="text-danger"><?= number_format($growth_pelanggan, 1) ?>%</span>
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

        <!-- Detail Transaksi -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <strong class="card-title"><i class="fa fa-history mr-2"></i> Detail Transaksi</strong>
                        <div>
                            <span class="badge badge-primary">
                                <i class="fa fa-receipt"></i> <?= number_format($penjualan ? $penjualan->num_rows : 0) ?> Transaksi
                            </span>
                        </div>
                    </div>
                    <div class="table-stats order-table ov-h">
                        <?php if ($penjualan && $penjualan->num_rows > 0): ?>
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
                                        <th>Metode</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1; 
                                    $penjualan->data_seek(0);
                                    while($row = $penjualan->fetch_assoc()): 
                                        $status_class = [
                                            'selesai' => 'badge-complete',
                                            'diproses' => 'badge-processing',
                                            'baru' => 'badge-pending',
                                            'dibatalkan' => 'badge-danger'
                                        ][$row['status']] ?? 'badge-secondary';
                                        
                                        $status_text = [
                                            'selesai' => 'Selesai',
                                            'diproses' => 'Diproses',
                                            'baru' => 'Baru',
                                            'dibatalkan' => 'Dibatalkan'
                                        ][$row['status']] ?? ucfirst($row['status']);
                                    ?>
                                    <tr>
                                        <td class="serial"><?= $no++ ?>.</td>
                                        <td>
                                            <strong class="text-dark"><?= htmlspecialchars($row['nomor_pesanan']) ?></strong>
                                            <br>
                                            <small class="text-muted">Kasir: <?= htmlspecialchars($row['nama_kasir']) ?></small>
                                        </td>
                                        <td>
                                            <strong class="text-dark"><?= htmlspecialchars($row['nama_pelanggan']) ?></strong>
                                            <?php if(!empty($row['telp_pelanggan'])): ?>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fa fa-phone"></i> <?= htmlspecialchars($row['telp_pelanggan']) ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= date('d M Y', strtotime($row['created_at'])) ?>
                                            <br>
                                            <small class="text-muted"><?= date('H:i', strtotime($row['created_at'])) ?></small>
                                        </td>
                                        <td>
                                            <?php 
                                            $barang_list = $row['barang_pesanan'] ?: 'Tidak ada barang';
                                            echo strlen($barang_list) > 30 ? htmlspecialchars(substr($barang_list, 0, 30) . '...') : htmlspecialchars($barang_list);
                                            ?>
                                            <br>
                                            <small class="text-muted"><i class="fa fa-cube"></i> <?= $row['jumlah_item'] ?? 0 ?> item</small>
                                        </td>
                                        <td>
                                            <strong class="text-dark">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge <?= $status_class ?>">
                                                <?= $status_text ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php 
                                            $metode = $row['metode_pembayaran'] ?? 'tunai'; 
                                            $badge_color = [
                                                'tunai' => 'badge-complete',
                                                'transfer' => 'badge-complete',
                                                'qris' => 'badge-complete',
                                                'debit' => 'badge-complete',
                                                'kredit' => 'badge-complete'
                                            ][$metode] ?? 'badge-complete';
                                            ?>
                                            <span class="badge <?= $badge_color ?>">
                                                <?= strtoupper($metode) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fa fa-shopping-cart fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">Tidak ada data penjualan</h4>
                                <p class="text-muted">Tidak ditemukan transaksi dengan filter yang dipilih</p>
                                <a href="laporan_penjualan.php" class="btn btn-primary">
                                    <i class="fa fa-redo"></i> Reset Filter
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- .animated -->
</div><!-- .content -->

<div class="clearfix"></div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Format Rupiah
function formatRupiah(angka) {
    if (!angka) return 'Rp 0';
    angka = parseFloat(angka);
    return 'Rp ' + angka.toLocaleString('id-ID');
}

// Format angka biasa
function formatAngka(angka) {
    if (!angka) return '0';
    angka = parseFloat(angka);
    return angka.toLocaleString('id-ID');
}

// Fungsi print yang tidak mengganggu sidebar
// FUNGSI CETAK - TANPA CSS TAMBAHAN
function printReport() {
    // Ambil konten print area
    const printArea = document.getElementById('printArea');
    
    // Simpan konten asli
    const originalContent = document.body.innerHTML;
    
    // Clone elemen print area
    const printClone = printArea.cloneNode(true);
    printClone.style.display = 'block';
    
    // Ganti body dengan konten print
    document.body.innerHTML = '';
    document.body.appendChild(printClone);
    
    // Update tanggal real-time di print area
    updatePrintDate();
    
    // Print
    setTimeout(() => {
        window.print();
        
        // Kembalikan konten asli setelah print
        setTimeout(() => {
            document.body.innerHTML = originalContent;
            window.location.reload(); // Reload untuk reset semua
        }, 100);
    }, 500);
}

// Fungsi update tanggal real-time
function updatePrintDate() {
    const now = new Date();
    
    // Format: "05 Januari 2026 14:30:15"
    const formatDateTime = (date) => {
        const hari = date.toLocaleDateString('id-ID', { 
            day: '2-digit', 
            month: 'long', 
            year: 'numeric' 
        });
        const jam = date.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        return hari + ' ' + jam;
    };
    
    // Format untuk TTD: "05 Januari 2026"
    const formatTTDDate = (date) => {
        return date.toLocaleDateString('id-ID', { 
            day: 'numeric', 
            month: 'long', 
            year: 'numeric' 
        });
    };
    
    // Update elemen tanggal
    const currentDateTime = formatDateTime(now);
    const ttdDate = formatTTDDate(now);
    
    // Cari elemen dan update
    const dateElements = document.querySelectorAll('[id*="Date"], [id*="date"], [id*="DatePrint"], [id*="Timestamp"]');
    
    dateElements.forEach(el => {
        if (el.id.includes('currentDate') || el.id.includes('CurrentDate')) {
            el.textContent = currentDateTime;
        } else if (el.id.includes('ttdDate') || el.id.includes('TTDDate')) {
            el.textContent = ttdDate;
        } else if (el.id.includes('printDate') || el.id.includes('Timestamp')) {
            el.textContent = currentDateTime;
        }
    });
    
    // Jika elemen tidak ditemukan dengan ID, tambahkan manual
    if (!document.getElementById('currentDatePrint')) {
        const currentDateEl = document.createElement('span');
        currentDateEl.id = 'currentDatePrint';
        currentDateEl.textContent = currentDateTime;
        document.querySelectorAll('div').forEach(div => {
            if (div.textContent.includes('Data valid per')) {
                div.innerHTML = div.innerHTML.replace('Data valid per:', 'Data valid per: ' + currentDateTime);
            }
        });
    }
}

// Inisialisasi event listeners untuk sidebar
document.addEventListener('DOMContentLoaded', function() {
    // Pastikan sidebar bisa diklik
    const sidebarLinks = document.querySelectorAll('#sidebar a, .navbar a');
    sidebarLinks.forEach(link => {
        link.style.cursor = 'pointer';
        link.style.position = 'relative';
        link.style.zIndex = '1000';
    });
    
    // Tambahkan event untuk tombol cetak
    const printBtn = document.querySelector('button[onclick="printReport()"]');
    if (printBtn) {
        printBtn.onclick = printReport;
    }
});
// Fungsi untuk inisialisasi event listeners
function initEventListeners() {
    // Pastikan semua link di sidebar bisa diklik
    const sidebarLinks = document.querySelectorAll('#sidebar a, .navbar a');
    sidebarLinks.forEach(link => {
        link.style.cursor = 'pointer';
        link.style.position = 'relative';
        link.style.zIndex = '1000';
    });
    
    // Pastikan filter form bisa diakses
    const filterForm = document.querySelector('form');
    if (filterForm) {
        filterForm.style.position = 'relative';
        filterForm.style.zIndex = '1';
    }
}

// Inisialisasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    initEventListeners();
    
    // Pastikan konten tidak menutupi sidebar
    const content = document.querySelector('.content');
    if (content) {
        content.style.position = 'relative';
        content.style.zIndex = '1';
    }
    
    // Debug info
    console.log('Sidebar links count:', document.querySelectorAll('#sidebar a').length);
    console.log('Content loaded successfully');
});

// Tambahkan event listener untuk window load
window.addEventListener('load', function() {
    // Pastikan sidebar bisa diklik setelah semua konten dimuat
    setTimeout(() => {
        const sidebar = document.getElementById('sidebar');
        if (sidebar) {
            sidebar.style.zIndex = '1000';
            sidebar.style.position = 'fixed';
        }
    }, 500);
});

// Chart Penjualan
if (document.getElementById('penjualanChart')) {
    const ctx = document.getElementById('penjualanChart').getContext('2d');
    const penjualanChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chart_labels) ?>,
            datasets: [
                {
                    label: 'Jumlah Transaksi',
                    data: <?= json_encode($chart_transaksi) ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: '#36a2eb',
                    borderWidth: 1,
                    borderRadius: 3,
                    yAxisID: 'y'
                },
                {
                    label: 'Total Pendapatan',
                    data: <?= json_encode($chart_pendapatan) ?>,
                    backgroundColor: 'rgba(75, 192, 192, 0.3)',
                    borderColor: '#4bc0c0',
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
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            if (context.dataset.label === 'Total Pendapatan') {
                                return 'Pendapatan: ' + formatRupiah(context.raw);
                            } else {
                                return 'Transaksi: ' + formatAngka(context.raw);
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
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return formatAngka(value);
                        }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    beginAtZero: true,
                    grid: {
                        drawOnChartArea: false,
                    },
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

// Jam Sibuk Chart
if (document.getElementById('jamChart')) {
    const jamCtx = document.getElementById('jamChart').getContext('2d');
    const jamChart = new Chart(jamCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($jam_labels) ?>,
            datasets: [{
                label: 'Transaksi per Jam',
                data: <?= json_encode($jam_values) ?>,
                backgroundColor: 'rgba(255, 159, 64, 0.1)',
                borderColor: '#ff9f40',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointBackgroundColor: '#ff9f40',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 1,
                pointRadius: 3,
                pointHoverRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return formatAngka(value);
                        }
                    }
                }
            }
        }
    });
}

// Metode Pembayaran Chart
if (document.getElementById('metodePembayaranChart')) {
    const metodeLabels = [];
    const metodeData = [];
    const metodeColors = ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1'];
    
    <?php
    if ($metode_data && $metode_data->num_rows > 0) {
        $metode_data->data_seek(0);
        $index = 0;
        while($metode = $metode_data->fetch_assoc()) {
            echo "metodeLabels.push('" . ucfirst($metode['metode_pembayaran']) . "');";
            echo "metodeData.push(" . $metode['jumlah'] . ");";
            $index++;
        }
    }
    ?>
    
    const metodeCtx = document.getElementById('metodePembayaranChart').getContext('2d');
    const metodeChart = new Chart(metodeCtx, {
        type: 'doughnut',
        data: {
            labels: metodeLabels,
            datasets: [{
                data: metodeData,
                backgroundColor: metodeColors.slice(0, metodeData.length),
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
                    position: 'bottom'
                }
            }
        }
    });
}
</script>

<?php 
include 'footer.php';
?>