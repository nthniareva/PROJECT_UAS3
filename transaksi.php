<?php
require 'config/koneksi.php';
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

include 'header.php';

// Ambil data transaksi dengan join pelanggan
$query = $koneksi->query("
    SELECT t.*, p.nama_pelanggan 
    FROM transaksi t 
    LEFT JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan 
    ORDER BY t.tanggal DESC, t.id_transaksi DESC
");
$transaksis = $query->fetch_all(MYSQLI_ASSOC);

// Hitung total transaksi
$total_transaksi = count($transaksis);
$total_pendapatan = 0;
foreach($transaksis as $t) {
    $total_pendapatan += $t['total'];
}
?>

<!-- Main Content -->
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa fa-history mr-2"></i>Data Transaksi
        </h1>
        <a href="tambah_transaksi.php" class="btn btn-primary">
            <i class="fa fa-plus mr-1"></i> Transaksi Baru
        </a>
    </div>

    <!-- Statistik Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Transaksi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_transaksi; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Pendapatan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fa fa-money fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaksi Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fa fa-list mr-1"></i> Daftar Transaksi
            </h6>
        </div>
        <div class="card-body">
            <?php if(empty($transaksis)): ?>
            <div class="text-center py-5">
                <i class="fa fa-shopping-cart fa-4x text-gray-300 mb-3"></i>
                <h5 class="text-gray-500">Belum ada transaksi</h5>
                <p class="text-gray-500 mb-4">Mulai dengan membuat transaksi baru</p>
                <a href="tambah_transaksi.php" class="btn btn-primary">
                    <i class="fa fa-plus mr-1"></i> Buat Transaksi Pertama
                </a>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th width="50">#</th>
                            <th>ID Transaksi</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach($transaksis as $transaksi): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <strong>#TRX-<?php echo str_pad($transaksi['id_transaksi'], 5, '0', STR_PAD_LEFT); ?></strong>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($transaksi['tanggal'])); ?></td>
                            <td>
                                <?php if($transaksi['nama_pelanggan']): ?>
                                <?php echo htmlspecialchars($transaksi['nama_pelanggan']); ?>
                                <?php else: ?>
                                <span class="text-muted">Tanpa nama</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-success p-2">
                                    Rp <?php echo number_format($transaksi['total'], 0, ',', '.'); ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="detail_transaksi.php?id=<?php echo $transaksi['id_transaksi']; ?>" 
                                       class="btn btn-sm btn-info" title="Detail">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    <a href="cetak_transaksi.php?id=<?php echo $transaksi['id_transaksi']; ?>" 
                                       class="btn btn-sm btn-warning" title="Cetak" target="_blank">
                                        <i class="fa fa-print"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<!-- DataTables -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        "language": {
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "zeroRecords": "Tidak ada data ditemukan",
            "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
            "infoEmpty": "Tidak ada data tersedia",
            "infoFiltered": "(disaring dari _MAX_ total data)",
            "search": "Cari:",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Berikutnya",
                "previous": "Sebelumnya"
            }
        },
        "order": [[0, "desc"]]
    });
});
</script>