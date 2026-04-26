<?php
ob_start();
session_start();
require 'config/koneksi.php';
include 'header.php';

$page_title = "Edit Pesanan";

// Cek apakah ada ID pesanan yang dikirim
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = 'ID Pesanan tidak valid!';
    header('Location: output_pesanan.php');
    exit();
}

$id_pesanan = $_GET['id'];

// Ambil data pesanan berdasarkan ID
$query = "SELECT * FROM pesanan WHERE id_pesanan = ?";
$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id_pesanan);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = 'Pesanan tidak ditemukan!';
    header('Location: output_pesanan.php');
    exit();
}

$pesanan = $result->fetch_assoc();
$stmt->close();

// PERBAIKAN: Ambil detail pesanan sesuai struktur yang benar
$detail_query = "SELECT dp.*, b.kategori 
                 FROM detail_pesanan dp 
                 LEFT JOIN barang b ON dp.id_barang = b.id_barang 
                 WHERE dp.id_pesanan = ? ORDER BY dp.id";
$detail_stmt = $koneksi->prepare($detail_query);
$detail_stmt->bind_param("i", $id_pesanan);
$detail_stmt->execute();
$detail_result = $detail_stmt->get_result();
$detail_items = [];

while ($row = $detail_result->fetch_assoc()) {
    // PERBAIKAN: Sesuaikan dengan nama kolom yang benar
    $row['harga'] = isset($row['harga_satuan']) ? $row['harga_satuan'] : 0;
    $row['total_harga'] = isset($row['subtotal']) ? $row['subtotal'] : 0;
    $detail_items[] = $row;
}
$detail_stmt->close();

// Ambil daftar barang untuk dropdown
$barang_query = "SELECT id_barang, kode_barang, nama_barang, stok, harga, kategori
                 FROM barang 
                 WHERE stok > 0 
                 ORDER BY nama_barang ASC";
$barang_result = $koneksi->query($barang_query);
$daftar_barang = [];
while ($row = $barang_result->fetch_assoc()) {
    $daftar_barang[] = $row;
}

// Proses form update jika ada POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $koneksi->begin_transaction();
        
        // Data dari form
        $nama_pelanggan = trim($_POST['namaPelanggan']);
        $telepon_pelanggan = trim($_POST['teleponPelanggan'] ?? '');
        $email_pelanggan = trim($_POST['emailPelanggan'] ?? '');
        $alamat_pelanggan = trim($_POST['alamatPelanggan'] ?? '');
        $nama_kasir = trim($_POST['namaKasir']);
        $metode_pembayaran = $_POST['metodePembayaran'];
        $uang_diterima = $_POST['uangDiterima'] ?? 0;
        $catatan = trim($_POST['catatanPesanan'] ?? '');
        $total_harga = 0;
        
        // Validasi input
        if (empty($nama_pelanggan) || empty($nama_kasir)) {
            throw new Exception('Nama pelanggan dan kasir wajib diisi!');
        }
        
        // PERBAIKAN: Update data pesanan dengan kolom update_at (bukan updated_at)
        $update_query = "UPDATE pesanan SET 
                        nama_pelanggan = ?,
                        nama_kasir = ?,
                        metode_pembayaran = ?,
                        kembalian = ?,
                        catatan = ?,
                        total_harga = ?,
                        update_at = NOW()
                        WHERE id_pesanan = ?";
        
        $update_stmt = $koneksi->prepare($update_query);
        $update_stmt->bind_param(
            "sssddsi",
            $nama_pelanggan,
            $nama_kasir,
            $metode_pembayaran,
            $uang_diterima,
            $catatan,
            $total_harga,
            $id_pesanan
        );
        
        if (!$update_stmt->execute()) {
            throw new Exception('Gagal memperbarui data pesanan! ' . $koneksi->error);
        }
        
        // Update data pelanggan jika ada
        $check_pelanggan_query = "SELECT id_pelanggan FROM pelanggan WHERE nama_pelanggan = ?";
        $check_stmt = $koneksi->prepare($check_pelanggan_query);
        $check_stmt->bind_param("s", $nama_pelanggan);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            // Update pelanggan yang sudah ada
            // PERBAIKAN: Hapus updated_at karena tidak ada di tabel pelanggan
            $update_pelanggan_query = "UPDATE pelanggan SET 
                                      telepon = ?,
                                      email = ?,
                                      alamat = ?
                                      WHERE nama_pelanggan = ?";
            $update_pel_stmt = $koneksi->prepare($update_pelanggan_query);
            $update_pel_stmt->bind_param("ssss", $telepon_pelanggan, $email_pelanggan, $alamat_pelanggan, $nama_pelanggan);
            if (!$update_pel_stmt->execute()) {
                throw new Exception('Gagal memperbarui data pelanggan! ' . $koneksi->error);
            }
        } else {
            // Insert pelanggan baru
            // PERBAIKAN: Hapus created_at karena tidak ada di tabel pelanggan
            $insert_pelanggan_query = "INSERT INTO pelanggan 
                                      (nama_pelanggan, telepon, email, alamat) 
                                      VALUES (?, ?, ?, ?)";
            $insert_pel_stmt = $koneksi->prepare($insert_pelanggan_query);
            $insert_pel_stmt->bind_param("ssss", $nama_pelanggan, $telepon_pelanggan, $email_pelanggan, $alamat_pelanggan);
            if (!$insert_pel_stmt->execute()) {
                throw new Exception('Gagal menambahkan pelanggan baru! ' . $koneksi->error);
            }
        }
        
        // Hapus detail pesanan lama
        $delete_detail_query = "DELETE FROM detail_pesanan WHERE id_pesanan = ?";
        $delete_stmt = $koneksi->prepare($delete_detail_query);
        $delete_stmt->bind_param("i", $id_pesanan);
        
        if (!$delete_stmt->execute()) {
            throw new Exception('Gagal menghapus detail pesanan lama! ' . $koneksi->error);
        }
        
        // Tambahkan detail pesanan baru (jika ada)
        if (isset($_POST['barang_id']) && is_array($_POST['barang_id'])) {
            $barang_ids = $_POST['barang_id'];
            $qtys = $_POST['qty'];
            $hargas = $_POST['harga'];
            
            foreach ($barang_ids as $index => $barang_id) {
                if (!empty($barang_id) && isset($qtys[$index]) && $qtys[$index] > 0) {
                    // Ambil data barang dari database
                    $barang_query = "SELECT nama_barang, harga FROM barang WHERE id_barang = ?";
                    $barang_stmt = $koneksi->prepare($barang_query);
                    $barang_stmt->bind_param("i", $barang_id);
                    $barang_stmt->execute();
                    $barang_result = $barang_stmt->get_result();
                    
                    if ($barang_result->num_rows > 0) {
                        $barang = $barang_result->fetch_assoc();
                        $qty = intval($qtys[$index]);
                        $harga = floatval($hargas[$index]);
                        $subtotal = $harga * $qty;
                        
                        // PERBAIKAN: Insert detail pesanan dengan nama kolom yang benar
                        $insert_detail_query = "INSERT INTO detail_pesanan 
                            (id_pesanan, id_barang, nama_barang, harga_satuan, qty, subtotal) 
                            VALUES (?, ?, ?, ?, ?, ?)";
                        
                        $insert_stmt = $koneksi->prepare($insert_detail_query);
                        $insert_stmt->bind_param(
                            "iisidd",
                            $id_pesanan,
                            $barang_id,
                            $barang['nama_barang'],
                            $harga,
                            $qty,
                            $subtotal
                        );
                        
                        if (!$insert_stmt->execute()) {
                            throw new Exception('Gagal menambahkan detail pesanan! ' . $koneksi->error);
                        }
                        
                        $total_harga += $subtotal;
                        $insert_stmt->close();
                    }
                    $barang_stmt->close();
                }
            }
        }
        
        // Update total harga di tabel pesanan
        $update_total_query = "UPDATE pesanan SET total_harga = ? WHERE id_pesanan = ?";
        $update_total_stmt = $koneksi->prepare($update_total_query);
        $update_total_stmt->bind_param("di", $total_harga, $id_pesanan);
        
        if (!$update_total_stmt->execute()) {
            throw new Exception('Gagal memperbarui total harga! ' . $koneksi->error);
        }
        
        $koneksi->commit();
        header('Location: output_pesanan.php?notif=edit&id=' . urlencode($pesanan['nomor_pesanan']));
        exit();
        
    } catch (Exception $e) {
        $koneksi->rollback();
        $_SESSION['error'] = $e->getMessage();
        header('Location: edit_pesanan.php?id=' . $id_pesanan);
        exit();
    }
}

// Ambil data pelanggan untuk form
$pelanggan_data = ['telepon' => '', 'email' => '', 'alamat' => ''];
if (!empty($pesanan['nama_pelanggan'])) {
    $pel_query = "SELECT telepon, email, alamat FROM pelanggan WHERE nama_pelanggan = ? LIMIT 1";
    $pel_stmt = $koneksi->prepare($pel_query);
    $pel_stmt->bind_param("s", $pesanan['nama_pelanggan']);
    $pel_stmt->execute();
    $pel_result = $pel_stmt->get_result();
    if ($pel_row = $pel_result->fetch_assoc()) {
        $pelanggan_data = $pel_row;
    }
    $pel_stmt->close();
}
?>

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
                            <li><a href="output_pesanan.php">Transaksi</a></li>
                            <li class="active">Edit Pesanan</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <strong class="card-title">
                                <i class="fa fa-edit mr-2"></i>Edit Pesanan
                            </strong>
                            <p class="mb-0 small text-muted">No. Pesanan: <strong class="text-primary"><?= $pesanan['nomor_pesanan'] ?></strong></p>
                        </div>
                        <div>
                            <a href="output_pesanan.php" class="btn btn-outline-secondary btn-sm">
                                <i class="fa fa-arrow-left mr-1"></i> Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <!-- Notifikasi -->
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-check-circle fa-2x mr-3"></i>
                                    <div>
                                        <h5 class="alert-heading mb-1">Sukses!</h5>
                                        <p class="mb-0"><?= $_SESSION['success'] ?></p>
                                    </div>
                                </div>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>

                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-exclamation-circle fa-2x mr-3"></i>
                                    <div>
                                        <h5 class="alert-heading mb-1">Kesalahan!</h5>
                                        <p class="mb-0"><?= $_SESSION['error'] ?></p>
                                    </div>
                                </div>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>
                        
                        <form id="formEditPesanan" method="POST" action="">
                            <input type="hidden" name="total_nilai" id="total_nilai" value="<?= $pesanan['total_harga'] ?>">
                            
                            <div class="row">
                                <!-- Data Transaksi & Pelanggan -->
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-header">
                                            <strong><i class="fa fa-user"></i> Data Transaksi</strong>
                                        </div>
                                        <div class="card-body card-block">
                                            <div class="form-group">
                                                <label for="namaKasir" class="form-control-label">Nama Kasir <span class="text-danger">*</span></label>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text bg-light">
                                                            <i class="fa fa-user"></i>
                                                        </span>
                                                    </div>
                                                    <input type="text" id="namaKasir" name="namaKasir"
                                                           class="form-control"
                                                           value="<?= htmlspecialchars($pesanan['nama_kasir']) ?>" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-control-label">Nomor Pesanan</label>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text bg-light">
                                                            <i class="fa fa-hashtag"></i>
                                                        </span>
                                                    </div>
                                                    <input type="text" class="form-control"
                                                           value="<?= htmlspecialchars($pesanan['nomor_pesanan']) ?>" readonly>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-control-label">Tanggal Pesanan</label>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text bg-light">
                                                            <i class="fa fa-calendar"></i>
                                                        </span>
                                                    </div>
                                                    <input type="text" class="form-control"
                                                           value="<?= date('d/m/Y H:i', strtotime($pesanan['created_at'])) ?>" readonly>
                                                </div>
                                            </div>

                                            <hr class="my-3">
                                            <h6 class="mb-2"><i class="fa fa-users"></i> Data Pelanggan</h6>

                                            <div class="form-group">
                                                <label for="namaPelanggan" class="form-control-label">Nama Pelanggan <span class="text-danger">*</span></label>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text bg-light">
                                                            <i class="fa fa-user"></i>
                                                        </span>
                                                    </div>
                                                    <input type="text" id="namaPelanggan" name="namaPelanggan"
                                                           class="form-control"
                                                           value="<?= htmlspecialchars($pesanan['nama_pelanggan']) ?>" required>
                                                </div>
                                            </div>

                                            <div class="row form-group">
                                                <div class="col-md-6">
                                                    <label for="teleponPelanggan" class="form-control-label">Telepon</label>
                                                    <div class="input-group input-group-sm">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-light">
                                                                <i class="fa fa-phone"></i>
                                                            </span>
                                                        </div>
                                                        <input type="text" id="teleponPelanggan" name="teleponPelanggan"
                                                               class="form-control"
                                                               value="<?= htmlspecialchars($pelanggan_data['telepon']) ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="emailPelanggan" class="form-control-label">Email</label>
                                                    <div class="input-group input-group-sm">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-light">
                                                                <i class="fa fa-envelope"></i>
                                                            </span>
                                                        </div>
                                                        <input type="email" id="emailPelanggan" name="emailPelanggan"
                                                               class="form-control"
                                                               value="<?= htmlspecialchars($pelanggan_data['email']) ?>">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="alamatPelanggan" class="form-control-label">Alamat</label>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text bg-light align-items-start pt-2">
                                                            <i class="fa fa-map-marker"></i>
                                                        </span>
                                                    </div>
                                                    <textarea id="alamatPelanggan" name="alamatPelanggan"
                                                              rows="2" class="form-control"><?= htmlspecialchars($pelanggan_data['alamat']) ?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Daftar Barang -->
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between align-items-center py-2">
                                            <strong class="mb-0"><i class="fa fa-shopping-cart"></i> Daftar Barang</strong>
                                            <button type="button" class="btn btn-primary btn-sm" id="btnTambahBarang">
                                                <i class="fa fa-plus"></i> Tambah Barang
                                            </button>
                                        </div>
                                        <div class="card-body p-2">
                                            <div class="table-responsive mb-2" style="max-height: 220px; overflow-y:auto;">
                                                <table class="table table-bordered table-sm table-hover mb-0">
                                                    <thead class="thead-dark">
                                                        <tr>
                                                            <th width="40%">Nama Barang</th>
                                                            <th width="15%" class="text-center">Harga</th>
                                                            <th width="15%" class="text-center">Qty</th>
                                                            <th width="20%" class="text-center">Subtotal</th>
                                                            <th width="10%" class="text-center">Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="keranjangBody">
                                                        <?php if (!empty($detail_items)): ?>
                                                            <?php foreach ($detail_items as $index => $item): 
                                                                // PERBAIKAN: Sesuaikan dengan struktur yang benar
                                                                $harga = isset($item['harga_satuan']) ? $item['harga_satuan'] : 0;
                                                                $subtotal = isset($item['subtotal']) ? $item['subtotal'] : 0;
                                                                $qty = isset($item['qty']) ? $item['qty'] : 1;
                                                                $nama_barang = isset($item['nama_barang']) ? $item['nama_barang'] : '';
                                                                $kategori = isset($item['kategori']) ? $item['kategori'] : '';
                                                                $id_barang = isset($item['id_barang']) ? $item['id_barang'] : 0;
                                                            ?>
                                                            <tr class="barang-row" data-index="<?= $index ?>">
                                                                <td>
                                                                    <strong class="small"><?= htmlspecialchars($nama_barang) ?></strong>
                                                                    <?php if (!empty($kategori)): ?>
                                                                        <br><small class="text-muted"><?= htmlspecialchars($kategori) ?></small>
                                                                    <?php endif; ?>
                                                                    <input type="hidden" name="barang_id[]" value="<?= $id_barang ?>">
                                                                    <input type="hidden" name="nama_barang[]" value="<?= htmlspecialchars($nama_barang) ?>">
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="text" 
                                                                           class="form-control form-control-sm text-center harga-item"
                                                                           value="Rp <?= number_format($harga, 0, ',', '.') ?>"
                                                                           readonly
                                                                           data-harga="<?= $harga ?>"
                                                                           style="border: none; background: transparent; font-weight: bold; color: #4e73df;">
                                                                    <input type="hidden" name="harga[]" value="<?= $harga ?>">
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="number" 
                                                                           class="form-control form-control-sm text-center qty-item"
                                                                           name="qty[]" 
                                                                           value="<?= $qty ?>" 
                                                                           min="1" 
                                                                           data-index="<?= $index ?>"
                                                                           style="width: 70px; margin: 0 auto;">
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="text" 
                                                                           class="form-control form-control-sm text-center subtotal-item"
                                                                           value="Rp <?= number_format($subtotal, 0, ',', '.') ?>"
                                                                           readonly
                                                                           data-subtotal="<?= $subtotal ?>"
                                                                           style="border: none; background: transparent; font-weight: bold; color: #1cc88a;">
                                                                    <input type="hidden" name="total_harga[]" value="<?= $subtotal ?>">
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <button type="button" class="btn btn-danger btn-sm btn-hapus-item">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            <?php endforeach; ?>
                                                        <?php else: ?>
                                                            <tr id="emptyCart">
                                                                <td colspan="5" class="text-center py-3">
                                                                    <i class="fa fa-shopping-cart fa-lg text-muted mb-1"></i>
                                                                    <p class="text-muted mb-0 small">Belum ada barang di keranjang</p>
                                                                </td>
                                                            </tr>
                                                        <?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="bg-light p-2 mb-2 rounded border">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group mb-0">
                                                            <label class="form-control-label small mb-0">Total Item</label>
                                                            <div class="input-group input-group-sm">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text bg-white">
                                                                        <i class="fa fa-hashtag text-muted"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="text" class="form-control form-control-sm bg-white"
                                                                       id="totalBarang" value="<?= count($detail_items) ?> item" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group mb-0">
                                                            <label class="form-control-label small mb-0">Total Qty</label>
                                                            <div class="input-group input-group-sm">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text bg-white">
                                                                        <i class="fa fa-sort-numeric-up text-muted"></i>
                                                                    </span>
                                                                </div>
                                                                <?php
                                                                $total_qty = 0;
                                                                foreach ($detail_items as $item) {
                                                                    $total_qty += isset($item['qty']) ? $item['qty'] : 0;
                                                                }
                                                                ?>
                                                                <input type="text" class="form-control form-control-sm bg-white"
                                                                       id="totalQty" value="<?= $total_qty ?>" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group mb-0">
                                                            <label class="form-control-label small mb-0">Total Harga</label>
                                                            <div class="input-group input-group-sm">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text bg-white">
                                                                        <i class="fa fa-coins text-muted"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="text" class="form-control form-control-sm bg-white font-weight-bold text-primary"
                                                                       id="totalHarga" value="Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?>" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Pembayaran -->
                                    <div class="card mt-3">
                                        <div class="card-header">
                                            <strong><i class="fa fa-credit-card"></i> Pembayaran</strong>
                                        </div>
                                        <div class="card-body card-block p-3">
                                            <div class="row form-group">
                                                <div class="col-md-6">
                                                    <label for="metodePembayaran" class="form-control-label small">
                                                        Metode Pembayaran <span class="text-danger">*</span>
                                                    </label>
                                                    <div class="input-group input-group-sm">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-light">
                                                                <i class="fa fa-credit-card"></i>
                                                            </span>
                                                        </div>
                                                        <select class="form-control" id="metodePembayaran" name="metodePembayaran" required>
                                                            <option value="tunai" <?= $pesanan['metode_pembayaran'] == 'tunai' ? 'selected' : '' ?>>Tunai</option>
                                                            <option value="transfer" <?= $pesanan['metode_pembayaran'] == 'transfer' ? 'selected' : '' ?>>Transfer</option>
                                                            <option value="qris" <?= $pesanan['metode_pembayaran'] == 'qris' ? 'selected' : '' ?>>QRIS</option>
                                                            <option value="debit" <?= $pesanan['metode_pembayaran'] == 'debit' ? 'selected' : '' ?>>Kartu Debit</option>
                                                            <option value="kredit" <?= $pesanan['metode_pembayaran'] == 'kredit' ? 'selected' : '' ?>>Kartu Kredit</option>
                                                            <option value="cod" <?= $pesanan['metode_pembayaran'] == 'cod' ? 'selected' : '' ?>>COD</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <label for="uangDiterima" class="form-control-label small">
                                                        Uang Diterima
                                                    </label>
                                                    <div class="input-group input-group-sm">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-light">
                                                                <i class="fa fa-money"></i>
                                                            </span>
                                                        </div>
                                                        <input type="number" class="form-control" id="uangDiterima"
                                                               name="uangDiterima" 
                                                               value="<?= $pesanan['kembalian'] ?>" 
                                                               min="0">
                                                        <small class="form-text text-muted small">Untuk non-tunai, isi 0</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="catatanPesanan" class="form-control-label small">Catatan Pesanan</label>
                                                <div class="input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text bg-light align-items-start pt-2">
                                                            <i class="fa fa-sticky-note"></i>
                                                        </span>
                                                    </div>
                                                    <textarea class="form-control" id="catatanPesanan"
                                                              name="catatanPesanan" rows="1"><?= htmlspecialchars($pesanan['catatan'] ?? '') ?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Action -->
                            <div class="row mt-4">
                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <button type="button" class="btn btn-secondary btn-sm" onclick="window.history.back()">
                                                <i class="fa fa-times mr-1"></i> Batal
                                            </button>
                                        </div>
                                        <div>
                                            <button type="submit" class="btn btn-success">
                                                <i class="fa fa-save mr-1"></i> Simpan Perubahan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pilih Barang -->
<div class="modal fade" id="modalBarang" tabindex="-1" role="dialog" aria-labelledby="modalBarangLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalBarangLabel">
                    <i class="fa fa-plus"></i> Pilih Barang
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-2">
                <div class="input-group input-group-sm mb-2">
                    <input type="text" class="form-control form-control-sm" id="searchBarang"
                           placeholder="Cari nama barang...">
                    <div class="input-group-append">
                        <button class="btn btn-primary btn-sm" type="button" id="btnSearchBarang">
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </div>

                <div class="table-responsive" style="max-height: 350px; overflow-y:auto;">
                    <table class="table table-bordered table-sm table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th width="50%">Nama Barang</th>
                                <th width="20%" class="text-center">Harga</th>
                                <th width="15%" class="text-center">Stok</th>
                                <th width="15%" class="text-center">Qty</th>
                            </tr>
                        </thead>
                        <tbody id="modalBarangBody">
                            <?php foreach ($daftar_barang as $barang): 
                                $stok_class = $barang['stok'] > 10 ? 'badge-success' : 'badge-warning';
                            ?>
                            <tr class="barang-modal-row"
                                data-id="<?= $barang['id_barang'] ?>"
                                data-nama="<?= htmlspecialchars($barang['nama_barang']) ?>"
                                data-harga="<?= $barang['harga'] ?>"
                                data-stok="<?= $barang['stok'] ?>"
                                data-kategori="<?= htmlspecialchars($barang['kategori'] ?? '') ?>">
                                <td>
                                    <strong class="small"><?= htmlspecialchars($barang['nama_barang']) ?></strong>
                                    <?php if (!empty($barang['kategori'])): ?>
                                        <br><small class="text-muted"><?= htmlspecialchars($barang['kategori']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center font-weight-bold text-primary small">Rp <?= number_format($barang['harga'], 0, ',', '.') ?></td>
                                <td class="text-center">
                                    <span class="badge <?= $stok_class ?>"><?= $barang['stok'] ?></span>
                                </td>
                                <td class="text-center">
                                    <input type="number"
                                           class="form-control form-control-sm text-center qty-modal-input"
                                           value="1" min="1" max="<?= $barang['stok'] ?>"
                                           style="width:60px;display:inline-block;">
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary btn-sm" id="btnTambahDariModal">Tambah ke Keranjang</button>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
<script>
$(document).ready(function() {
    let totalHarga = <?= $pesanan['total_harga'] ?>;
    
    // Format Rupiah
    function formatRupiah(angka) {
        angka = parseFloat(angka) || 0;
        return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
    
    // Hitung total
    function hitungTotal() {
        totalHarga = 0;
        let totalQty = 0;
        
        $('#keranjangBody .barang-row').each(function() {
            const qty = parseInt($(this).find('.qty-item').val()) || 0;
            const harga = parseFloat($(this).find('.harga-item').data('harga')) || 0;
            const subtotal = qty * harga;
            
            totalHarga += subtotal;
            totalQty += qty;
            
            // Update subtotal display
            $(this).find('.subtotal-item').val(formatRupiah(subtotal));
            $(this).find('.subtotal-item').data('subtotal', subtotal);
            $(this).find('input[name="total_harga[]"]').val(subtotal);
        });
        
        // Update display
        $('#totalBarang').val($('#keranjangBody .barang-row').length + ' item');
        $('#totalQty').val(totalQty);
        $('#totalHarga').val(formatRupiah(totalHarga));
        $('#total_nilai').val(totalHarga);
    }
    
    // Inisialisasi total awal
    hitungTotal();
    
    // Event untuk qty change
    $(document).on('input', '.qty-item', function() {
        const index = $(this).data('index');
        let qty = parseInt($(this).val()) || 1;
        const row = $(this).closest('tr');
        const maxStok = row.data('stok') || 999;
        
        if (qty < 1) {
            qty = 1;
            $(this).val(1);
        }
        if (qty > maxStok) {
            qty = maxStok;
            $(this).val(maxStok);
            alert('Stok tidak mencukupi! Stok tersedia: ' + maxStok);
        }
        
        hitungTotal();
    });
    
    // Hapus item dari keranjang
    $(document).on('click', '.btn-hapus-item', function() {
        if ($('#keranjangBody .barang-row').length > 1) {
            $(this).closest('tr').remove();
            hitungTotal();
            
            // Tampilkan empty cart message jika tidak ada barang
            if ($('#keranjangBody .barang-row').length === 0) {
                $('#keranjangBody').html(
                    '<tr id="emptyCart">' +
                    '<td colspan="5" class="text-center py-3">' +
                    '<i class="fa fa-shopping-cart fa-lg text-muted mb-1"></i>' +
                    '<p class="text-muted mb-0 small">Belum ada barang di keranjang</p>' +
                    '</td></tr>'
                );
            }
        } else {
            alert('Minimal harus ada satu barang dalam pesanan!');
        }
    });
    
    // Modal barang
    let selectedBarang = null;
    
    // Buka modal tambah barang
    $('#btnTambahBarang').click(function() {
        $('#modalBarang').modal('show');
    });
    
    // Pilih barang di modal
    $(document).on('click', '.barang-modal-row', function() {
        $('.barang-modal-row').removeClass('table-primary');
        $(this).addClass('table-primary');
        selectedBarang = $(this);
    });
    
    // Tambah barang dari modal
    $('#btnTambahDariModal').click(function() {
        if (!selectedBarang) {
            alert('Pilih barang terlebih dahulu!');
            return;
        }
        
        const id = selectedBarang.data('id');
        const nama = selectedBarang.data('nama');
        const harga = selectedBarang.data('harga');
        const stok = selectedBarang.data('stok');
        const kategori = selectedBarang.data('kategori');
        const qty = parseInt(selectedBarang.find('.qty-modal-input').val()) || 1;
        
        // Cek apakah barang sudah ada di keranjang
        const existingRow = $(`.barang-row input[name="barang_id[]"][value="${id}"]`).closest('tr');
        if (existingRow.length > 0) {
            // Update qty jika sudah ada
            const currentQty = parseInt(existingRow.find('.qty-item').val()) || 0;
            const newQty = currentQty + qty;
            
            if (newQty > stok) {
                alert('Stok tidak mencukupi! Stok tersedia: ' + stok);
                return;
            }
            
            existingRow.find('.qty-item').val(newQty);
        } else {
            // Tambah barang baru
            const newIndex = $('#keranjangBody .barang-row').length;
            const subtotal = harga * qty;
            
            const newRow = `
                <tr class="barang-row" data-index="${newIndex}" data-stok="${stok}">
                    <td>
                        <strong class="small">${nama}</strong>
                        ${kategori ? '<br><small class="text-muted">' + kategori + '</small>' : ''}
                        <input type="hidden" name="barang_id[]" value="${id}">
                        <input type="hidden" name="nama_barang[]" value="${nama}">
                    </td>
                    <td class="text-center align-middle">
                        <input type="text" 
                               class="form-control form-control-sm text-center harga-item"
                               value="${formatRupiah(harga)}"
                               readonly
                               data-harga="${harga}"
                               style="border: none; background: transparent; font-weight: bold; color: #4e73df;">
                        <input type="hidden" name="harga[]" value="${harga}">
                    </td>
                    <td class="text-center align-middle">
                        <input type="number" 
                               class="form-control form-control-sm text-center qty-item"
                               name="qty[]" 
                               value="${qty}" 
                               min="1" 
                               data-index="${newIndex}"
                               style="width: 70px; margin: 0 auto;">
                    </td>
                    <td class="text-center align-middle">
                        <input type="text" 
                               class="form-control form-control-sm text-center subtotal-item"
                               value="${formatRupiah(subtotal)}"
                               readonly
                               data-subtotal="${subtotal}"
                               style="border: none; background: transparent; font-weight: bold; color: #1cc88a;">
                        <input type="hidden" name="total_harga[]" value="${subtotal}">
                    </td>
                    <td class="text-center align-middle">
                        <button type="button" class="btn btn-danger btn-sm btn-hapus-item">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
            
            // Hapus empty cart message jika ada
            if ($('#emptyCart').length > 0) {
                $('#emptyCart').remove();
            }
            
            $('#keranjangBody').append(newRow);
        }
        
        // Reset modal
        selectedBarang.find('.qty-modal-input').val(1);
        selectedBarang.removeClass('table-primary');
        selectedBarang = null;
        $('#modalBarang').modal('hide');
        
        hitungTotal();
    });
    
    // Search di modal
    $('#searchBarang').on('keyup', function() {
        const keyword = $(this).val().toLowerCase();
        $('.barang-modal-row').each(function() {
            const nama = ($(this).data('nama') || '').toLowerCase();
            const kategori = ($(this).data('kategori') || '').toLowerCase();
            $(this).toggle(nama.indexOf(keyword) !== -1 || kategori.indexOf(keyword) !== -1);
        });
    });
    
    $('#btnSearchBarang').click(function(){ 
        $('#searchBarang').keyup(); 
    });
    
    // Validasi form sebelum submit
    $('#formEditPesanan').submit(function(e) {
        if ($('#keranjangBody .barang-row').length === 0) {
            e.preventDefault();
            alert('Minimal harus ada satu barang dalam pesanan!');
            return false;
        }
        
        if (!$('#namaPelanggan').val().trim()) {
            e.preventDefault();
            alert('Nama pelanggan wajib diisi!');
            return false;
        }
        
        if (!$('#namaKasir').val().trim()) {
            e.preventDefault();
            alert('Nama kasir wajib diisi!');
            return false;
        }
        
        // Validasi qty
        let validQty = true;
        $('.qty-item').each(function() {
            const qty = parseInt($(this).val()) || 0;
            if (qty < 1) {
                validQty = false;
                $(this).focus();
                alert('Quantity harus minimal 1 untuk semua barang!');
                return false;
            }
        });
        
        if (!validQty) {
            e.preventDefault();
            return false;
        }
        
        // Update hidden total value
        $('#total_nilai').val(totalHarga);
        
        return true;
    });
});
</script>
</body>
</html>
<?php ob_end_flush(); ?>