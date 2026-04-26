<?php
session_start();
include 'header.php';
require 'config/koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Judul
$page_title = "Pesanan Baru";

// Ambil data kasir dari session atau default
$nama_kasir = isset($_SESSION['nama_kasir']) ? $_SESSION['nama_kasir'] : 'Admin';

// Generate nomor transaksi
$no_transaksi = 'TRX-' . date('YmdHis');
?>
<!doctype html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Pesanan Baru - Aplikasi Pemesanan Barang</title>
    <meta name="description" content="Aplikasi Pemesanan Barang">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="images/logo.png">
    <link rel="shortcut icon" href="images/logo.png">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/normalize.css@8.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css">
    <link rel="stylesheet" href="assets/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>

</head>
<body>
    <!-- Left Panel -->
    <?php include 'sidebar.php'; ?>
    
    <!-- Breadcrumbs -->
    <div class="breadcrumbs">
        <div class="breadcrumbs-inner">
            <div class="row m-0">
                <div class="col-sm-4">
                    <div class="page-header float-left">
                        <div class="page-title">
                            <h1>Pesanan Baru</h1>
                        </div>
                    </div>
                </div>
                <div class="col-sm-8">
                    <div class="page-header float-right">
                        <div class="page-title">
                            <ol class="breadcrumb text-right">
                                <li><a href="dashboard.php">Dashboard</a></li>
                                <li><a href="#">Transaksi</a></li>
                                <li class="active">Pesanan Baru</li>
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

            <!-- area notifikasi -->
            <div id="notification-area" class="mb-2"></div>

            <form id="formPesanan">
                <input type="hidden" name="no_transaksi" id="no_transaksi" value="<?= htmlspecialchars($no_transaksi) ?>">

                <div class="row">
                    <!-- Data Transaksi & Pelanggan -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header">
                                <strong><i class="fa fa-user"></i> Data Transaksi</strong>
                            </div>
                            <div class="card-body card-block">
                                <!-- Nama Kasir -->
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
                                               value="<?= htmlspecialchars($nama_kasir) ?>" required>
                                    </div>
                                </div>

                                <hr class="my-3">
                                <h6 class="mb-2"><i class="fa fa-users"></i> Data Pelanggan</h6>

                                <!-- Nama Pelanggan -->
                                <div class="form-group">
                                    <label for="namaPelanggan" class="form-control-label">Nama Pelanggan <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light">
                                                <i class="fa fa-user"></i>
                                            </span>
                                        </div>
                                        <input type="text" id="namaPelanggan" name="namaPelanggan"
                                               class="form-control" required>
                                    </div>
                                </div>

                                <!-- Telepon dan Email -->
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
                                                   class="form-control">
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
                                                   class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <!-- Alamat -->
                                <div class="form-group">
                                    <label for="alamatPelanggan" class="form-control-label">Alamat</label>
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-light align-items-start pt-2">
                                                <i class="fa fa-map-marker"></i>
                                            </span>
                                        </div>
                                        <textarea id="alamatPelanggan" name="alamatPelanggan"
                                                  rows="2" class="form-control"></textarea>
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
                                <button type="button" class="btn btn-primary btn-sm" id="btnTambahBarang"
                                        data-toggle="modal" data-target="#modalBarang">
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
                                            <tr id="emptyCart">
                                                <td colspan="5" class="text-center py-3">
                                                    <i class="fa fa-shopping-cart fa-lg text-muted mb-1"></i>
                                                    <p class="text-muted mb-0 small">Belum ada barang di keranjang</p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="bg-light p-2 mb-2 rounded border">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group mb-0">
                                                <label class="form-control-label small mb-0">Total Item</label>
                                                <input type="text" class="form-control form-control-sm bg-white"
                                                       id="totalBarang" value="0 item" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-0">
                                                <label class="form-control-label small mb-0">Total Qty</label>
                                                <input type="text" class="form-control form-control-sm bg-white"
                                                       id="totalQty" value="0" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group mb-0">
                                                <label class="form-control-label small mb-0">Total Harga</label>
                                                <input type="text" class="form-control form-control-sm bg-white font-weight-bold text-primary"
                                                       id="totalHarga" value="Rp 0" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="total_nilai" id="total_nilai" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pembayaran -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <strong><i class="fa fa-credit-card"></i> Pembayaran</strong>
                            </div>
                            <div class="card-body card-block p-3">
                                <div class="row form-group">
                                    <!-- Metode Pembayaran -->
                                    <div class="col-md-3">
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
                                                <option value="tunai">Tunai</option>
                                                <option value="transfer">Transfer</option>
                                                <option value="qris">QRIS</option>
                                                <option value="debit">Kartu Debit</option>
                                                <option value="kredit">Kartu Kredit</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <!-- Uang Diterima -->
                                    <div class="col-md-3">
                                        <label for="uangDiterima" class="form-control-label small">
                                            Uang Diterima <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light">
                                                    <i class="fa fa-money"></i>
                                                </span>
                                            </div>
                                            <input type="number" class="form-control" id="uangDiterima"
                                                   name="uangDiterima" value="0" min="0" required>
                                        </div>
                                        <small class="form-text text-muted small">Untuk non-tunai, isi 0</small>
                                    </div>
                                    
                                    <!-- Kembalian -->
                                    <div class="col-md-3">
                                        <label class="form-control-label small text-success">Kembalian</label>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light">
                                                    <i class="fa fa-exchange"></i>
                                                </span>
                                            </div>
                                            <input type="text" class="form-control font-weight-bold"
                                                   id="kembalian" value="Rp 0" readonly>
                                        </div>
                                    </div>
                                    
                                    <!-- Catatan Pesanan -->
                                    <div class="col-md-3">
                                        <label for="catatanPesanan" class="form-control-label small">Catatan Pesanan</label>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light align-items-start pt-2">
                                                    <i class="fa fa-sticky-note"></i>
                                                </span>
                                            </div>
                                            <textarea class="form-control" id="catatanPesanan"
                                                      name="catatanPesanan" rows="1"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tombol Action -->
                                <div class="row form-group mt-2">
                                    <div class="col-md-12">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <button type="button" class="btn btn-secondary btn-sm" id="btnFormBaru">
                                                    <i class="fa fa-redo"></i> Form Baru
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm ml-1" id="btnKosongkan">
                                                    <i class="fa fa-trash"></i> Kosongkan
                                                </button>
                                            </div>
                                            <div>
                                                <button type="button" class="btn btn-outline-secondary btn-sm mr-1" id="btnBatal">
                                                    <i class="fa fa-times"></i> Batal
                                                </button>
                                                <button type="button" class="btn btn-success btn-sm" id="btnCheckout">
                                                    <i class="fa fa-check"></i>Simpan
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div><!-- .animated -->
    </div><!-- .content -->

    <div class="clearfix"></div>
    
    <!-- FOOTER -->
    <?php include 'footer.php'; ?>

    <!-- Modal Barang -->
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
                                    <th width="10%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="modalBarangBody">
                                <?php
                                $q = "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang";
                                $result = $koneksi->query($q);
                                if ($result && $result->num_rows > 0):
                                    while($row = $result->fetch_assoc()):
                                        $harga = number_format($row['harga'], 0, ',', '.');
                                        $stok_class = $row['stok'] > 10 ? 'badge-success' : 'badge-warning';
                                ?>
                                <tr class="barang-row"
                                    data-id="<?= $row['id_barang'] ?>"
                                    data-nama="<?= htmlspecialchars($row['nama_barang']) ?>"
                                    data-harga="<?= $row['harga'] ?>"
                                    data-stok="<?= $row['stok'] ?>"
                                    data-kategori="<?= htmlspecialchars($row['kategori'] ?? '') ?>">
                                    <td>
                                        <strong class="small"><?= htmlspecialchars($row['nama_barang']) ?></strong>
                                        <?php if (!empty($row['kategori'])): ?>
                                            <br><small class="text-muted"><?= htmlspecialchars($row['kategori']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center font-weight-bold text-primary small">Rp <?= $harga ?></td>
                                    <td class="text-center">
                                        <span class="badge <?= $stok_class ?>"><?= $row['stok'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <input type="number"
                                               class="form-control form-control-sm text-center qty-input"
                                               value="1" min="1" max="<?= $row['stok'] ?>"
                                               id="qty_<?= $row['id_barang'] ?>"
                                               style="width:60px;display:inline-block;">
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-success btn-sm btn-tambah"
                                                data-id="<?= $row['id_barang'] ?>">
                                            <i class="fa fa-cart-plus"></i> Tambah
                                        </button>
                                    </td>
                                </tr>
                                <?php
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="5" class="text-center py-3">
                                        <i class="fa fa-box fa-lg text-muted mb-1"></i>
                                        <p class="text-muted mb-0 small">Tidak ada barang tersedia</p>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
                <div class="modal-footer py-1">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div class="modal fade" id="loadingOverlay" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-body text-center py-3">
                    <div class="spinner-border text-primary mb-2" style="width:2rem;height:2rem;"></div>
                    <p class="font-weight-bold mb-0 small">Menyimpan pesanan...</p>
                    <small class="text-muted">Harap tunggu</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>

    <script>
    let keranjang = [];
    let totalHarga = 0;

    function formatRupiah(angka) {
        angka = parseFloat(angka) || 0;
        return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function showNotification(type, message) {
        $('#notification-area').html(
            '<div class="alert alert-' + type + ' alert-dismissible fade show py-2" role="alert">' +
                '<span class="small">' + message + '</span>' +
                '<button type="button" class="close py-2" data-dismiss="alert"><span>&times;</span></button>' +
            '</div>'
        );
    }

    function hitungTotal() {
        // Hitung total harga dengan benar
        totalHarga = keranjang.reduce((t, i) => t + (parseFloat(i.harga) * parseInt(i.qty)), 0);
        $('#totalHarga').val(formatRupiah(totalHarga));
        $('#total_nilai').val(totalHarga);
        $('#totalBarang').val(keranjang.length + ' item');
        const totalQty = keranjang.reduce((t, i) => t + parseInt(i.qty), 0);
        $('#totalQty').val(totalQty);

        const metode = $('#metodePembayaran').val();
        const uang = parseFloat($('#uangDiterima').val()) || 0;
        
        // Hitung kembalian dengan benar
        let kembalian = 0;
        if (metode === 'tunai') {
            kembalian = Math.max(uang - totalHarga, 0);
        }
        
        // Format kembalian
        $('#kembalian').val(formatRupiah(kembalian));
        
        // Tampilkan warna berbeda jika uang kurang
        if (metode === 'tunai' && uang > 0 && uang < totalHarga) {
            const kekurangan = totalHarga - uang;
            $('#kembalian').addClass('text-danger').removeClass('text-success');
            $('#kembalian').val(formatRupiah(-kekurangan));
        } else if (kembalian > 0) {
            $('#kembalian').removeClass('text-danger').addClass('text-success');
        } else {
            $('#kembalian').removeClass('text-danger').removeClass('text-success');
        }
    }

    function updateKeranjangTampilan() {
        const tbody = $('#keranjangBody');
        if (keranjang.length === 0) {
            tbody.html(
                '<tr id="emptyCart"><td colspan="5" class="text-center py-3">' +
                '<i class="fa fa-shopping-cart fa-lg text-muted mb-1"></i>' +
                '<p class="text-muted mb-0 small">Belum ada barang di keranjang</p>' +
                '</td></tr>'
            );
        } else {
            let html = '';
            keranjang.forEach((item, index) => {
                const subtotal = parseFloat(item.harga) * parseInt(item.qty);
                html += '<tr>' +
                    '<td><strong class="small">' + item.nama + '</strong>' +
                    (item.kategori ? '<br><small class="text-muted">' + item.kategori + '</small>' : '') +
                    '</td>' +
                    '<td class="text-center font-weight-bold text-primary small">' + formatRupiah(item.harga) + '</td>' +
                    '<td class="text-center">' +
                        '<input type="number" class="form-control form-control-sm text-center item-qty" ' +
                        'value="' + item.qty + '" min="1" max="' + item.stok + '" style="width:70px;" data-index="' + index + '">' +
                    '</td>' +
                    '<td class="text-center font-weight-bold text-success small">' + formatRupiah(subtotal) + '</td>' +
                    '<td class="text-center">' +
                        '<button class="btn btn-danger btn-sm btn-hapus" data-index="' + index + '">' +
                        '<i class="fa fa-trash"></i></button>' +
                    '</td>' +
                '</tr>';
            });
            tbody.html(html);
        }
        hitungTotal();
    }

    function tambahKeKeranjangDariButton(btn) {
        const id = $(btn).data('id');
        const row = $('tr[data-id="' + id + '"]');
        if (row.length === 0) {
            showNotification('danger', 'Data barang tidak ditemukan.');
            return;
        }

        const itemId = parseInt(row.data('id'));
        const itemNama = row.data('nama');
        const itemHarga = parseFloat(row.data('harga'));
        const itemStok = parseInt(row.data('stok'));
        const itemKategori = row.data('kategori') || '';

        const qtyInput = row.find('.qty-input');
        let qty = parseInt(qtyInput.val()) || 1;
        if (qty < 1) qty = 1;
        if (qty > itemStok) qty = itemStok;

        const existingIndex = keranjang.findIndex(i => i.id === itemId);
        if (existingIndex !== -1) {
            const newQty = keranjang[existingIndex].qty + qty;
            if (newQty > itemStok) {
                showNotification('danger', 'Stok ' + itemNama + ' hanya ' + itemStok);
                return;
            }
            keranjang[existingIndex].qty = newQty;
            showNotification('info', itemNama + ' sekarang ' + newQty + ' pcs');
        } else {
            keranjang.push({
                id: itemId,
                nama: itemNama,
                harga: itemHarga,
                qty: qty,
                stok: itemStok,
                kategori: itemKategori
            });
            showNotification('success', itemNama + ' ditambahkan ke keranjang');
        }

        updateKeranjangTampilan();
        qtyInput.val(1);
        $('#modalBarang').modal('hide');
    }

    $(document).ready(function() {
        // Handle metode pembayaran change
        $('#metodePembayaran').on('change', function() {
            const metode = $(this).val();
            if (metode !== 'tunai') {
                $('#uangDiterima').val(0).prop('readonly', true);
            } else {
                $('#uangDiterima').prop('readonly', false);
            }
            hitungTotal();
        });

        // Handle uang diterima input
        $('#uangDiterima').on('input', function() {
            hitungTotal();
        });

        $('#searchBarang').on('keyup', function() {
            const keyword = $(this).val().toLowerCase();
            $('.barang-row').each(function() {
                const nama = ($(this).data('nama') || '').toLowerCase();
                const kategori = ($(this).data('kategori') || '').toLowerCase();
                $(this).toggle(nama.indexOf(keyword) !== -1 || kategori.indexOf(keyword) !== -1);
            });
        });
        
        $('#btnSearchBarang').click(function(){ $('#searchBarang').keyup(); });

        $(document).on('click', '.btn-tambah', function() {
            tambahKeKeranjangDariButton(this);
        });

        $(document).on('change', '.item-qty', function() {
            const index = $(this).data('index');
            let qty = parseInt($(this).val()) || 1;
            if (qty < 1) qty = 1;
            if (qty > keranjang[index].stok) {
                qty = keranjang[index].stok;
                showNotification('warning', 'Stok maksimal: ' + keranjang[index].stok);
            }
            keranjang[index].qty = qty;
            updateKeranjangTampilan();
        });

        $(document).on('click', '.btn-hapus', function(e) {
            e.preventDefault();
            const index = $(this).data('index');
            if (confirm('Hapus "' + keranjang[index].nama + '" dari keranjang?')) {
                keranjang.splice(index, 1);
                updateKeranjangTampilan();
                showNotification('warning', 'Barang dihapus dari keranjang');
            }
        });

        $('#btnFormBaru').click(function() {
            if (confirm('Reset seluruh form?')) {
                keranjang = [];
                $('#formPesanan')[0].reset();
                // Reset metode pembayaran
                $('#metodePembayaran').val('tunai');
                $('#uangDiterima').prop('readonly', false);
                hitungTotal();
                updateKeranjangTampilan();
            }
        });

        $('#btnKosongkan').click(function() {
            if (keranjang.length > 0 && confirm('Kosongkan keranjang?')) {
                keranjang = [];
                updateKeranjangTampilan();
            }
        });

        $('#btnBatal').click(function() {
            if (confirm('Batalkan pesanan dan kembali ke dashboard?')) {
                window.location.href = 'dashboard.php';
            }
        });

        // =============== CHECKOUT FINAL ===============
        $('#btnCheckout').click(function() {
            // Validasi form
            if (!$('#namaKasir').val().trim()) {
                showNotification('danger', 'Nama kasir wajib diisi');
                return;
            }
            if (!$('#namaPelanggan').val().trim()) {
                showNotification('danger', 'Nama pelanggan wajib diisi');
                return;
            }
            if (keranjang.length === 0) {
                showNotification('danger', 'Keranjang masih kosong');
                return;
            }

            // Validasi pembayaran
            const metode = $('#metodePembayaran').val();
            const uang = parseFloat($('#uangDiterima').val()) || 0;
            
            if (metode === 'tunai') {
                if (uang === 0) {
                    if (!confirm('Uang diterima Rp 0. Lanjutkan dengan metode tunai?')) {
                        return;
                    }
                } else if (uang < totalHarga) {
                    const kekurangan = totalHarga - uang;
                    if (!confirm(`Uang yang diterima kurang Rp ${formatRupiah(kekurangan).replace('Rp ', '')}.\nLanjutkan penyimpanan?`)) {
                        return;
                    }
                }
            }

            // Konfirmasi final
            if (!confirm('Simpan pesanan ini dan tambahkan pelanggan ke database?')) return;

            // Siapkan data untuk dikirim
            const dataKirim = {
                no_transaksi: $('#no_transaksi').val(),
                namaKasir: $('#namaKasir').val(),
                namaPelanggan: $('#namaPelanggan').val(),
                teleponPelanggan: $('#teleponPelanggan').val(),
                emailPelanggan: $('#emailPelanggan').val(),
                alamatPelanggan: $('#alamatPelanggan').val(),
                metodePembayaran: $('#metodePembayaran').val(),
                uangDiterima: uang,
                catatanPesanan: $('#catatanPesanan').val(),
                total_nilai: totalHarga,
                items: JSON.stringify(keranjang)
            };

            // Tampilkan loading
            $('#loadingOverlay').modal('show');

            // Kirim data ke server
            $.post('simpan_pesanan.php', dataKirim, function(res) {
                $('#loadingOverlay').modal('hide');
                try {
                    const r = JSON.parse(res);
                    if (r.success) {
                        // Tampilkan notifikasi sukses
                        showNotification('success', 
                            '' + r.message + 
                            '<br> No. Pesanan: ' + r.nomor_pesanan + 
                            '<br> Pelanggan: ' + r.nama_pelanggan +
                            '<br> Total: ' + formatRupiah(r.total_harga) +
                            '<br> Kembalian: ' + formatRupiah(r.kembalian || 0)
                        );
                        
                        // Redirect ke halaman pelanggan setelah 3 detik
                        setTimeout(function() {
                            if (r.id_pelanggan) {
                                window.location.href = 'output_pesanan.php?notif=tambah&id=' + r.id_pelanggan;
                            } else {
                                window.location.href = 'output_pesanan.php';
                            }
                        }, 3000);
                    } else {
                        showNotification('danger', '❌ ' + r.message);
                    }
                } catch(e) {
                    console.error('Error:', e, 'Response:', res);
                    showNotification('danger', '❌ Terjadi kesalahan saat memproses data');
                }
            }).fail(function(jqXHR, textStatus, errorThrown) {
                $('#loadingOverlay').modal('hide');
                showNotification('danger', '❌ Gagal menghubungi server: ' + textStatus);
            });
        });

        // Inisialisasi awal
        hitungTotal();
        updateKeranjangTampilan();
    });
    </script>
</body>
</html>