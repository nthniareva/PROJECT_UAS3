<?php 
session_start();
require 'config/koneksi.php';
include 'header.php'; 

// Cek pesan error/success
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';

// Hapus session setelah ditampilkan
unset($_SESSION['error']);
unset($_SESSION['success']);
?>

<div class="content">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <strong class="card-title">Tambah Barang Baru</strong>
                        </div>
                        <div>
                            <a href="barang.php" class="btn btn-secondary btn-sm">
                                <i class="fa fa-arrow-left mr-1"></i> Kembali ke Daftar
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <?php if($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fa fa-exclamation-circle mr-2"></i> <?= htmlspecialchars($error) ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa fa-check-circle mr-2"></i> <?= htmlspecialchars($success) ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="tambah_barang_proses.php" id="formTambahBarang">
                            <div class="row">
                                <!-- Nama Barang -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="nama_barang">Nama Barang *</label>
                                        <input type="text" name="nama_barang" id="nama_barang" class="form-control" 
                                               placeholder="Masukkan nama barang" required autofocus>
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
                                            <input type="number" name="harga" id="harga" class="form-control" 
                                                   placeholder="0" min="1" required>
                                        </div>
                                        <small class="form-text text-muted">Harga satuan barang (minimal Rp 1)</small>
                                    </div>
                                </div>
                                
                                <!-- Stok -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="stok">Stok Awal *</label>
                                        <input type="number" name="stok" id="stok" class="form-control" 
                                               placeholder="0" min="0" value="0" required>
                                        <small class="form-text text-muted">Jumlah stok awal barang</small>
                                    </div>
                                </div>
                                
                                <!-- Kategori -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="kategori">Kategori</label>
                                        <input type="text" name="kategori" id="kategori" class="form-control" 
                                               placeholder="Masukkan kategori barang">
                                        <small class="form-text text-muted">Contoh: Elektronik, Makanan, Pakaian</small>
                                    </div>
                                </div>
                                
                                <!-- ID Barang (Auto Generated) -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="id_barang">ID Barang</label>
                                        <input type="text" id="id_barang" class="form-control" 
                                               value="AUTO GENERATED" readonly>
                                        <small class="form-text text-muted">ID akan dibuat otomatis oleh sistem</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Info Box -->
                            <div class="alert alert-info">
                                <i class="fa fa-info-circle mr-2"></i>
                                <strong>Informasi:</strong> 
                                <ul class="mb-0 mt-2">
                                    <li>Hanya kolom dengan tanda * yang wajib diisi</li>
                                    <li>ID Barang akan dibuat otomatis oleh sistem</li>
                                    <li>Status stok akan ditentukan otomatis berdasarkan jumlah stok</li>
                                    <li>Pastikan data yang dimasukkan valid sebelum disimpan</li>
                                </ul>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save mr-2"></i> Simpan Barang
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
    // Auto-focus ke input nama
    document.getElementById('nama_barang').focus();
    
    // Validasi form sebelum submit
    document.getElementById('formTambahBarang').addEventListener('submit', function(e) {
        const nama = document.getElementById('nama_barang').value.trim();
        const harga = document.getElementById('harga').value;
        const stok = document.getElementById('stok').value;
        
        // Validasi nama tidak boleh kosong
        if (!nama || nama.length < 2) {
            e.preventDefault();
            alert('Nama barang harus diisi minimal 2 karakter!');
            document.getElementById('nama_barang').focus();
            return;
        }
        
        // Validasi harga minimal 1
        if (harga < 1) {
            e.preventDefault();
            alert('Harga harus lebih dari 0!');
            document.getElementById('harga').focus();
            return;
        }
        
        // Validasi stok tidak boleh negatif
        if (stok < 0) {
            e.preventDefault();
            alert('Stok tidak boleh negatif!');
            document.getElementById('stok').focus();
            return;
        }
        
        // Konfirmasi sebelum submit
        if (!confirm('Simpan data barang ini?')) {
            e.preventDefault();
        }
    });
});
</script>

<?php 
include 'sidebar.php';
include 'footer.php'; 
?>