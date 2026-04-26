<?php
ob_start();
session_start();
require 'config/koneksi.php';

$page_title = "Kategori Barang";

// ====================================================
// HANDLE DELETE ACTION - SEBELUM OUTPUT APAPUN
// ====================================================

if(isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['kategori'])) {
    $kategori = $koneksi->real_escape_string($_GET['kategori']);
    
    // **FINAL SOLUTION: HAPUS SEMUA BARANG DENGAN KATEGORI INI**
    $delete_all = $koneksi->query("DELETE FROM barang WHERE kategori = '$kategori'");
    
    if($delete_all) {
        $_SESSION['success'] = 'Kategori "' . $kategori . '" berhasil dihapus dari sistem.';
    } else {
        $_SESSION['error'] = 'Gagal menghapus kategori: ' . $koneksi->error;
    }
    
    header("Location: kategori.php");
    exit();
}

// ====================================================
// SEKARANG BARU OUTPUT HTML
// ====================================================

include 'header.php';

// Ambil semua kategori unik dari tabel barang
$query = $koneksi->query("SELECT DISTINCT kategori FROM barang WHERE kategori != '' AND kategori IS NOT NULL ORDER BY kategori");
$kategories = $query->fetch_all(MYSQLI_ASSOC);

// Hitung jumlah barang per kategori dan ambil data barang
$kategori_counts = [];
$kategori_barang_data = []; // Array untuk menyimpan data barang per kategori

// Hitung kategori dengan sedikit barang (kurang dari 5)
$kategori_sedikit = 0;

foreach($kategories as $kat) {
    $kategori = $kat['kategori'];
    
    // Hitung jumlah barang
    $count_query = $koneksi->query("SELECT COUNT(*) as count FROM barang WHERE kategori = '$kategori'");
    $count_result = $count_query->fetch_assoc();
    $jumlah = $count_result['count'];
    $kategori_counts[$kategori] = $jumlah;
    
    // Hitung kategori dengan sedikit barang
    if($jumlah > 0 && $jumlah < 5) {
        $kategori_sedikit++;
    }
    
    // Ambil data barang untuk kategori ini (MAX 10 untuk efisiensi)
    $barang_query = $koneksi->query("SELECT nama_barang, stok, harga FROM barang WHERE kategori = '$kategori' ORDER BY nama_barang LIMIT 10");
    $barang_data = $barang_query->fetch_all(MYSQLI_ASSOC);
    $kategori_barang_data[$kategori] = $barang_data;
}

// Hitung total barang
$total_barang_query = $koneksi->query("SELECT COUNT(*) as total FROM barang");
$total_barang_result = $total_barang_query->fetch_assoc();
$total_barang = $total_barang_result['total'];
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
                                <li class="active">Kategori</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="animated fadeIn">
            <!-- Tampilkan pesan sukses/error dari session -->
            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
                <strong>Sukses!</strong> <?= $_SESSION['success'] ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php unset($_SESSION['success']); endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
                <strong>Kesalahan!</strong> <?= $_SESSION['error'] ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php unset($_SESSION['error']); endif; ?>

            <!-- Statistik Cards -->
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="card" style="cursor: pointer;">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-1">
                                    <i class="fa fa-tags"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><?php echo count($kategories); ?></div>
                                        <div class="stat-heading">Total Kategori</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="card" style="cursor: pointer;" onclick="location.href='barang.php'">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-2">
                                    <i class="fa fa-cubes"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><?php echo $total_barang; ?></div>
                                        <div class="stat-heading">Total Barang</div>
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
                                    <i class="fa fa-bar-chart"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text">
                                            <?php 
                                            if(count($kategories) > 0) {
                                                $avg = $total_barang / count($kategories);
                                                echo number_format($avg, 1);
                                            } else {
                                                echo "0";
                                            }
                                            ?>
                                        </div>
                                        <div class="stat-heading">Rata-rata per Kategori</div>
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
                                    <i class="fa fa-exclamation-triangle"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><?php echo $kategori_sedikit; ?></div>
                                        <div class="stat-heading">Sedikit Barang</div>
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
                        <div class="card-header">
                            <strong class="card-title">Master Data Kategori</strong>
                            <a href="tambah_kategori.php" class="btn btn-primary btn-sm float-right">
                                <i class="fa fa-plus mr-1"></i> Tambah Kategori
                            </a>
                        </div>
                        
                        <!-- Search and Filter Section -->
                        <div class="card-body">
                            <?php if (isset($_SESSION['info'])): ?>
                            <div class="alert alert-info alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
                                <strong>Informasi!</strong> <?= $_SESSION['info'] ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <?php unset($_SESSION['info']); endif; ?>

                            <!-- Table Kategori -->
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="serial">#</th>
                                            <th>Nama Kategori</th>
                                            <th class="text-center">Jumlah Barang</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBody">
                                        <?php if(empty($kategories)): ?>
                                        <tr id="emptyState">
                                            <td colspan="4" class="text-center py-5">
                                                <div class="empty-state">
                                                    <i class="fa fa-tags fa-4x text-muted mb-3"></i>
                                                    <h4 class="text-muted">Belum Ada Data Kategori</h4>
                                                    <p class="text-muted">Mulai dengan menambahkan kategori baru</p>
                                                    <a href="tambah_kategori.php" class="btn btn-primary mt-2">
                                                        <i class="fa fa-plus mr-1"></i> Tambah Kategori Pertama
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php else: ?>
                                            <?php $no = 1; ?>
                                            <?php foreach($kategories as $kategori): ?>
                                            <?php 
                                            $nama_kategori = $kategori['kategori'];
                                            $jumlah_barang = isset($kategori_counts[$nama_kategori]) ? $kategori_counts[$nama_kategori] : 0;
                                            $barang_data = isset($kategori_barang_data[$nama_kategori]) ? $kategori_barang_data[$nama_kategori] : [];
                                            ?>
                                            <tr>
                                                <td class="serial"><?= $no++ ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="mr-3">
                                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" 
                                                                 style="width: 40px; height: 40px; font-size: 16px; font-weight: bold;">
                                                                <?= strtoupper(substr($nama_kategori, 0, 1)) ?>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <strong><?php echo htmlspecialchars($nama_kategori); ?></strong>
                                                            <br>
                                                            <small class="text-muted">
                                                                Kode: <?php echo strtoupper(substr($nama_kategori, 0, 3)); ?>
                                                                <?php if($jumlah_barang > 0 && $jumlah_barang < 5): ?>
                                                                <span class="badge badge-warning ml-1">Sedikit</span>
                                                                <?php endif; ?>
                                                            </small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div>
                                                        <span class="h5 <?= $jumlah_barang == 0 ? 'text-danger' : ($jumlah_barang < 5 ? 'text-warning' : 'text-success') ?>">
                                                            <?= $jumlah_barang ?>
                                                        </span>
                                                        <br>
                                                        <small class="text-muted">barang</small>
                                                    </div>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <button type="button" 
                                                                class="btn btn-info btn-detail-kategori" 
                                                                data-toggle="modal" 
                                                                data-target="#detailKategoriModal"
                                                                data-kategori="<?= htmlspecialchars($nama_kategori) ?>"
                                                                data-jumlah="<?= $jumlah_barang ?>"
                                                                data-barang='<?= json_encode($barang_data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>'
                                                                title="Lihat Barang">
                                                            <i class="fa fa-eye"></i>
                                                        </button>
                                                        <a href="edit_kategori.php?kategori=<?php echo urlencode($nama_kategori); ?>" 
                                                           class="btn btn-warning" 
                                                           title="Edit Kategori">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <a href="kategori.php?action=delete&kategori=<?php echo urlencode($nama_kategori); ?>" 
                                                           class="btn btn-danger" 
                                                           onclick="return confirmDelete('<?php echo addslashes($nama_kategori); ?>')"
                                                           title="Hapus Kategori & Semua Barang">
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Counter Data -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <p class="text-muted mb-0">
                                            <i class="fa fa-info-circle mr-1 text-primary"></i>
                                            Menampilkan <strong><span id="dataCount"><?= count($kategories) ?></span></strong> data kategori
                                            <?php if($kategori_sedikit > 0): ?>
                                            &nbsp;&nbsp;|&nbsp;&nbsp;
                                            <i class="fa fa-exclamation-triangle mr-1 text-warning"></i>
                                            <strong><?= $kategori_sedikit ?></strong> kategori dengan sedikit barang
                                            <?php endif; ?>
                                        </p>
                                        <div>
                                            <?php if(count($kategories) > 0): ?>
                                            <a href="barang.php" class="btn btn-outline-primary btn-sm mr-2">
                                                <i class="fa fa-archive mr-1"></i> Lihat Semua Barang
                                            </a>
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

    <!-- Modal Detail Kategori -->
    <div class="modal fade" id="detailKategoriModal" tabindex="-1" role="dialog" aria-labelledby="detailKategoriModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailKategoriModalLabel">
                        <i class="fa fa-tags mr-2"></i> Daftar Barang
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="d-flex align-items-center">
                                <div class="mr-3">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" 
                                         style="width: 60px; height: 60px; font-size: 24px; font-weight: bold;" id="modalKategoriIcon">
                                    </div>
                                </div>
                                <div>
                                    <h4 class="mb-0" id="modalKategoriNama">-</h4>
                                    <p class="text-muted mb-0">
                                        Total: <span id="modalJumlahBarang" class="font-weight-bold">0</span> barang
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Barang</th>
                                    <th class="text-center">Stok</th>
                                    <th class="text-center">Harga</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody id="modalBarangList">
                                <!-- Daftar barang akan diisi oleh JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <a href="#" id="btnLihatSemuaBarang" class="btn btn-primary">
                        <i class="fa fa-external-link-alt mr-1"></i> Lihat Semua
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
// Fungsi konfirmasi hapus kategori
function confirmDelete(kategori) {
    return confirm('HAPUS KATEGORI\n\nApakah Anda yakin ingin menghapus kategori:\n\n"' + kategori + '"?\n\nSEMUA barang dalam kategori ini akan dihapus permanen!\n\nData tidak dapat dikembalikan.');
}

document.addEventListener('DOMContentLoaded', function() {
    console.log("🚀 Kategori system initialized...");
    
    // Hapus parameter notifikasi dari URL setelah 5 detik
    setTimeout(function() {
        if (window.location.search.includes('notif=')) {
            history.replaceState({}, document.title, window.location.pathname);
        }
    }, 5000);
    
    // Event listener untuk tombol detail kategori
    document.querySelectorAll('.btn-detail-kategori').forEach(button => {
        button.addEventListener('click', function() {
            const kategori = this.getAttribute('data-kategori');
            const jumlah = this.getAttribute('data-jumlah');
            const barangData = JSON.parse(this.getAttribute('data-barang') || '[]');
            
            // Set data modal
            document.getElementById('modalKategoriNama').textContent = kategori;
            document.getElementById('modalJumlahBarang').textContent = jumlah;
            
            // Set icon kategori (huruf pertama)
            const iconElement = document.getElementById('modalKategoriIcon');
            iconElement.textContent = kategori.charAt(0).toUpperCase();
            
            // Isi daftar barang
            const barangListElement = document.getElementById('modalBarangList');
            barangListElement.innerHTML = '';
            
            if (barangData.length === 0) {
                barangListElement.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="fa fa-box-open fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">Tidak ada barang dalam kategori ini</p>
                        </td>
                    </tr>
                `;
            } else {
                barangData.forEach((barang, index) => {
                    // Tentukan status stok
                    let statusText, badgeClass;
                    const stok = parseInt(barang.stok) || 0;
                    
                    if (stok >= 10) {
                        statusText = 'Aman';
                        badgeClass = 'badge-success';
                    } else if (stok >= 5) {
                        statusText = 'Menipis';
                        badgeClass = 'badge-warning';
                    } else {
                        statusText = 'Habis';
                        badgeClass = 'badge-danger';
                    }
                    
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${index + 1}</td>
                        <td>
                            <strong>${barang.nama_barang}</strong>
                        </td>
                        <td class="text-center">
                            <span class="h5 ${stok < 5 ? 'text-danger' : (stok < 10 ? 'text-warning' : 'text-success')}">
                                ${stok}
                            </span>
                        </td>
                        <td class="text-center">
                            Rp ${parseInt(barang.harga || 0).toLocaleString('id-ID')}
                        </td>
                        <td class="text-center">
                            <span class="badge ${badgeClass} p-2">${statusText}</span>
                        </td>
                    `;
                    barangListElement.appendChild(row);
                });
            }
            
            // Set link untuk lihat semua barang
            document.getElementById('btnLihatSemuaBarang').href = `barang.php?kategori=${encodeURIComponent(kategori)}`;
        });
    });
    
    // Initialize tooltips
    if (typeof $ !== 'undefined') {
        $(function () {
            $('[title]').tooltip();
        });
    }
    
    console.log("✅ Kategori system ready!");
});
</script>