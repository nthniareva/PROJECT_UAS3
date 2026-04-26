<?php 
session_start();
require 'config/koneksi.php'; 
include 'header.php';

// Ambil parameter filter dari URL
$filter_status = $_GET['filter'] ?? '';
$search = $_GET['search'] ?? '';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;

$page_title = "Master Data Barang";

// Cek jika ada notifikasi dari URL parameter
$notif_message = '';
$notif_type = '';
$notif_barang_id = '';
if (isset($_GET['notif'])) {
    $notif = $_GET['notif'];
    $barang_id = $_GET['id'] ?? '';
    
    switch($notif) {
        case 'tambah':
            $notif_message = 'Barang berhasil ditambahkan! ID: BRG-' . str_pad($barang_id, 4, '0', STR_PAD_LEFT);
            $notif_type = 'success';
            break;
        case 'edit':
            $notif_message = 'Barang berhasil diperbarui! ID: BRG-' . str_pad($barang_id, 4, '0', STR_PAD_LEFT);
            $notif_type = 'success';
            break;
        case 'hapus':
            $notif_message = 'Barang berhasil dihapus!';
            $notif_type = 'success';
            break;
    }
}

// Hitung total barang per status
$total_barang = $koneksi->query("SELECT COUNT(*) as total FROM barang")->fetch_assoc()['total'];
$stok_aman = $koneksi->query("SELECT COUNT(*) as total FROM barang WHERE stok >= 10")->fetch_assoc()['total'];
$stok_menipis = $koneksi->query("SELECT COUNT(*) as total FROM barang WHERE stok BETWEEN 1 AND 9")->fetch_assoc()['total'];
$stok_habis = $koneksi->query("SELECT COUNT(*) as total FROM barang WHERE stok = 0")->fetch_assoc()['total'];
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
                                <li class="active">Barang</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="animated fadeIn">
            <!-- Tampilkan notifikasi dari URL parameter -->
            <?php if ($notif_message): ?>
            <div class="alert alert-<?= $notif_type ?> alert-dismissible fade show" role="alert" style="margin-bottom: 20px;">
                <strong><?= $notif_type == 'success' ? 'Sukses!' : 'Perhatian!' ?></strong> <?= $notif_message ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php endif; ?>
            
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
                    <div class="card" style="cursor: pointer;" onclick="location.href='barang.php'">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-1">
                                    <i class="fa fa-cube"></i>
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
                    <div class="card" style="cursor: pointer;" onclick="location.href='barang.php?filter=aman'">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-2">
                                    <i class="fa fa-check-circle"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><?php echo $stok_aman; ?></div>
                                        <div class="stat-heading">Stok Aman</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card" style="cursor: pointer;" onclick="location.href='barang.php?filter=menipis'">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-3">
                                    <i class="fa fa-exclamation-triangle"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><?php echo $stok_menipis; ?></div>
                                        <div class="stat-heading">Stok Menipis</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="card" style="cursor: pointer;" onclick="location.href='barang.php?filter=habis'">
                        <div class="card-body">
                            <div class="stat-widget-five">
                                <div class="stat-icon dib flat-color-4">
                                    <i class="fa fa-times-circle"></i>
                                </div>
                                <div class="stat-content">
                                    <div class="text-left dib">
                                        <div class="stat-text"><?php echo $stok_habis; ?></div>
                                        <div class="stat-heading">Stok Habis</div>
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
                            <strong class="card-title">Master Data Barang</strong>
                            <a href="tambah_barang.php" class="btn btn-primary btn-sm float-right">
                                <i class="fa fa-plus mr-1"></i> Tambah Barang
                            </a>
                        </div>
                        
                        <!-- Search and Filter Section -->
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <!-- Search Bar -->
                                    <div class="input-group">
                                        <input type="text" 
                                               class="form-control" 
                                               placeholder="Cari nama barang..." 
                                               name="search"
                                               id="searchInput"
                                               value="<?= htmlspecialchars($search) ?>"
                                               autocomplete="off">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button" id="btnSearch">
                                                <i class="fa fa-search mr-1"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 text-right">
                                    <!-- Filter Status -->
                                    <div class="btn-group" role="group" id="filterGroup">
                                        <a href="barang.php<?= $search ? '?search=' . urlencode($search) : '' ?>" 
                                           class="btn btn-outline-primary btn-sm <?= empty($filter_status) ? 'active' : '' ?>">
                                            <i class="fa fa-list mr-1"></i> Semua
                                        </a>
                                        <a href="barang.php?filter=aman<?= $search ? '&search=' . urlencode($search) : '' ?>" 
                                           class="btn btn-outline-primary btn-sm <?= $filter_status == 'aman' ? 'active' : '' ?>">
                                            <i class="fa fa-check-circle mr-1"></i> Stok Aman
                                        </a>
                                        <a href="barang.php?filter=menipis<?= $search ? '&search=' . urlencode($search) : '' ?>" 
                                           class="btn btn-outline-primary btn-sm <?= $filter_status == 'menipis' ? 'active' : '' ?>">
                                            <i class="fa fa-exclamation-triangle mr-1"></i> Stok Menipis
                                        </a>
                                        <a href="barang.php?filter=habis<?= $search ? '&search=' . urlencode($search) : '' ?>" 
                                           class="btn btn-outline-primary btn-sm <?= $filter_status == 'habis' ? 'active' : '' ?>">
                                            <i class="fa fa-times-circle mr-1"></i> Stok Habis
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Table Barang -->
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" id="barangTable">
                                    <thead>
                                        <tr>
                                            <th class="serial">No</th>
                                            <th>Nama Barang</th>
                                            <th>Kategori</th>
                                            <th>Harga</th>
                                            <th class="text-center">Stok</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBody">
                                        <?php
                                        // Query data barang dengan filter
                                        $whereConditions = [];
                                        $queryParams = [];
                                        
                                        // Filter berdasarkan status stok
                                        if ($filter_status == 'aman') {
                                            $whereConditions[] = "stok >= 10";
                                        } elseif ($filter_status == 'menipis') {
                                            $whereConditions[] = "stok BETWEEN 1 AND 9";
                                        } elseif ($filter_status == 'habis') {
                                            $whereConditions[] = "stok = 0";
                                        }
                                        
                                        // Filter berdasarkan search
                                        if (!empty($search)) {
                                            $whereConditions[] = "(nama_barang LIKE ? OR kategori LIKE ?)";
                                            $searchTerm = "%$search%";
                                            $queryParams = [$searchTerm, $searchTerm];
                                        }
                                        
                                        // Query untuk total records
                                        $totalQuery = "SELECT COUNT(*) as total FROM barang";
                                        if (!empty($whereConditions)) {
                                            $totalQuery .= " WHERE " . implode(" AND ", $whereConditions);
                                        }
                                        
                                        if (!empty($queryParams)) {
                                            $stmt_total = $koneksi->prepare($totalQuery);
                                            $types = str_repeat('s', count($queryParams));
                                            $stmt_total->bind_param($types, ...$queryParams);
                                            $stmt_total->execute();
                                            $totalResult = $stmt_total->get_result();
                                        } else {
                                            $totalResult = $koneksi->query($totalQuery);
                                        }
                                        $totalRecords = $totalResult->fetch_assoc()['total'];
                                        
                                        // Query untuk data dengan pagination
                                        $offset = ($page - 1) * $limit;
                                        
                                        $dataQuery = "SELECT * FROM barang";
                                        if (!empty($whereConditions)) {
                                            $dataQuery .= " WHERE " . implode(" AND ", $whereConditions);
                                        }
                                        $dataQuery .= " ORDER BY id_barang DESC LIMIT ?, ?";
                                        
                                        $stmt_data = $koneksi->prepare($dataQuery);
                                        
                                        if (!empty($queryParams)) {
                                            // Jika ada search parameters, tambahkan offset dan limit
                                            $types = str_repeat('s', count($queryParams)) . 'ii';
                                            $params = array_merge($queryParams, [$offset, $limit]);
                                            $stmt_data->bind_param($types, ...$params);
                                        } else {
                                            // Jika tidak ada search parameters
                                            $stmt_data->bind_param('ii', $offset, $limit);
                                        }
                                        
                                        $stmt_data->execute();
                                        $barang = $stmt_data->get_result();
                                        $totalRows = $barang->num_rows;
                                        
                                        $startNumber = ($page - 1) * $limit + 1;
                                        $no = $startNumber;
                                        
                                        while($row = $barang->fetch_assoc()){
                                            // Tentukan status stok
                                            if($row['stok'] >= 10) {
                                                $status = 'Aman';
                                                $badge_class = 'badge-success';
                                                $icon = 'fa-check';
                                            } elseif($row['stok'] >= 1) {
                                                $status = 'Menipis';
                                                $badge_class = 'badge-warning';
                                                $icon = 'fa-exclamation';
                                            } else {
                                                $status = 'Habis';
                                                $badge_class = 'badge-danger';
                                                $icon = 'fa-times';
                                            }
                                        ?>
                                        <tr class="barang-row" 
                                            data-nama="<?= htmlspecialchars($row['nama_barang']) ?>"
                                            data-stok="<?= $row['stok'] ?>"
                                            data-kategori="<?= htmlspecialchars($row['kategori'] ?? '') ?>">
                                            <td class="serial"><?= $no++ ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="mr-3">
                                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" 
                                                             style="width: 40px; height: 40px; font-size: 16px; font-weight: bold;">
                                                            <i class="fa fa-cube"></i>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <strong class="nama-barang"><?= htmlspecialchars($row['nama_barang']) ?></strong>
                                                        <br>
                                                        <small class="text-muted">
                                                            ID: BRG-<?= str_pad($row['id_barang'], 4, '0', STR_PAD_LEFT) ?>
                                                        </small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if($row['kategori']): ?>
                                                <span class="text-dark">
                                                    <i class="fa fa-tag mr-1 text-primary"></i>
                                                    <?= htmlspecialchars($row['kategori']) ?>
                                                </span>
                                                <?php else: ?>
                                                <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div>
                                                    <span class="text-dark">
                                                        <i class="fa fa-money-bill-wave mr-1 text-success"></i>
                                                        Rp <?= number_format($row['harga'],0,',','.') ?>
                                                    </span>
                                                    <br>
                                                    <small class="text-muted">per unit</small>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div>
                                                    <span class="h5 <?= $row['stok'] == 0 ? 'text-danger' : ($row['stok'] < 10 ? 'text-warning' : 'text-success') ?>">
                                                        <?= $row['stok'] ?>
                                                    </span>
                                                    <br>
                                                    <small class="text-muted">unit</small>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge <?= $badge_class ?> p-2">
                                                    <i class="fa <?= $icon ?> mr-1"></i> <?= $status ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button type="button" 
                                                            class="btn btn-info btn-detail" 
                                                            data-toggle="modal" 
                                                            data-target="#detailModal"
                                                            data-id="<?= $row['id_barang'] ?>"
                                                            data-nama="<?= htmlspecialchars($row['nama_barang']) ?>"
                                                            data-kategori="<?= htmlspecialchars($row['kategori'] ?? '') ?>"
                                                            data-harga="<?= $row['harga'] ?>"
                                                            data-stok="<?= $row['stok'] ?>"
                                                            data-tanggal="<?= date('d F Y H:i', strtotime($row['created_at'])) ?>"
                                                            title="Detail Barang">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    <a href="edit_barang.php?id=<?= $row['id_barang'] ?>" 
                                                       class="btn btn-warning btn-edit" 
                                                       title="Edit Barang">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    <a href="hapus_barang.php?id=<?= $row['id_barang'] ?>" 
                                                       class="btn btn-danger btn-delete" 
                                                       onclick="return confirmDelete('<?= htmlspecialchars(addslashes($row['nama_barang'])) ?>')"
                                                       title="Hapus Barang">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                        
                                        <?php if($totalRows == 0): ?>
                                        <tr id="emptyState">
                                            <td colspan="7" class="text-center py-5">
                                                <div class="empty-state">
                                                    <i class="fa fa-cube fa-4x text-muted mb-3"></i>
                                                    <h4 class="text-muted">
                                                        <?php if($search): ?>
                                                        Tidak ditemukan barang dengan nama "<?= htmlspecialchars($search) ?>"
                                                        <?php else: ?>
                                                        Belum Ada Data Barang
                                                        <?php endif; ?>
                                                    </h4>
                                                    <?php if(!$search): ?>
                                                    <p class="text-muted">Mulai dengan menambahkan barang baru</p>
                                                    <a href="tambah_barang.php" class="btn btn-primary mt-2">
                                                        <i class="fa fa-plus mr-1"></i> Tambah Barang Pertama
                                                    </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Bagian yang dirapikan: Counter Data dan Pagination -->
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <!-- Counter Data -->
                                    <div class="d-flex flex-wrap align-items-center mb-3 mb-md-0">
                                        <p class="text-muted mb-0 mr-3">
                                            <i class="fa fa-info-circle mr-1 text-primary"></i>
                                            Menampilkan <strong><span id="dataCount"><?= $totalRows ?></span></strong> dari <strong><?= $totalRecords ?></strong> barang
                                        </p>
                                        
                                        <!-- Tombol Aksi -->
                                        <?php if($totalRows > 0): ?>
                                        <div class="btn-group">
                                            <a href="kategori.php" class="btn btn-outline-primary btn-sm mr-2">
                                                <i class="fa fa-tags mr-1"></i> Kelola Kategori
                                            </a>
                                            <button class="btn btn-outline-secondary btn-sm" onclick="printTable()">
                                                <i class="fa fa-print mr-1"></i> Cetak
                                            </button>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <!-- Pagination -->
                                    <?php if($totalRecords > 0): ?>
                                    <div class="dataTables_paginate paging_simple_numbers float-md-right">
                                        <!-- Show Entries Selector -->
                                        <div class="d-inline-block mr-3 mb-2 mb-md-0">
                                            <label class="d-inline-block mb-0 mr-2">Show</label>
                                            <select class="form-control form-control-sm d-inline-block w-auto" id="limitSelect">
                                                <option value="10" <?= $limit == 10 ? 'selected' : '' ?>>10</option>
                                                <option value="25" <?= $limit == 25 ? 'selected' : '' ?>>25</option>
                                                <option value="50" <?= $limit == 50 ? 'selected' : '' ?>>50</option>
                                                <option value="100" <?= $limit == 100 ? 'selected' : '' ?>>100</option>
                                            </select>
                                            <label class="d-inline-block mb-0 ml-2">entries</label>
                                        </div>
                                        
                                        <!-- Pagination Navigation -->
                                        <div class="d-inline-block">
                                            <ul class="pagination pagination-sm mb-0">
                                                <?php
                                                $totalPages = ceil($totalRecords / $limit);
                                                $maxPagesToShow = 5;
                                                $half = floor($maxPagesToShow / 2);
                                                $startPage = max(1, $page - $half);
                                                $endPage = min($totalPages, $startPage + $maxPagesToShow - 1);
                                                
                                                if ($endPage - $startPage + 1 < $maxPagesToShow) {
                                                    $startPage = max(1, $endPage - $maxPagesToShow + 1);
                                                }
                                                
                                                // Fungsi untuk membuat URL dengan parameter
                                                function buildUrl($pageNum, $currentLimit, $currentFilter, $currentSearch) {
                                                    $params = [];
                                                    if ($pageNum > 1) $params['page'] = $pageNum;
                                                    if ($currentLimit != 10) $params['limit'] = $currentLimit;
                                                    if ($currentFilter) $params['filter'] = $currentFilter;
                                                    if ($currentSearch) $params['search'] = $currentSearch;
                                                    return count($params) > 0 ? '?' . http_build_query($params) : '?';
                                                }
                                                
                                                // Previous button
                                                if ($page > 1) {
                                                    $prev_url = buildUrl($page - 1, $limit, $filter_status, $search);
                                                    echo '<li class="page-item">
                                                            <a class="page-link" href="' . $prev_url . '" aria-label="Previous">
                                                                <span aria-hidden="true">&laquo;</span>
                                                            </a>
                                                        </li>';
                                                } else {
                                                    echo '<li class="page-item disabled">
                                                            <a class="page-link" href="#" aria-label="Previous">
                                                                <span aria-hidden="true">&laquo;</span>
                                                            </a>
                                                        </li>';
                                                }
                                                
                                                // Page numbers
                                                for ($i = $startPage; $i <= $endPage; $i++) {
                                                    $page_url = buildUrl($i, $limit, $filter_status, $search);
                                                    
                                                    if ($i == $page) {
                                                        echo '<li class="page-item active"><a class="page-link" href="' . $page_url . '">' . $i . '</a></li>';
                                                    } else {
                                                        echo '<li class="page-item"><a class="page-link" href="' . $page_url . '">' . $i . '</a></li>';
                                                    }
                                                }
                                                
                                                // Next button
                                                if ($page < $totalPages) {
                                                    $next_url = buildUrl($page + 1, $limit, $filter_status, $search);
                                                    echo '<li class="page-item">
                                                            <a class="page-link" href="' . $next_url . '" aria-label="Next">
                                                                <span aria-hidden="true">&raquo;</span>
                                                            </a>
                                                        </li>';
                                                } else {
                                                    echo '<li class="page-item disabled">
                                                            <a class="page-link" href="#" aria-label="Next">
                                                                <span aria-hidden="true">&raquo;</span>
                                                            </a>
                                                        </li>';
                                                }
                                                ?>
                                            </ul>
                                        </div>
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

    <!-- Modal Detail Barang -->
    <div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailModalLabel"><i class="fa fa-info-circle mr-2"></i> Detail Barang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <div class="card bg-light" style="border: none;">
                                <div class="card-body py-5">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto" 
                                         style="width: 120px; height: 120px; font-size: 48px;">
                                        <i class="fa fa-cube"></i>
                                    </div>
                                    <h5 class="mt-3" id="modalNama">-</h5>
                                    <p class="text-muted" id="modalId">ID: -</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="30%" class="bg-light">Nama Barang</th>
                                    <td id="detailNama">-</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">ID Barang</th>
                                    <td id="detailId">-</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Kategori</th>
                                    <td id="detailKategori">-</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Harga</th>
                                    <td id="detailHarga">-</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Stok</th>
                                    <td id="detailStok">-</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Status Stok</th>
                                    <td id="detailStatus">-</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">Terakhir Diupdate</th>
                                    <td id="detailTanggal">-</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <a href="#" id="btnEditModal" class="btn btn-primary">
                        <i class="fa fa-edit mr-1"></i> Edit Barang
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
function confirmDelete(namaBarang) {
    return confirm(`Apakah Anda yakin ingin menghapus barang:\n\n"${namaBarang}"\n\nData yang sudah dihapus tidak dapat dikembalikan!`);
}

// Fungsi cetak tabel
function printTable() {
    var printWindow = window.open('', '_blank');
    printWindow.document.write('<html><head><title>Daftar Barang</title>');
    printWindow.document.write('<style>');
    printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
    printWindow.document.write('h1 { text-align: center; color: #4e73df; }');
    printWindow.document.write('table { width: 100%; border-collapse: collapse; margin-top: 20px; }');
    printWindow.document.write('th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }');
    printWindow.document.write('th { background-color: #f8f9fc; }');
    printWindow.document.write('.badge { padding: 5px 10px; border-radius: 5px; color: white; }');
    printWindow.document.write('.badge-success { background-color: #1cc88a; }');
    printWindow.document.write('.badge-warning { background-color: #f6c23e; }');
    printWindow.document.write('.badge-danger { background-color: #e74a3b; }');
    printWindow.document.write('</style>');
    printWindow.document.write('</head><body>');
    
    printWindow.document.write('<h1>DAFTAR BARANG</h1>');
    printWindow.document.write('<p>Tanggal: ' + new Date().toLocaleDateString('id-ID') + '</p>');
    printWindow.document.write('<p>Total: <?php echo $totalRows; ?> barang</p>');
    
    // Clone tabel untuk print
    var table = document.getElementById('barangTable').cloneNode(true);
    
    // Hapus kolom aksi
    var rows = table.getElementsByTagName('tr');
    for (var i = 0; i < rows.length; i++) {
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

// ===== SEARCH FUNCTION =====
function performSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchTerm = searchInput.value.trim();
    
    if (!searchTerm.trim()) {
        // Jika search kosong, kembalikan ke URL awal
        window.location.href = 'barang.php';
        return;
    }
    
    // Buat URL baru dengan parameter search
    const url = new URL(window.location.href);
    url.searchParams.set('search', searchTerm);
    url.searchParams.set('page', '1'); // Reset ke page 1 saat search baru
    
    // Navigate ke URL baru
    window.location.href = url.toString();
}

// ===== MAIN JAVASCRIPT =====
document.addEventListener('DOMContentLoaded', function() {
    console.log("🚀 Barang system initialized...");
    
    // Hapus parameter notifikasi dari URL setelah 5 detik
    setTimeout(function() {
        if (window.location.search.includes('notif=')) {
            history.replaceState({}, document.title, window.location.pathname);
        }
    }, 5000);
    
    // ===== LIMIT SELECT FUNCTION =====
    const limitSelect = document.getElementById('limitSelect');
    if (limitSelect) {
        limitSelect.addEventListener('change', function() {
            const selectedLimit = this.value;
            const url = new URL(window.location.href);
            
            // Update limit parameter
            url.searchParams.set('limit', selectedLimit);
            
            // Reset to page 1 when changing limit
            url.searchParams.set('page', '1');
            
            // Navigate to new URL
            window.location.href = url.toString();
        });
    }
    
    // ===== MODAL DETAIL FUNCTION =====
    document.querySelectorAll('.btn-detail').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');
            const kategori = this.getAttribute('data-kategori');
            const harga = this.getAttribute('data-harga');
            const stok = this.getAttribute('data-stok');
            const tanggal = this.getAttribute('data-tanggal');
            
            // Set modal title and ID
            document.getElementById('modalNama').textContent = nama || '-';
            document.getElementById('modalId').textContent = 'ID: BRG-' + String(id).padStart(4, '0');
            
            // Set detail data
            document.getElementById('detailNama').textContent = nama || '-';
            document.getElementById('detailId').textContent = 'BRG-' + String(id).padStart(4, '0');
            document.getElementById('detailKategori').textContent = kategori || '-';
            
            // Format harga
            const hargaNumber = parseFloat(harga);
            if (!isNaN(hargaNumber)) {
                document.getElementById('detailHarga').textContent = 'Rp ' + hargaNumber.toLocaleString('id-ID');
            } else {
                document.getElementById('detailHarga').textContent = '-';
            }
            
            document.getElementById('detailStok').textContent = stok + ' unit';
            document.getElementById('detailTanggal').textContent = tanggal || '-';
            
            // Determine stock status
            let statusText, badgeClass, iconClass;
            const stokInt = parseInt(stok) || 0;
            
            if (stokInt >= 10) {
                statusText = 'Aman';
                badgeClass = 'badge-success';
                iconClass = 'fa-check';
            } else if (stokInt >= 1) {
                statusText = 'Menipis';
                badgeClass = 'badge-warning';
                iconClass = 'fa-exclamation';
            } else {
                statusText = 'Habis';
                badgeClass = 'badge-danger';
                iconClass = 'fa-times';
            }
            
            document.getElementById('detailStatus').innerHTML = `
                <span class="badge ${badgeClass} p-2">
                    <i class="fa ${iconClass} mr-1"></i> ${statusText}
                </span>
            `;
            
            // Set edit button link
            document.getElementById('btnEditModal').href = 'edit_barang.php?id=' + id;
        });
    });
    
    // Initialize tooltips
    if (typeof $ !== 'undefined') {
        $(function () {
            $('[title]').tooltip();
        });
    }
    
    // ===== SEARCH INPUT HANDLER - FINAL VERSION =====
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        let searchTimeout;
        let isSearching = false;
        
        // 1. FOKUS OTOMATIS JIKA ADA TEXT DI SEARCHBAR (TANPA SELECT/BLOK)
        if (searchInput.value.trim().length > 0) {
            // Jika sudah ada text di searchbar, fokuskan TANPA select
            setTimeout(() => {
                searchInput.focus();
                // TIDAK pakai select() agar tidak diblok
                const len = searchInput.value.length;
                searchInput.setSelectionRange(len, len); // Cursor di akhir
            }, 100);
        }
        
        // 2. Search button click
        const searchButton = document.getElementById('btnSearch');
        if (searchButton) {
            searchButton.addEventListener('click', function() {
                performSearch();
                // Setelah search, tetap fokus ke input jika masih ada text (TANPA SELECT)
                if (searchInput.value.trim().length > 0) {
                    setTimeout(() => {
                        searchInput.focus();
                        // TIDAK pakai select() agar tidak diblok
                        const len = searchInput.value.length;
                        searchInput.setSelectionRange(len, len); // Cursor di akhir
                    }, 100);
                }
            });
        }
        
        // 3. Enter key untuk search
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
                // Setelah search, tetap fokus ke input jika masih ada text (TANPA SELECT)
                if (searchInput.value.trim().length > 0) {
                    setTimeout(() => {
                        searchInput.focus();
                        // TIDAK pakai select() agar tidak diblok
                        const len = searchInput.value.length;
                        searchInput.setSelectionRange(len, len); // Cursor di akhir
                    }, 100);
                }
            }
        });
        
        // 4. Real-time search dengan delay
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            
            const searchTerm = this.value.trim();
            
            // Cek jika text dihapus semua
            if (searchTerm.length === 0) {
                // Hanya refresh jika sebelumnya ada search di URL
                if (search.length > 0) {
                    window.location.href = 'barang.php';
                }
                // Jika text habis, biarkan cursor keluar dari fokus
                return;
            }
            
            // Jika ada text, pastikan cursor tetap berkedip (TANPA BLOK TEXT)
            if (!isSearching && document.activeElement !== searchInput) {
                searchInput.focus();
                // Set cursor di akhir text (TANPA select seluruh text)
                const len = searchInput.value.length;
                searchInput.setSelectionRange(len, len); // Cursor di akhir saja
            }
            
            // Delay untuk real-time search (minimal 1 karakter)
            searchTimeout = setTimeout(() => {
                if (searchTerm.length >= 1 && !isSearching) {
                    isSearching = true;
                    performSearch();
                    // Reset flag setelah search selesai
                    setTimeout(() => {
                        isSearching = false;
                    }, 500);
                }
            }, 500); // Delay 500ms untuk real-time search
        });
        
        // 5. Handle ketika searchbar kehilangan fokus
        searchInput.addEventListener('blur', function() {
            const searchTerm = this.value.trim();
            
            // Jika masih ada text, fokuskan kembali setelah delay kecil (TANPA BLOK)
            if (searchTerm.length > 0) {
                setTimeout(() => {
                    if (document.activeElement !== searchInput) {
                        searchInput.focus();
                        // Set cursor di akhir text (TANPA select seluruh text)
                        const len = searchInput.value.length;
                        searchInput.setSelectionRange(len, len); // Cursor di akhir saja
                    }
                }, 50);
            }
        });
        
        // 6. Jika sudah ada search term di URL, fokuskan TANPA SELECT/BLOK
        if (search.length > 0) {
            setTimeout(() => {
                searchInput.focus();
                // TIDAK pakai select() agar tidak diblok
                const len = searchInput.value.length;
                searchInput.setSelectionRange(len, len); // Cursor di akhir
            }, 200);
        }
        
        // 7. Pastikan cursor tidak diblok saat user mengklik untuk edit
        searchInput.addEventListener('click', function() {
            // Biarkan user klik sendiri untuk memposisikan cursor
            // Tidak ada select otomatis
        });
        
        // 8. Handle ketika user mengetik atau menghapus per karakter
        searchInput.addEventListener('keydown', function(e) {
            // Biarkan user bebas mengedit tanpa gangguan
            // Tidak ada select otomatis saat user mengetik
        });
    }
    
    console.log("✅ Barang system ready!");
});
</script>