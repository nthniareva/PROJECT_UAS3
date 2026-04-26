<?php
require 'config/koneksi.php';
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

include 'header.php';

// Ambil data barang
$barang_query = $koneksi->query("SELECT * FROM barang ORDER BY nama_barang");
$barangs = $barang_query->fetch_all(MYSQLI_ASSOC);

// Ambil data pelanggan
$pelanggan_query = $koneksi->query("SELECT * FROM pelanggan ORDER BY nama_pelanggan");
$pelanggans = $pelanggan_query->fetch_all(MYSQLI_ASSOC);

// Tangani form submit
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pelanggan = $_POST['id_pelanggan'];
    $tanggal = $_POST['tanggal'];
    $items = $_POST['items'];
    
    // Validasi
    $errors = [];
    
    if(empty($id_pelanggan)) {
        $errors[] = "Silakan pilih pelanggan";
    }
    
    if(empty($items) || !is_array($items) || count($items) == 0) {
        $errors[] = "Tidak ada barang yang dipilih";
    }
    
    if(empty($errors)) {
        // Mulai transaksi
        $koneksi->begin_transaction();
        
        try {
            // Insert ke tabel transaksi
            $total = 0;
            
            // Hitung total
            foreach($items as $item) {
                if(isset($item['id_barang']) && isset($item['qty'])) {
                    $id_barang = $item['id_barang'];
                    $qty = $item['qty'];
                    
                    // Ambil harga barang
                    $harga_query = $koneksi->query("SELECT harga FROM barang WHERE id_barang = '$id_barang'");
                    $harga_data = $harga_query->fetch_assoc();
                    $harga = $harga_data['harga'];
                    
                    $total += $harga * $qty;
                }
            }
            
            // Insert transaksi
            $insert_transaksi = $koneksi->query("
                INSERT INTO transaksi (id_pelanggan, tanggal, total) 
                VALUES ('$id_pelanggan', '$tanggal', '$total')
            ");
            
            if(!$insert_transaksi) {
                throw new Exception("Gagal menyimpan transaksi: " . $koneksi->error);
            }
            
            $id_transaksi = $koneksi->insert_id;
            
            // Insert detail transaksi
            foreach($items as $item) {
                if(isset($item['id_barang']) && isset($item['qty']) && $item['qty'] > 0) {
                    $id_barang = $item['id_barang'];
                    $qty = $item['qty'];
                    
                    // Ambil harga barang
                    $harga_query = $koneksi->query("SELECT harga FROM barang WHERE id_barang = '$id_barang'");
                    $harga_data = $harga_query->fetch_assoc();
                    $harga = $harga_data['harga'];
                    
                    $subtotal = $harga * $qty;
                    
                    // Insert detail
                    $insert_detail = $koneksi->query("
                        INSERT INTO detail_transaksi (id_transaksi, id_barang, qty, harga, subtotal) 
                        VALUES ('$id_transaksi', '$id_barang', '$qty', '$harga', '$subtotal')
                    ");
                    
                    if(!$insert_detail) {
                        throw new Exception("Gagal menyimpan detail transaksi: " . $koneksi->error);
                    }
                    
                    // Update stok barang
                    $update_stok = $koneksi->query("
                        UPDATE barang SET stok = stok - $qty 
                        WHERE id_barang = '$id_barang'
                    ");
                    
                    if(!$update_stok) {
                        throw new Exception("Gagal update stok barang: " . $koneksi->error);
                    }
                }
            }
            
            // Commit transaksi
            $koneksi->commit();
            
            $_SESSION['message'] = ['type' => 'success', 'text' => "Transaksi berhasil disimpan! ID Transaksi: #$id_transaksi"];
            header("Location: transaksi.php");
            exit();
            
        } catch (Exception $e) {
            // Rollback jika ada error
            $koneksi->rollback();
            $errors[] = $e->getMessage();
        }
    }
}
?>

<!-- Main Content -->
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fa fa-cart-plus mr-2"></i>Tambah Transaksi Baru
        </h1>
        <a href="transaksi.php" class="btn btn-secondary">
            <i class="fa fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fa fa-shopping-cart mr-1"></i> Form Transaksi Penjualan
            </h6>
        </div>
        <div class="card-body">
            <?php if(!empty($errors)): ?>
            <div class="alert alert-danger">
                <h6><i class="fa fa-exclamation-triangle mr-2"></i> Kesalahan:</h6>
                <ul class="mb-0">
                    <?php foreach($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="transaksiForm">
                <!-- Data Pelanggan -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h5 class="text-primary mb-3">
                            <i class="fa fa-user mr-2"></i>Data Pelanggan
                        </h5>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="id_pelanggan">Pilih Pelanggan *</label>
                            <select class="form-control" id="id_pelanggan" name="id_pelanggan" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                <?php foreach($pelanggans as $pelanggan): ?>
                                <option value="<?php echo $pelanggan['id_pelanggan']; ?>">
                                    <?php echo htmlspecialchars($pelanggan['nama_pelanggan']); ?> 
                                    (<?php echo $pelanggan['telepon']; ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tanggal">Tanggal Transaksi *</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" 
                                   value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Daftar Barang -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h5 class="text-primary mb-3">
                            <i class="fa fa-boxes mr-2"></i>Daftar Barang
                        </h5>
                    </div>
                    
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="itemsTable">
                                <thead class="thead-dark">
                                    <tr>
                                        <th width="40%">Nama Barang</th>
                                        <th width="15%">Harga</th>
                                        <th width="15%">Stok</th>
                                        <th width="15%">Jumlah</th>
                                        <th width="15%">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody id="itemsBody">
                                    <!-- Baris akan ditambahkan via JavaScript -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4" class="text-right"><strong>Total</strong></td>
                                        <td>
                                            <strong id="totalAmount">0</strong>
                                            <input type="hidden" name="total" id="totalInput">
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Tombol Tambah Barang -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-success" onclick="addItemRow()">
                            <i class="fa fa-plus mr-1"></i> Tambah Barang
                        </button>
                    </div>
                </div>

                <!-- Catatan -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle mr-2"></i>
                            <strong>Petunjuk:</strong> Pilih barang, isi jumlah, dan sistem akan otomatis menghitung subtotal dan total.
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit -->
                <div class="row">
                    <div class="col-md-12 text-right">
                        <button type="reset" class="btn btn-secondary">
                            <i class="fa fa-redo mr-1"></i> Reset Form
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save mr-1"></i> Simpan Transaksi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<!-- JavaScript untuk Menghitung Transaksi -->
<script>
// Data barang untuk select options
var barangOptions = `<?php 
    $options = [];
    foreach($barangs as $barang) {
        $options[] = [
            'id' => $barang['id_barang'],
            'nama' => htmlspecialchars($barang['nama_barang']),
            'harga' => $barang['harga'],
            'stok' => $barang['stok']
        ];
    }
    echo json_encode($options);
?>`;

barangOptions = JSON.parse(barangOptions);

// Counter untuk baris
var rowCounter = 0;

// Fungsi untuk menambahkan baris item
function addItemRow(selectedId = '', qty = 1) {
    rowCounter++;
    
    var html = `
    <tr id="row${rowCounter}">
        <td>
            <select class="form-control barang-select" name="items[${rowCounter}][id_barang]" 
                    onchange="updateBarangInfo(${rowCounter})" required>
                <option value="">-- Pilih Barang --</option>
                ${barangOptions.map(barang => `
                    <option value="${barang.id}" 
                            data-harga="${barang.harga}" 
                            data-stok="${barang.stok}"
                            ${selectedId == barang.id ? 'selected' : ''}>
                        ${barang.nama}
                    </option>
                `).join('')}
            </select>
        </td>
        <td>
            <input type="text" class="form-control harga-input" 
                   id="harga${rowCounter}" name="items[${rowCounter}][harga]" 
                   readonly>
        </td>
        <td>
            <input type="text" class="form-control stok-input" 
                   id="stok${rowCounter}" readonly>
        </td>
        <td>
            <input type="number" class="form-control qty-input" 
                   name="items[${rowCounter}][qty]" 
                   min="1" value="${qty}" 
                   onchange="calculateSubtotal(${rowCounter})">
        </td>
        <td>
            <input type="text" class="form-control subtotal-input" 
                   id="subtotal${rowCounter}" 
                   name="items[${rowCounter}][subtotal]" 
                   readonly>
            <button type="button" class="btn btn-sm btn-danger mt-1" 
                    onclick="removeRow(${rowCounter})">
                <i class="fa fa-trash"></i>
            </button>
        </td>
    </tr>`;
    
    $('#itemsBody').append(html);
    if(selectedId) {
        updateBarangInfo(rowCounter);
        calculateSubtotal(rowCounter);
    }
}

// Fungsi untuk update info barang
function updateBarangInfo(rowId) {
    var select = $(`#row${rowId} .barang-select`);
    var selectedOption = select.find('option:selected');
    
    var harga = selectedOption.data('harga') || 0;
    var stok = selectedOption.data('stok') || 0;
    
    $(`#harga${rowId}`).val(formatRupiah(harga));
    $(`#stok${rowId}`).val(stok);
    
    // Set max quantity sesuai stok
    $(`#row${rowId} .qty-input`).attr('max', stok);
    
    calculateSubtotal(rowId);
}

// Fungsi untuk menghitung subtotal
function calculateSubtotal(rowId) {
    var qty = $(`#row${rowId} .qty-input`).val() || 0;
    var select = $(`#row${rowId} .barang-select`);
    var selectedOption = select.find('option:selected');
    var harga = selectedOption.data('harga') || 0;
    
    var subtotal = harga * qty;
    $(`#subtotal${rowId}`).val(formatRupiah(subtotal));
    
    calculateTotal();
}

// Fungsi untuk menghitung total
function calculateTotal() {
    var total = 0;
    
    $('.subtotal-input').each(function() {
        var subtotalText = $(this).val().replace(/[^\d]/g, '');
        if(subtotalText) {
            total += parseInt(subtotalText);
        }
    });
    
    $('#totalAmount').text(formatRupiah(total));
    $('#totalInput').val(total);
}

// Fungsi untuk menghapus baris
function removeRow(rowId) {
    $(`#row${rowId}`).remove();
    calculateTotal();
}

// Format angka ke Rupiah
function formatRupiah(angka) {
    return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Inisialisasi saat halaman dimuat
$(document).ready(function() {
    // Tambahkan baris pertama
    addItemRow();
    
    // Recalculate total saat ada perubahan
    $(document).on('change', '.barang-select, .qty-input', function() {
        calculateTotal();
    });
});
</script>