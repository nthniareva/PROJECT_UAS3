<?php
session_start();
require 'config/koneksi.php';
include 'header.php';

$page_title = "Master Data Pelanggan";

// Cek jika ada notifikasi dari URL parameter (untuk hapus, edit, tambah)
$notif_message = '';
$notif_type = '';
$notif_pelanggan_id = '';
if (isset($_GET['notif'])) {
    $notif = $_GET['notif'];
    $pelanggan_id = $_GET['id'] ?? '';
    
    switch($notif) {
        case 'tambah':
            $notif_message = 'Pelanggan berhasil ditambahkan! ID: PLG-' . str_pad($pelanggan_id, 4, '0', STR_PAD_LEFT);
            $notif_type = 'success';
            $notif_pelanggan_id = 'PLG-' . str_pad($pelanggan_id, 4, '0', STR_PAD_LEFT);
            break;
        case 'edit':
            $notif_message = 'Pelanggan berhasil diperbarui! ID: PLG-' . str_pad($pelanggan_id, 4, '0', STR_PAD_LEFT);
            $notif_type = 'success';
            $notif_pelanggan_id = 'PLG-' . str_pad($pelanggan_id, 4, '0', STR_PAD_LEFT);
            break;
        case 'hapus':
            $notif_message = 'Pelanggan berhasil dihapus!';
            $notif_type = 'success';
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
?>

<!-- SIDEBAR -->
<?php include 'sidebar.php'; ?>

    <div class="breadcrumbs">
        <div class="breadcrumbs-inner">
            <div class="row m-0">
                <div class="col-sm-4">
                    <div class="page-header float-left">
                        <div class="page-title">
                            <h1>Master Data</h1>
                        </div>
                    </div>
                </div>
                <div class="col-sm-8">
                    <div class="page-header float-right">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="dashboard.php">Dashboard</a></li>
                                <li><a href="#">Master</a></li>
                                <li class="active">Pelanggan</li>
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
                    <div class="card" style="cursor: pointer;" onclick="location.href='pelanggan.php'">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-1">
                                    <i class="fa fa-users"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text">
                                            <?php 
                                            $total = $koneksi->query("SELECT COUNT(*) as total FROM pelanggan")->fetch_assoc()['total'];
                                            echo $total;
                                            ?>
                                        </div>
                                        <div class="stat-heading">Total Pelanggan</div>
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
                                    <i class="fa fa-user-plus"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text">
                                            <?php 
                                            $baru = $koneksi->query("SELECT COUNT(*) as total FROM pelanggan WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())")->fetch_assoc()['total'];
                                            echo $baru;
                                            ?>
                                        </div>
                                        <div class="stat-heading">Baru Bulan Ini</div>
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
                                    <i class="fa fa-envelope"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text">
                                            <?php 
                                            $email = $koneksi->query("SELECT COUNT(*) as total FROM pelanggan WHERE email IS NOT NULL AND email != ''")->fetch_assoc()['total'];
                                            echo $email;
                                            ?>
                                        </div>
                                        <div class="stat-heading">Punya Email</div>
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
                                    <i class="fa fa-shopping-cart"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text">
                                            <?php 
                                            $aktif = $koneksi->query("SELECT COUNT(DISTINCT nama_pelanggan) as total FROM pesanan WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetch_assoc()['total'];
                                            echo $aktif;
                                            ?>
                                        </div>
                                        <div class="stat-heading">Aktif 30 Hari</div>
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
                                <strong class="card-title">Master Data Pelanggan</strong>
                            </div>
                            <div>
                                <a href="tambah_pelanggan.php" class="btn btn-primary">
                                    <i class="fa fa-plus mr-1"></i> Tambah Pelanggan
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
                                               placeholder="Cari nama pelanggan..." 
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
                                        <div class="btn-group flex-wrap" role="group" aria-label="Filter Status Pelanggan">
                                            <button type="button" class="btn btn-outline-primary mb-1 active" data-filter="all">
                                                <i class="fa fa-list mr-1"></i> Semua
                                            </button>
                                            <button type="button" class="btn btn-outline-primary mb-1" data-filter="email">
                                                <i class="fa fa-envelope mr-1"></i> Punya Email
                                            </button>
                                            <button type="button" class="btn btn-outline-primary mb-1" data-filter="baru">
                                                <i class="fa fa-star mr-1"></i> Baru
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Table Pelanggan -->
                            <div class="table-responsive">
                                <table class="table table-striped" id="pelangganTable">
                                    <thead>
                                        <tr>
                                            <th width="50">No</th>
                                            <th>Nama Pelanggan</th>
                                            <th>Telepon</th>
                                            <th>Email</th>
                                            <th>Alamat</th>
                                            <th class="text-center">Tanggal Daftar</th>
                                            <th class="text-center" width="120">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBody">
                                        <?php
                                        // Query data pelanggan
                                        $query = "SELECT *, 
                                                 (DATE(created_at) = CURDATE()) as is_new,
                                                 (email IS NOT NULL AND email != '') as has_email
                                                 FROM pelanggan 
                                                 ORDER BY created_at DESC";
                                        $pelanggan = $koneksi->query($query);
                                        $totalRows = $pelanggan->num_rows;
                                        
                                        $no = 1;
                                        while($row = $pelanggan->fetch_assoc()){
                                            // Hitung total pesanan pelanggan
                                            $query_pesanan = "SELECT COUNT(DISTINCT p.id_pesanan) as total_pesanan, SUM(p.total_harga) as total_belanja, SUM(dp.qty) as total_item FROM pesanan p LEFT JOIN detail_pesanan dp ON p.id_pesanan = dp.id_pesanan WHERE p.nama_pelanggan = '" . $koneksi->real_escape_string($row['nama_pelanggan']) . "'";
                                            $pesanan_result = $koneksi->query($query_pesanan);
                                            $pesanan_data = $pesanan_result->fetch_assoc();
                                            $total_pesanan = $pesanan_data['total_pesanan'] ?? 0;
                                            $total_belanja = $pesanan_data['total_belanja'] ?? 0;
                                            $total_item = $pesanan_data['total_item'] ?? 0;
                                            
                                            // Ambil status dari query SQL yang sudah dihitung
                                            $is_new = $row['is_new'] == 1;
                                            $has_email = $row['has_email'] == 1;
                                            
                                            // Cek apakah ini pelanggan yang baru ditambah/diedit
                                            $highlight_class = '';
                                            if ($notif_pelanggan_id && $row['id_pelanggan'] == $notif_pelanggan_id) {
                                                $highlight_class = 'table-success';
                                            }
                                        ?>
                                        <tr class="pelanggan-row <?php echo $highlight_class; ?>" 
                                            data-nama="<?= htmlspecialchars($row['nama_pelanggan']) ?>"
                                            data-telepon="<?= htmlspecialchars($row['telepon'] ?? '') ?>"
                                            data-email="<?= htmlspecialchars($row['email'] ?? '') ?>"
                                            data-has-email="<?= $has_email ? 'true' : 'false' ?>"
                                            data-is-new="<?= $is_new ? 'true' : 'false' ?>"
                                            data-id="<?= $row['id_pelanggan'] ?>">
                                            <td class="text-center"><?= $no++ ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="mr-3">
                                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                                             style="width: 36px; height: 36px; font-size: 18px; font-weight: bold;">
                                                            <?= strtoupper(substr($row['nama_pelanggan'], 0, 1)) ?>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold"><?= htmlspecialchars($row['nama_pelanggan']) ?></div>
                                                        <small class="text-muted">
                                                            <i class="fa fa-shopping-cart mr-1"></i>
                                                            <?= $total_pesanan ?> pesanan 
                                                            <?php if($total_item > 0): ?>
                                                                <span class="badge badge-info ml-1" title="Total Item"><?= $total_item ?> item</span>
                                                            <?php endif; ?>
                                                            <?php if($is_new): ?>
                                                                <span class="badge badge-success ml-2">BARU</span>
                                                                <?php endif; ?>
                                                            </small>
                                                        </div>
                                                    </div>
                                                </td>
                                            <td>
                                                <?php if($row['telepon']): ?>
                                                <span class="text-dark">
                                                    <?= htmlspecialchars($row['telepon']) ?>
                                                </span>
                                                <?php else: ?>
                                                <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($row['email']): ?>
                                                <span class="text-dark">
                                                    <?= htmlspecialchars($row['email']) ?>
                                                </span>
                                                <?php else: ?>
                                                <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($row['alamat']): ?>
                                                <span class="text-dark">
                                                    <?= htmlspecialchars(mb_strimwidth($row['alamat'], 0, 40, '...')) ?>
                                                </span>
                                                <?php else: ?>
                                                <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="font-weight-bold"><?= date('d/m/Y', strtotime($row['created_at'])) ?></div>
                                                <small class="text-muted"><?= date('H:i', strtotime($row['created_at'])) ?></small>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <button type="button" 
                                                            class="btn btn-sm btn-info btn-detail" data-toggle="modal" data-target="#detailModal"
                                                            data-id="<?= $row['id_pelanggan'] ?>"
                                                            data-nama="<?= htmlspecialchars($row['nama_pelanggan']) ?>"
                                                            data-telepon="<?= htmlspecialchars($row['telepon'] ?? '') ?>"
                                                            data-email="<?= htmlspecialchars($row['email'] ?? '') ?>"
                                                            data-alamat="<?= htmlspecialchars($row['alamat'] ?? '') ?>"
                                                            data-tanggal="<?= date('d F Y H:i', strtotime($row['created_at'])) ?>"
                                                            data-pesanan="<?= $total_pesanan ?>"
                                                            data-belanja="<?= $total_belanja ?>"
                                                            data-item="<?= $total_item ?>" title="Detail">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    <a href="edit_pelanggan.php?id=<?= $row['id_pelanggan'] ?>" 
                                                       class="btn btn-sm btn-warning" 
                                                       title="Edit">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <a href="hapus_pelanggan.php?id=<?= $row['id_pelanggan'] ?>" 
                                                       class="btn btn-sm btn-danger" 
                                                       onclick="return confirmDelete('<?= htmlspecialchars(addslashes($row['nama_pelanggan'])) ?>')"
                                                       title="Hapus">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                        
                                        <?php if($totalRows == 0): ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <div class="empty-state">
                                                    <i class="fa fa-users fa-4x text-muted mb-3"></i>
                                                    <h4 class="text-muted">Belum Ada Data Pelanggan</h4>
                                                    <p class="text-muted">Mulai dengan menambahkan pelanggan baru</p>
                                                    <a href="tambah_pelanggan.php" class="btn btn-primary mt-2">
                                                        <i class="fa fa-plus mr-1"></i> Tambah Pelanggan Pertama
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Counter Data -->
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <p class="text-muted mb-0">
                                            <i class="fa fa-info-circle mr-1 text-primary"></i>
                                            Menampilkan <strong><span id="dataCount"><?= $totalRows ?></span></strong> data pelanggan
                                        </p>
                                        <div>
                                            <?php if($totalRows > 0): ?>
                                            <!-- <a href="laporan_pelanggan.php" class="btn btn-outline-primary btn-sm mr-2">
                                                <i class="fa fa-chart-bar mr-1"></i> Laporan Pelanggan
                                            </a> -->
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

    <!-- Modal Detail Pelanggan -->
    <div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailModalLabel">Detail Pelanggan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-12 text-center">
                            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" 
                                 style="width: 80px; height: 80px; margin-bottom: 15px; font-size: 32px; font-weight: bold;"
                                 id="avatarModal">
                                <!-- Avatar akan diisi dengan JavaScript -->
                            </div>
                            <h5 id="modalNama">-</h5>
                            <p class="text-muted" id="modalId">ID: -</p>
                        </div>
                    </div>
                    
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%" class="bg-light">Nama Pelanggan</th>
                            <td id="detailNama">-</td>
                        </tr>
                        <tr>
                            <th class="bg-light">ID Pelanggan</th>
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
                            <th class="bg-light">Total Pesanan</th>
                            <td id="detailPesanan">-</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Total Belanja</th>
                            <td id="detailBelanja">-</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Tanggal Daftar</th>
                            <td id="detailTanggal">-</td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <a href="#" id="btnEditModal" class="btn btn-primary">
                        <i class="fa fa-edit mr-1"></i> Edit Pelanggan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="clearfix"></div>

    <!-- INCLUDE FOOTER -->
    <?php include 'footer.php'; ?>

</div><!-- /#right-panel -->

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
<script src="assets/js/main.js"></script>

<script>
// Fungsi konfirmasi hapus
function confirmDelete(namaPelanggan) {
    return confirm(`Apakah Anda yakin ingin menghapus pelanggan:\n\n"${namaPelanggan}"\n\nData yang sudah dihapus tidak dapat dikembalikan!`);
}

// Fungsi cetak tabel
function printTable() {
    var printWindow = window.open('', '_blank');
    printWindow.document.write('<html><head><title>Daftar Pelanggan</title>');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
    printWindow.document.write('h1 { text-align: center; color: #4e73df; }');
    printWindow.document.write('table { width: 100%; border-collapse: collapse; margin-top: 20px; }');
    printWindow.document.write('th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }');
    printWindow.document.write('th { background-color: #f8f9fc; }');
    printWindow.document.write('</style>');
    printWindow.document.write('</head><body>');
    
    printWindow.document.write('<h1>DAFTAR PELANGGAN</h1>');
    printWindow.document.write('<p>Tanggal: ' + new Date().toLocaleDateString('id-ID') + '</p>');
    printWindow.document.write('<p>Total: <?= $totalRows ?> pelanggan</p>');
    
    // Clone tabel untuk print
    var table = document.getElementById('pelangganTable').cloneNode(true);
    
    // Hapus kolom aksi
    var rows = table.getElementsByTagName('tr');
    for (var i = 0; i <rows.length; i++) {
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

// Tunggu sampai DOM siap
document.addEventListener('DOMContentLoaded', function() {
    console.log("Script pelanggan dimuat...");
    
    // Hapus parameter notifikasi dari URL tanpa reload
    if (window.location.search.includes('notif=')) {
        const url = new URL(window.location);
        url.searchParams.delete('notif');
        url.searchParams.delete('id');
        window.history.replaceState({}, '', url);
    }
    
    // Hilangkan highlight row setelah 5 detik
    setTimeout(function() {
        const highlightedRows = document.querySelectorAll('.table-success');
        highlightedRows.forEach(row => {
            row.classList.remove('table-success');
        });
    }, 5000);
    
    // Fungsi untuk update counter
    function updateCounter() {
        const visibleRows = document.querySelectorAll('.pelanggan-row:not([style*="display: none"])');
        const countElement = document.getElementById('dataCount');
        if (countElement) {
            countElement.textContent = visibleRows.length;
        }
    }
    
    // Fungsi filter berdasarkan status
    function filterByStatus(statusFilter) {
        console.log("Filter aktif:", statusFilter);
        
        const filterButtons = document.querySelectorAll('.btn-group[aria-label="Filter Status Pelanggan"] .btn');
        filterButtons.forEach(btn => {
            btn.classList.remove('active');
            if (btn.getAttribute('data-filter') === statusFilter) {
                btn.classList.add('active');
            }
        });
        
        let countVisible = 0;
        
        document.querySelectorAll('.pelanggan-row').forEach(row => {
            const hasEmail = row.getAttribute('data-has-email') === 'true';
            const isNew = row.getAttribute('data-is-new') === 'true';
            
            let shouldShow = true;
            
            if (statusFilter === 'all') {
                shouldShow = true;
            } else if (statusFilter === 'email') {
                shouldShow = hasEmail;
            } else if (statusFilter === 'baru') {
                shouldShow = isNew;
            }
            
            if (shouldShow) {
                row.style.display = '';
                countVisible++;
            } else {
                row.style.display = 'none';
            }
        });
        
        console.log(`Tampil: ${countVisible}`);
        updateCounter();
    }
    
    // Fungsi search
    function performSearch() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
        
        if (searchTerm === '') {
            const activeFilter = document.querySelector('.btn-group[aria-label="Filter Status Pelanggan"] .btn.active').getAttribute('data-filter');
            filterByStatus(activeFilter);
            return;
        }
        
        let countVisible = 0;
        
        document.querySelectorAll('.pelanggan-row').forEach(row => {
            const namaElement = row.querySelector('.font-weight-bold');
            const namaPelanggan = namaElement ? namaElement.textContent.toLowerCase() : '';
            const telepon = row.getAttribute('data-telepon') || '';
            const email = row.getAttribute('data-email') || '';
            
            const matchesSearch = namaPelanggan.includes(searchTerm) || 
                                 telepon.toLowerCase().includes(searchTerm) || 
                                 email.toLowerCase().includes(searchTerm);
            
            if (matchesSearch) {
                row.style.display = '';
                countVisible++;
            } else {
                row.style.display = 'none';
            }
        });
        
        updateCounter();
    }
    
    // Event Listeners untuk filter buttons
    document.querySelectorAll('.btn-group[aria-label="Filter Status Pelanggan"] .btn').forEach(button => {
        button.addEventListener('click', function() {
            const filterType = this.getAttribute('data-filter');
            filterByStatus(filterType);
        });
    });
    
    // Search button click
    document.getElementById('searchButton').addEventListener('click', function() {
        performSearch();
    });
    
    // Search input keyup (real-time)
    document.getElementById('searchInput').addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            performSearch();
        } else {
            clearTimeout(window.searchTimeout);
            window.searchTimeout = setTimeout(() => {
                performSearch();
            }, 500);
        }
    });
    
    // Modal detail
    document.querySelectorAll('.btn-detail').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');
            const telepon = this.getAttribute('data-telepon');
            const email = this.getAttribute('data-email');
            const alamat = this.getAttribute('data-alamat');
            const tanggal = this.getAttribute('data-tanggal');
            const pesanan = this.getAttribute('data-pesanan');
            const belanja = this.getAttribute('data-belanja');
            const item = this.getAttribute('data-item');
            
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
            const detailPesanan = document.getElementById('detailPesanan');
            const detailBelanja = document.getElementById('detailBelanja');
            const btnEditModal = document.getElementById('btnEditModal');
            
            if (modalNama) modalNama.textContent = nama || '-';
            if (modalId) {
                const idNumber = id.replace('PLG-', '');
                modalId.textContent = 'ID: PLG-' + idNumber.padStart(4, '0');
            }
            if (detailNama) detailNama.textContent = nama || '-';
            if (detailId) {
                const idNumber = id.replace('PLG-', '');
                detailId.textContent = 'PLG-' + idNumber.padStart(4, '0');
            }
            if (detailTelepon) detailTelepon.textContent = telepon || '-';
            if (detailEmail) detailEmail.textContent = email || '-';
            if (detailAlamat) detailAlamat.textContent = alamat || '-';
            if (detailTanggal) detailTanggal.textContent = tanggal || '-';
            if (detailPesanan) detailPesanan.textContent = pesanan + ' pesanan (' + item + ' item)';
            if (detailBelanja) {
                const belanjaNumber = parseFloat(belanja) || 0;
                detailBelanja.textContent = 'Rp ' + belanjaNumber.toLocaleString('id-ID');
            }
            if (btnEditModal) btnEditModal.href = 'edit_pelanggan.php?id=' + id;
        });
    });
    
    // Initialize tooltips
    if (typeof $ !== 'undefined') {
        $(function () {
            $('[title]').tooltip();
        });
    }
    
    // Auto hide alerts after 5 seconds
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            setTimeout(() => {
                bsAlert.close();
            }, 5000);
        });
    }, 5000);
    
    // Inisialisasi awal
    updateCounter();
});
</script>
</body>
</html>