<?php 
session_start();
require 'config/koneksi.php'; 

// Ambil ID dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Jika tidak ada ID, redirect ke halaman barang
if ($id == 0) {
    $_SESSION['error'] = "ID barang tidak valid!";
    header("Location: barang.php");
    exit();
}

// Ambil data barang berdasarkan ID
$query = "SELECT * FROM barang WHERE id_barang = $id";
$result = $koneksi->query($query);
$barang = $result->fetch_assoc();

// Jika data tidak ditemukan
if (!$barang) {
    $_SESSION['error'] = "Data barang tidak ditemukan!";
    header("Location: barang.php");
    exit();
}

// Proses update data jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $koneksi->real_escape_string(trim($_POST['nama']));
    $harga = intval($_POST['harga']);
    $stok = intval($_POST['stok']);
    $kategori = $koneksi->real_escape_string(trim($_POST['kategori'] ?? ''));
    
    // Validasi input
    if (empty($nama)) {
        $_SESSION['error'] = "Nama barang harus diisi!";
        header("Location: edit_barang.php?id=$id");
        exit();
    }
    
    if ($harga < 1) {
        $_SESSION['error'] = "Harga harus lebih dari 0!";
        header("Location: edit_barang.php?id=$id");
        exit();
    }
    
    if ($stok < 0) {
        $_SESSION['error'] = "Stok tidak boleh negatif!";
        header("Location: edit_barang.php?id=$id");
        exit();
    }
    
    // Query update
    $update_query = "UPDATE barang SET 
                    nama_barang = '$nama',
                    harga = '$harga',
                    stok = '$stok',
                    kategori = '$kategori'
                    WHERE id_barang = $id";
    
    if ($koneksi->query($update_query)) {
        // Redirect dengan notifikasi
        header("Location: barang.php?notif=edit&id=" . $barang['id_barang']);
        exit();
    } else {
        $_SESSION['error'] = "Gagal memperbarui data: " . $koneksi->error;
        header("Location: edit_barang.php?id=$id");
        exit();
    }
}

$page_title = "Edit Data Barang";
include 'header.php'; 
?>

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <strong class="card-title">Edit Data Barang</strong>
                        </div>
                        <div>
                            <a href="barang.php" class="btn btn-secondary btn-sm">
                                <i class="fa fa-arrow-left mr-1"></i> Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <!-- Pesan Error/Success -->
                        <?php if(isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Kesalahan!</strong> <?php echo $_SESSION['error']; ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>
                        
                        <?php if(isset($_SESSION['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Sukses!</strong> <?php echo $_SESSION['success']; ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>
                        
                        <form method="POST" action="" id="formEditBarang">
                            <div class="row">
                                <!-- Nama Barang -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="nama">Nama Barang *</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="nama" 
                                               name="nama" 
                                               value="<?= htmlspecialchars($barang['nama_barang']) ?>"
                                               required
                                               autofocus>
                                        <small class="form-text text-muted">Contoh: Laptop ASUS X441N</small>
                                    </div>
                                </div>
                                
                                <!-- Harga -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="harga">Harga (Rp) *</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input type="number" 
                                                   class="form-control" 
                                                   id="harga" 
                                                   name="harga" 
                                                   value="<?= $barang['harga'] ?>"
                                                   min="1"
                                                   required>
                                        </div>
                                        <small class="form-text text-muted">Harga satuan barang (minimal Rp 1)</small>
                                    </div>
                                </div>
                                
                                <!-- Stok -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="stok">Stok *</label>
                                        <input type="number" 
                                               class="form-control" 
                                               id="stok" 
                                               name="stok" 
                                               value="<?= $barang['stok'] ?>"
                                               min="0"
                                               required>
                                        <small class="form-text text-muted">Jumlah stok barang</small>
                                    </div>
                                </div>
                                
                                <!-- Kategori -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="kategori">Kategori</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="kategori" 
                                               name="kategori" 
                                               value="<?= htmlspecialchars($barang['kategori'] ?? '') ?>"
                                               placeholder="Masukkan kategori barang">
                                        <small class="form-text text-muted">Contoh: Elektronik, Makanan, Pakaian</small>
                                    </div>
                                </div>
                                
                                <!-- ID Barang (Read Only) -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="id_barang">ID Barang</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="id_barang" 
                                               value="BRG-<?= str_pad($barang['id_barang'], 4, '0', STR_PAD_LEFT) ?>" 
                                               readonly>
                                        <small class="form-text text-muted">ID otomatis, tidak dapat diubah</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Info Box -->
                            <div class="alert alert-info">
                                <i class="fa fa-info-circle mr-2"></i>
                                <strong>Informasi:</strong> 
                                <ul class="mb-0 mt-2">
                                    <li>Hanya kolom dengan tanda * yang wajib diisi</li>
                                    <li>ID Barang tidak dapat diubah karena dibuat otomatis</li>
                                    <li>Status stok akan diperbarui otomatis berdasarkan jumlah stok</li>
                                    <li>Terakhir diupdate: <?= date('d F Y H:i', strtotime($barang['created_at'])) ?></li>
                                </ul>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save mr-2"></i> Simpan Perubahan
                                </button>
                                <a href="barang.php" class="btn btn-secondary">
                                    <i class="fa fa-times mr-2"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formEditBarang');
    const namaInput = document.getElementById('nama');
    const hargaInput = document.getElementById('harga');
    const stokInput = document.getElementById('stok');
    
    // Fokus ke input nama
    if (namaInput) {
        namaInput.focus();
        namaInput.select();
    }
    
    // Form submission validation
    if (form) {
        form.addEventListener('submit', function(e) {
            const nama = namaInput.value.trim();
            const harga = hargaInput.value;
            const stok = stokInput.value;
            
            // Validasi nama
            if (!nama || nama.length < 2) {
                e.preventDefault();
                alert('Nama barang minimal 2 karakter!');
                namaInput.focus();
                return;
            }
            
            // Validasi harga minimal 1
            if (harga < 1) {
                e.preventDefault();
                alert('Harga harus lebih dari 0!');
                hargaInput.focus();
                return;
            }
            
            // Validasi stok tidak boleh negatif
            if (stok < 0) {
                e.preventDefault();
                alert('Stok tidak boleh negatif!');
                stokInput.focus();
                return;
            }
            
            // Konfirmasi sebelum submit
            if (!confirm('Simpan perubahan data barang ini?')) {
                e.preventDefault();
            }
        });
    }
});
</script>

<?php 
include 'sidebar.php';
include 'footer.php'; 
?>