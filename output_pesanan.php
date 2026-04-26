<?php
session_start();
require 'config/koneksi.php';
include 'header.php';

if (!isset($_SESSION['username'])) {
    header("Location: log.php");
    exit;
}

$page_title = "Daftar Pesanan";

// Cek jika ada notifikasi dari URL parameter
$notif_message = '';
$notif_type = '';
$notif_pesanan_id = '';
if (isset($_GET['notif'])) {
    $notif = $_GET['notif'];
    $pesanan_id = $_GET['id'] ?? '';
    
    switch($notif) {
        case 'tambah':
            $notif_message = 'Pesanan berhasil dibuat! No. Pesanan: ' . $pesanan_id;
            $notif_type = 'success';
            $notif_pesanan_id = $pesanan_id;
            break;
        case 'hapus':
            $notif_message = 'Pesanan berhasil dihapus! No. Pesanan: ' . $pesanan_id;
            $notif_type = 'success';
            $notif_pesanan_id = $pesanan_id;
            break;
        case 'edit':
            $notif_message = 'Pesanan berhasil diperbarui! No. Pesanan: ' . $pesanan_id;
            $notif_type = 'success';
            $notif_pesanan_id = $pesanan_id;
            break;
    }
}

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

// Query untuk summary
$summary_query = "SELECT 
    COUNT(*) as total_pesanan,
    SUM(total_harga) as total_pendapatan,
    COUNT(DISTINCT nama_pelanggan) as total_pelanggan
FROM pesanan";
$summary_result = $koneksi->query($summary_query);
$summary = $summary_result->fetch_assoc();

// Query untuk hari ini
$today_query = "SELECT 
    COUNT(*) as pesanan_hari_ini,
    SUM(total_harga) as pendapatan_hari_ini
FROM pesanan 
WHERE DATE(created_at) = CURDATE()";
$today_result = $koneksi->query($today_query);
$today = $today_result->fetch_assoc();

// Query utama untuk tabel
$query = "SELECT 
            p.id_pesanan,
            p.nomor_pesanan,
            p.nama_kasir,
            p.nama_pelanggan,
            p.total_harga,
            p.metode_pembayaran,
            p.kembalian,
            p.catatan,
            p.created_at,
            p.status,
            COUNT(dp.id) as jumlah_item,
            SUM(dp.qty) as total_qty,
            GROUP_CONCAT(
                CONCAT(dp.nama_barang, ' (', dp.qty, ' pcs)') 
                ORDER BY dp.id
                SEPARATOR '<br>'
            ) as daftar_barang
          FROM pesanan p
          LEFT JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan
          GROUP BY p.id_pesanan
          ORDER BY p.created_at DESC";

$pesanan_result = $koneksi->query($query);
$totalRows = $pesanan_result->num_rows;
?>

<!-- SIDEBAR -->
<?php include 'sidebar.php'; ?>

<div class="breadcrumbs">
    <div class="breadcrumbs-inner">
        <div class="row m-0">
            <div class="col-sm-4">
                <div class="page-header float-left">
                    <div class="page-title">
                        <h1>Transaksi</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-8">
                <div class="page-header float-right">
                    <div class="page-title">
                        <ol class="breadcrumb text-right">
                            <li><a href="dashboard.php">Dashboard</a></li>
                            <li><a href="#">Transaksi</a></li>
                            <li class="active">Daftar Pesanan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="animated fadeIn">
        <!-- Notifikasi dari URL Parameter -->
        <?php if($notif_message): ?>
        <div class="row">
            <div class="col-lg-12">
                <div class="alert alert-<?php echo $notif_type; ?> alert-dismissible fade show mb-4" role="alert" id="url-notif">
                    <div class="d-flex align-items-center">
                        <i class="fa fa-check-circle fa-2x mr-3"></i>
                        <div>
                            <h5 class="alert-heading mb-1">Sukses!</h5>
                            <p class="mb-0"><?php echo $notif_message; ?></p>
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Statistik Cards -->
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="card" style="cursor: pointer;" onclick="location.href='output_pesanan.php'">
                    <div class="card-body">
                        <div class="stat-widget-five">
                            <div class="stat-icon dib flat-color-1">
                                <i class="fa fa-shopping-cart"></i>
                            </div>
                            <div class="stat-content">
                                <div class="text-left dib">
                                    <div class="stat-text"><?php echo $summary['total_pesanan'] ?? 0; ?></div>
                                    <div class="stat-heading">Total Pesanan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="card" style="cursor: pointer;">
                    <div class="card-body">
                        <div class="stat-widget-five">
                            <div class="stat-icon dib flat-color-2">
                                <i class="fa fa-money"></i>
                            </div>
                            <div class="stat-content">
                                <div class="text-left dib">
                                    <div class="stat-text">Rp <?php echo number_format($summary['total_pendapatan'] ?? 0, 0, ',', '.'); ?></div>
                                    <div class="stat-heading">Total Pendapatan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card" style="cursor: pointer;">
                    <div class="card-body">
                        <div class="stat-widget-five">
                            <div class="stat-icon dib flat-color-3">
                                <i class="fa fa-calendar-check-o"></i>
                            </div>
                            <div class="stat-content">
                                <div class="text-left dib">
                                    <div class="stat-text"><?php echo $today['pesanan_hari_ini'] ?? 0; ?></div>
                                    <div class="stat-heading">Hari Ini</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card" style="cursor: pointer;">
                    <div class="card-body">
                        <div class="stat-widget-five">
                            <div class="stat-icon dib flat-color-4">
                                <i class="fa fa-users"></i>
                            </div>
                            <div class="stat-content">
                                <div class="text-left dib">
                                    <div class="stat-text"><?php echo $summary['total_pelanggan'] ?? 0; ?></div>
                                    <div class="stat-heading">Total Pelanggan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content Card -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <strong class="card-title">Daftar Pesanan</strong>
                        </div>
                        <div>
                            <a href="pesanan_baru.php" class="btn btn-primary">
                                <i class="fa fa-plus mr-1"></i> Pesanan Baru
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <!-- Search and Filter Section -->
                        <div class="row mb-4">
                            <div class="col-md-6 col-lg-5 mb-3 mb-md-0">
                                <!-- Search Bar -->
                                <div class="input-group">
                                    <input type="text" 
                                           class="form-control" 
                                           placeholder="Cari nomor pesanan, pelanggan, kasir..." 
                                           id="searchInput"
                                           autocomplete="off">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="button" id="searchButton">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-7">
                                <!-- Filter Status -->
                                <div class="d-flex flex-wrap justify-content-md-end">
                                    <div class="btn-group flex-wrap" role="group" aria-label="Filter Pesanan">
                                        <button type="button" class="btn btn-outline-primary mb-1 active" data-filter="all">
                                            <i class="fa fa-list mr-1"></i> Semua
                                        </button>
                                        <button type="button" class="btn btn-outline-primary mb-1" data-filter="harian">
                                            <i class="fa fa-calendar mr-1"></i> Hari Ini
                                        </button>
                                        <button type="button" class="btn btn-outline-primary mb-1" data-filter="tunai">
                                            <i class="fa fa-money mr-1"></i> Tunai
                                        </button>
                                        <button type="button" class="btn btn-outline-primary mb-1" data-filter="non-tunai">
                                            <i class="fa fa-credit-card mr-1"></i> Non-Tunai
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Table Pesanan -->
                        <div class="table-responsive">
                            <table class="table table-striped" id="pesananTable">
                                <thead>
                                    <tr>
                                        <th width="50">#</th>
                                        <th>No. Pesanan</th>
                                        <th>Pelanggan</th>
                                        <th>Kasir</th>
                                        <th>Daftar Barang</th>
                                        <th class="text-center">Items/Qty</th>
                                        <th class="text-center">Total</th>
                                        <th class="text-center">Metode</th>
                                        <th class="text-center">Tanggal</th>
                                        <th class="text-center" width="140">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tableBody">
                                    <?php
                                    $no = 1;
                                    $total_pendapatan = 0;
                                    
                                    if ($totalRows > 0) {
                                        while($row = $pesanan_result->fetch_assoc()):
                                            $total_pendapatan += $row['total_harga'];
                                            $waktu = date('H:i', strtotime($row['created_at']));
                                            $tanggal = date('d/m/Y', strtotime($row['created_at']));
                                            $tanggal_full = date('Y-m-d', strtotime($row['created_at']));
                                            $is_today = date('Y-m-d') === $tanggal_full;
                                            
                                            $nomor_pesanan = htmlspecialchars($row['nomor_pesanan'] ?? '');
                                            $nama_pelanggan = htmlspecialchars($row['nama_pelanggan'] ?? 'Tidak diketahui');
                                            $nama_kasir = htmlspecialchars($row['nama_kasir'] ?? 'Kasir');
                                            $total_harga = number_format($row['total_harga'] ?? 0, 0, ',', '.');
                                            $metode = $row['metode_pembayaran'] ?? 'tunai';
                                            $jumlah_item = $row['jumlah_item'] ?? 0;
                                            $total_qty = $row['total_qty'] ?? 0;
                                            $daftar_barang = $row['daftar_barang'] ?? '';
                                            $is_tunai = $metode === 'tunai';
                                            
                                            $metode_colors = [
                                                'tunai' => 'success',
                                                'transfer' => 'primary',
                                                'qris' => 'info',
                                                'debit' => 'warning',
                                                'kredit' => 'danger',
                                                'cod' => 'secondary'
                                            ];
                                            $metode_color = $metode_colors[$metode] ?? 'secondary';
                                            $metode_text = strtoupper($metode);
                                            
                                            $highlight_class = '';
                                            if ($notif_pesanan_id && $nomor_pesanan == $notif_pesanan_id) {
                                                $highlight_class = 'table-success';
                                            }
                                    ?>
                                    <tr class="pesanan-row <?php echo $highlight_class; ?>" 
                                        data-nomor="<?= $nomor_pesanan ?>"
                                        data-pelanggan="<?= $nama_pelanggan ?>"
                                        data-kasir="<?= $nama_kasir ?>"
                                        data-metode="<?= $metode ?>"
                                        data-tanggal="<?= $tanggal_full ?>"
                                        data-is-today="<?= $is_today ? 'true' : 'false' ?>"
                                        data-is-tunai="<?= $is_tunai ? 'true' : 'false' ?>"
                                        data-barang="<?= htmlspecialchars(strip_tags($daftar_barang)) ?>">
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td>
                                            <div class="font-weight-bold"><?= $nomor_pesanan ?></div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="mr-2">
                                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                                         style="width: 28px; height: 28px; font-size: 12px; font-weight: bold;">
                                                        <?= !empty($nama_pelanggan) ? strtoupper(substr($nama_pelanggan, 0, 1)) : 'P' ?>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="font-weight-bold"><?= $nama_pelanggan ?></div>
                                                    <?php 
                                                    $pel_query = "SELECT telepon FROM pelanggan WHERE nama_pelanggan = ? LIMIT 1";
                                                    $pel_stmt = $koneksi->prepare($pel_query);
                                                    $pel_stmt->bind_param("s", $nama_pelanggan);
                                                    $pel_stmt->execute();
                                                    $pel_result = $pel_stmt->get_result();
                                                    if ($pel_row = $pel_result->fetch_assoc()):
                                                        if (!empty($pel_row['telepon'])): ?>
                                                            <small class="text-muted">
                                                                <i class="fa fa-phone"></i> <?= htmlspecialchars($pel_row['telepon']) ?>
                                                            </small>
                                                        <?php endif; 
                                                    endif;
                                                    $pel_stmt->close();
                                                    ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-dark">
                                                <i class="fa fa-user-tie mr-1 text-primary"></i>
                                                <?= $nama_kasir ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if(!empty($daftar_barang)): ?>
                                                <small><?= $daftar_barang ?></small>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="font-weight-bold"><?= $jumlah_item ?> item</div>
                                            <small class="text-muted"><?= $total_qty ?> pcs</small>
                                        </td>
                                        <td class="text-center">
                                            <div class="font-weight-bold text-success">Rp <?= $total_harga ?></div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-<?= $metode_color ?>">
                                                <?= $metode_text ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="font-weight-bold"><?= $tanggal ?></div>
                                            <small class="text-muted"><?= $waktu ?></small>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="edit_pesanan.php?id=<?= $row['id_pesanan'] ?>" 
                                                   class="btn btn-sm btn-warning"
                                                   title="edit pesanan">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <a href="hapus_pesanan.php?id=<?= $row['id_pesanan'] ?>&nomor=<?= urlencode($row['nomor_pesanan']) ?>" 
                                                   class="btn btn-sm btn-danger btn-hapus"
                                                   data-nomor="<?= htmlspecialchars($row['nomor_pesanan']) ?>"
                                                   data-pelanggan="<?= htmlspecialchars($row['nama_pelanggan']) ?>"
                                                   title="Hapus Pesanan">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php 
                                        endwhile;
                                    } else {
                                        echo '<tr><td colspan="10" class="text-center py-5">
                                            <div class="empty-state">
                                                <i class="fa fa-receipt fa-4x text-muted mb-3"></i>
                                                <h4 class="text-muted">Belum Ada Data Pesanan</h4>
                                                <p class="text-muted">Mulai dengan membuat pesanan baru</p>
                                                <a href="pesanan_baru.php" class="btn btn-primary mt-2">
                                                    <i class="fa fa-plus mr-1"></i> Buat Pesanan Pertama
                                                </a>
                                            </div>
                                        </td></tr>';
                                    }
                                    ?>
                                </tbody>
                                <?php if($totalRows > 0): ?>
                                <tfoot>
                                    <tr class="bg-light">
                                        <td colspan="6" class="text-right"><strong>Total Pendapatan:</strong></td>
                                        <td colspan="4" class="text-left">
                                            <strong class="text-success">
                                                Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?>
                                            </strong>
                                        </td>
                                    </tr>
                                </tfoot>
                                <?php endif; ?>
                            </table>
                        </div>
                        
                        <!-- Counter Data -->
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="text-muted mb-0">
                                        <i class="fa fa-info-circle mr-1 text-primary"></i>
                                        Menampilkan <strong><span id="dataCount"><?= $totalRows ?></span></strong> data pesanan
                                    </p>
                                    <div>
                                        <!-- <?php if($totalRows > 0): ?>
                                        <button class="btn btn-outline-secondary btn-sm" onclick="printPesanan()">
                                            <i class="fa fa-print mr-1"></i> Cetak
                                        </button>
                                        <?php endif; ?> -->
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

<div class="clearfix"></div>

<!-- Area Print untuk Daftar Pesanan -->
<div id="printAreaPesanan" style="display: none;">
    <div style="width: 100%; border: 3px solid #000; padding: 20px; font-family: Arial, sans-serif; font-size: 12px; position: relative;">
        
        <!-- Logo di pojok kiri atas -->
        <div style="position: absolute; top: 20px; left: 20px;">
            <img src="images/TokoYan.jpg" alt="Logo Toko" style="width: 120px; height: auto;">
        </div>

        <!-- Header Informasi Perusahaan -->
        <div style="text-align: center; margin-bottom: 20px; padding-left: 140px;">
            <h1 style="margin: 0; font-size: 24px; text-transform: uppercase; font-weight: bold;">TOKO YAN</h1>
            <p style="margin: 5px 0; font-size: 14px; font-weight: bold;">Jl. Raya Cadas – Kukun No.18, Mekarsari, Kec. Rajeg, Kabupaten Tangerang, Banten 15560</p>
            <p style="margin: 5px 0; font-size: 14px; font-weight: bold;">TELP: (021) 22297791| EMAIL: INFO@TOKOYAN.COM</p>
            <hr style="border-top: 2px solid #000; margin: 10px 0;">
        </div>

        <!-- Judul Laporan di tengah -->
        <div style="text-align: center; margin-bottom: 20px;">
            <h2 style="margin: 0; font-size: 20px; font-weight: bold; text-transform: uppercase;">DAFTAR PESANAN</h2>
            <p style="margin: 10px 0; font-size: 16px; font-weight: bold;">
                Tanggal Cetak: <?= date('d F Y') ?> | Total: <?= $totalRows ?> Pesanan
            </p>
        </div>

        <!-- Tabel Detail Pesanan -->
        <?php
        // Query untuk data print
        $query_print = "SELECT 
                        p.id_pesanan,
                        p.nomor_pesanan,
                        p.nama_kasir,
                        p.nama_pelanggan,
                        p.total_harga,
                        p.metode_pembayaran,
                        p.created_at,
                        COUNT(dp.id) as jumlah_item,
                        SUM(dp.qty) as total_qty,
                        GROUP_CONCAT(
                            CONCAT(dp.nama_barang, ' (', dp.qty, ' pcs)') 
                            ORDER BY dp.id
                            SEPARATOR ', '
                        ) as daftar_barang
                    FROM pesanan p
                    LEFT JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan
                    GROUP BY p.id_pesanan
                    ORDER BY p.created_at DESC";
        
        $pesanan_print = $koneksi->query($query_print);
        $total_print = $pesanan_print->num_rows;
        $total_keseluruhan = 0;
        ?>
        
        <div style="margin-bottom: 20px;">
            <table border="2" cellpadding="6" cellspacing="0" width="100%" style="font-size: 11px; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #f0f0f0;">
                        <th style="text-align: center; padding: 8px; border: 2px solid #000; width: 5%; font-size: 12px; font-weight: bold;">No</th>
                        <th style="text-align: center; padding: 8px; border: 2px solid #000; width: 15%; font-size: 12px; font-weight: bold;">No. Pesanan</th>
                        <th style="text-align: center; padding: 8px; border: 2px solid #000; width: 15%; font-size: 12px; font-weight: bold;">Pelanggan</th>
                        <th style="text-align: center; padding: 8px; border: 2px solid #000; width: 10%; font-size: 12px; font-weight: bold;">Kasir</th>
                        <th style="text-align: center; padding: 8px; border: 2px solid #000; width: 25%; font-size: 12px; font-weight: bold;">Barang</th>
                        <th style="text-align: center; padding: 8px; border: 2px solid #000; width: 10%; font-size: 12px; font-weight: bold;">Items/Qty</th>
                        <th style="text-align: center; padding: 8px; border: 2px solid #000; width: 12%; font-size: 12px; font-weight: bold;">Total (Rp)</th>
                        <th style="text-align: center; padding: 8px; border: 2px solid #000; width: 8%; font-size: 12px; font-weight: bold;">Metode</th>
                        <th style="text-align: center; padding: 8px; border: 2px solid #000; width: 10%; font-size: 12px; font-weight: bold;">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1; 
                    if ($pesanan_print && $pesanan_print->num_rows > 0) {
                        while($row = $pesanan_print->fetch_assoc()): 
                            $total_keseluruhan += $row['total_harga'];
                            $waktu = date('H:i', strtotime($row['created_at']));
                            $tanggal = date('d/m/Y', strtotime($row['created_at']));
                            
                            $nomor_pesanan = htmlspecialchars($row['nomor_pesanan'] ?? '');
                            $nama_pelanggan = htmlspecialchars($row['nama_pelanggan'] ?? 'Tidak diketahui');
                            $nama_kasir = htmlspecialchars($row['nama_kasir'] ?? 'Kasir');
                            $total_harga = number_format($row['total_harga'] ?? 0, 0, ',', '.');
                            $metode = strtoupper($row['metode_pembayaran'] ?? 'tunai');
                            $jumlah_item = $row['jumlah_item'] ?? 0;
                            $total_qty = $row['total_qty'] ?? 0;
                            $daftar_barang = $row['daftar_barang'] ?? '';
                            $daftar_barang_display = strlen($daftar_barang) > 60 ? substr($daftar_barang, 0, 60) . '...' : $daftar_barang;
                    ?>
                    <tr>
                        <td style="text-align: center; padding: 6px; border: 1px solid #000; font-weight: bold;"><?= $no++ ?></td>
                        <td style="padding: 6px; border: 1px solid #000; font-size: 11px;"><?= $nomor_pesanan ?></td>
                        <td style="padding: 6px; border: 1px solid #000; font-size: 11px;"><?= $nama_pelanggan ?></td>
                        <td style="padding: 6px; border: 1px solid #000; font-size: 11px;"><?= $nama_kasir ?></td>
                        <td style="padding: 6px; border: 1px solid #000; font-size: 11px;"><?= $daftar_barang_display ?></td>
                        <td style="text-align: center; padding: 6px; border: 1px solid #000; font-size: 11px;">
                            <?= $jumlah_item ?> item<br>
                            <small><?= $total_qty ?> pcs</small>
                        </td>
                        <td style="text-align: right; padding: 6px; border: 1px solid #000; font-weight: bold; font-size: 11px;">
                            Rp <?= $total_harga ?>
                        </td>
                        <td style="text-align: center; padding: 6px; border: 1px solid #000; font-size: 11px;">
                            <?= $metode ?>
                        </td>
                        <td style="text-align: center; padding: 6px; border: 1px solid #000; font-size: 11px;">
                            <?= $tanggal ?><br><?= $waktu ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot style="background-color: #f0f0f0;">
                    <tr>
                        <td colspan="6" style="text-align: right; padding: 8px; border: 2px solid #000; font-weight: bold; font-size: 13px;">
                            TOTAL PENDAPATAN:
                        </td>
                        <td style="text-align: right; padding: 8px; border: 2px solid #000; font-weight: bold; font-size: 13px;">
                            Rp <?= number_format($total_keseluruhan, 0, ',', '.') ?>
                        </td>
                        <td colspan="2" style="text-align: center; padding: 8px; border: 2px solid #000; font-weight: bold; font-size: 13px;">
                            <?= $total_print ?> PESANAN
                        </td>
                    </tr>
                </tfoot>
                <?php } else { ?>
                <tbody>
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 15px; border: 1px solid #000; font-weight: bold; font-size: 12px;">
                            TIDAK ADA DATA PESANAN
                        </td>
                    </tr>
                </tbody>
                <?php } ?>
            </table>
        </div>

        <!-- Catatan dan Footer -->
        <div style="margin-top: 20px; border-top: 2px solid #000; padding-top: 15px;">
            <div style="float: left; width: 50%; font-size: 10px;">
                <strong style="font-size: 12px;">KETERANGAN:</strong>
                <ul style="margin: 5px 0; padding-left: 15px; font-size: 10px;">
                    <li>Laporan ini dicetak otomatis dari sistem</li>
                    <li>Metode: TUNAI, TRANSFER, QRIS, DEBIT, KREDIT</li>
                    <li>Data valid per <?= date('d F Y H:i:s') ?></li>
                </ul>
            </div>
            <div style="float: right; width: 40%; text-align: center; font-size: 12px;">
                <p style="margin: 30px 0 50px 0; font-weight: bold;">Tangerang, <?= date('d F Y') ?></p>
                <p style="margin-top: 40px;">
                    (_______________________________)<br>
                    <strong>MANAGER PENJUALAN</strong><br>
                    TOKO YAN
                </p>
            </div>
            <div style="clear: both;"></div>
        </div>

        <!-- Footer Bawah -->
        <div style="text-align: center; margin-top: 15px; font-size: 9px; border-top: 1px solid #ccc; padding-top: 8px;">
            <p style="margin: 0; font-weight: bold;">
                DOKUMEN: LAP-PES-<?= date('YmdHis') ?> | HALAMAN: 1/1 | 
                DICETAK OLEH: <?= $_SESSION['username'] ?? 'ADMIN' ?> | TANGGAL CETAK: <?= date('d/m/Y H:i:s') ?>
            </p>
        </div>
    </div>
</div>

<?php include 'footer.php';?>

</div><!-- /#right-panel -->

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
<script src="assets/js/main.js"></script>

<script>
// FUNGSI UTAMA
document.addEventListener('DOMContentLoaded', function() {
    console.log("Script daftar pesanan dimuat...");
    setupEverything();
    
    setTimeout(() => {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) searchInput.focus();
    }, 500);
});

function setupEverything() {
    if (window.location.search.includes('notif=')) {
        setTimeout(function() {
            const url = new URL(window.location);
            url.searchParams.delete('notif');
            url.searchParams.delete('id');
            url.searchParams.delete('t');
            window.history.replaceState({}, '', url);
        }, 3000);
    }
    
    setTimeout(function() {
        const highlightedRows = document.querySelectorAll('.table-success');
        highlightedRows.forEach(row => row.classList.remove('table-success'));
    }, 5000);
    
    setupDeleteButtons();
    setupFilterAndSearch();
    updateCounter();
}

function setupDeleteButtons() {
    document.addEventListener('click', function(e) {
        const deleteBtn = e.target.closest('.btn-hapus');
        if (deleteBtn) {
            e.preventDefault();
            const href = deleteBtn.getAttribute('href');
            const nomor = deleteBtn.getAttribute('data-nomor') || '';
            const pelanggan = deleteBtn.getAttribute('data-pelanggan') || '';
            const confirmMessage = `Hapus pesanan ${nomor} dari ${pelanggan}?`;
            if (confirm(confirmMessage)) window.location.href = href;
        }
    });
}

function setupFilterAndSearch() {
    window.updateCounter = function() {
        const visibleRows = document.querySelectorAll('.pesanan-row:not([style*="display: none"])');
        const countElement = document.getElementById('dataCount');
        if (countElement) countElement.textContent = visibleRows.length;
    }
    
    window.filterByStatus = function(statusFilter) {
        const filterButtons = document.querySelectorAll('.btn-group[aria-label="Filter Pesanan"] .btn');
        filterButtons.forEach(btn => {
            btn.classList.remove('active');
            if (btn.getAttribute('data-filter') === statusFilter) btn.classList.add('active');
        });
        
        document.querySelectorAll('.pesanan-row').forEach(row => {
            const isToday = row.getAttribute('data-is-today') === 'true';
            const isTunai = row.getAttribute('data-is-tunai') === 'true';
            let shouldShow = true;
            
            if (statusFilter === 'all') shouldShow = true;
            else if (statusFilter === 'harian') shouldShow = isToday;
            else if (statusFilter === 'tunai') shouldShow = isTunai;
            else if (statusFilter === 'non-tunai') shouldShow = !isTunai;
            
            row.style.display = shouldShow ? '' : 'none';
        });
        
        updateCounter();
    }
    
    document.querySelectorAll('.btn-group[aria-label="Filter Pesanan"] .btn').forEach(button => {
        button.addEventListener('click', function() {
            filterByStatus(this.getAttribute('data-filter'));
        });
    });
    
    const searchButton = document.getElementById('searchButton');
    const searchInput = document.getElementById('searchInput');
    
    if (searchButton && searchInput) {
        searchButton.addEventListener('click', performSearch);
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') performSearch();
            else {
                clearTimeout(window.searchTimeout);
                window.searchTimeout = setTimeout(() => performSearch(), 500);
            }
        });
    }
    
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert:not(#url-notif)');
        alerts.forEach(alert => {
            if (alert.classList.contains('show')) {
                setTimeout(() => {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                    bsAlert.close();
                }, 5000);
            }
        });
    }, 1000);
}

function performSearch() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
    
    if (searchTerm === '') {
        const activeFilter = document.querySelector('.btn-group[aria-label="Filter Pesanan"] .btn.active');
        if (activeFilter) filterByStatus(activeFilter.getAttribute('data-filter'));
        return;
    }
    
    document.querySelectorAll('.pesanan-row').forEach(row => {
        const nomor = row.getAttribute('data-nomor').toLowerCase();
        const pelanggan = row.getAttribute('data-pelanggan').toLowerCase();
        const kasir = row.getAttribute('data-kasir').toLowerCase();
        const barang = row.getAttribute('data-barang').toLowerCase();
        
        const matchesSearch = nomor.includes(searchTerm) || 
                             pelanggan.includes(searchTerm) || 
                             kasir.includes(searchTerm) ||
                             barang.includes(searchTerm);
        
        row.style.display = matchesSearch ? '' : 'none';
    });
    
    updateCounter();
}

// FUNGSI CETAK - HANYA SATU INI YANG ADA
function printPesanan() {
    // Tampilkan area print pesanan
    const printArea = document.getElementById('printAreaPesanan');
    printArea.style.display = 'block';
    
    // Print area
    window.print();
    
    // Sembunyikan kembali area print
    setTimeout(() => {
        printArea.style.display = 'none';
    }, 100);
}
</script>
</body>
</html>