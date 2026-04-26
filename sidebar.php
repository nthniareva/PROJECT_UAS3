<aside id="left-panel" class="left-panel">
    <nav class="navbar navbar-expand-sm navbar-default">
        <div id="main-menu" class="main-menu collapse navbar-collapse">
            <ul class="nav navbar-nav">
                 <li class="text-center mb-4" style="list-style: none; padding: 15px 0;">
                    <a class="navbar-brand d-block" href="dashboard.php">
                        <img src="images/TokoYan.jpg" alt="TOKO YAN" style="height: 120px; border-radius: 2px; margin: 0 auto;">
                    </a>
                </li>
                
                <!-- Dashboard -->
                <li class="<?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                    <a href="dashboard.php">
                        <i class="menu-icon fa fa-dashboard"></i>Dashboard
                    </a>
                </li>
                
                <!-- Menu Title: DATA MASTER -->
                <li class="menu-title">DATA MASTER</li>
                
                <!-- Data Master dengan Dropdown -->
                <li class="menu-item-has-children dropdown <?php echo (in_array($current_page, ['barang.php', 'tambah_barang.php', 'edit_barang.php', 'kategori.php', 'pelanggan.php'])) ? 'active' : ''; ?>">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> 
                        <i class="menu-icon fa fa-database"></i>Data Master
                    </a>
                    <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-cubes"></i><a href="barang.php">Data Barang</a></li>
                        <li><i class="fa fa-users"></i><a href="pelanggan.php">Data Pelanggan</a></li>
                        <li><i class="fa fa-tag"></i><a href="kategori.php">Data kategori</a></li>
                    </ul>
                </li>
                
                <!-- Menu Title: DATA TRANSAKSI -->
                <li class="menu-title">DATA TRANSAKSI</li>
                
                <!-- Data Transaksi dengan Dropdown -->
                <li class="menu-item-has-children dropdown <?php echo (in_array($current_page, ['pesanan_baru.php', 'daftar_pesanan.php', 'output_pesanan.php'])) ? 'active' : ''; ?>">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> 
                        <i class="menu-icon fa fa-shopping-cart"></i>Data Transaksi
                    </a>
                    <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-plus-circle"></i><a href="pesanan_baru.php">Buat Pesanan</a></li>
                        <li><i class="fa fa-list"></i><a href="output_pesanan.php">Daftar Pesanan</a></li>
                    </ul>
                </li>
                
                <!-- Menu Title: LAPORAN -->
                <li class="menu-title">LAPORAN</li>
                
                <!-- Laporan dengan Dropdown -->
                <li class="menu-item-has-children dropdown <?php echo (in_array($current_page, ['laporan_penjualan.php', 'laporan_stok.php', 'laporan_keuangan.php', 'laporan_pelanggan.php'])) ? 'active' : ''; ?>">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> 
                        <i class="menu-icon fa fa-bar-chart"></i>Laporan
                    </a>
                    <ul class="sub-menu children dropdown-menu">
                        <li><i class="fa fa-line-chart"></i><a href="laporan_penjualan.php">Laporan Penjualan</a></li>
                        <!-- <li><i class="fa fa-pie-chart"></i><a href="laporan_stok.php">Laporan Stok</a></li> -->
                        <!--
                        <li><i class="fa fa-chart-area"></i><a href="laporan_keuangan.php">Laporan Keuangan</a></li>
                        <li><i class="fa fa-user-chart"></i><a href="laporan_pelanggan.php">Laporan Pelanggan</a></li>
                        -->
                    </ul>
                </li>
                
                <!-- Menu Title: AKSES -->
                <li class="menu-title">AKSES</li>
                
                <!-- Logout -->
                <li>
                    <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">
                        <i class="menu-icon fa fa-sign-out"></i>Logout
                    </a>
                </li>
                
                <!-- Footer Sidebar (dalam li) -->
                <li class="mt-5">
                    <div class="text-center" style="color:#7f8c8d; font-size:11px; padding:15px; border-top: 1px solid #eee;">
                        <i class="fa fa-graduation-cap mr-1"></i>
                        UAS Pemrograman Web 1<br>
                        <small>Sistem Pemesanan Barang</small>
                    </div>
                </li>
            </ul>
        </div><!-- /.navbar-collapse -->
    </nav>
</aside>

<script>
// Script untuk auto open dropdown sesuai halaman aktif
$(document).ready(function() {
    // Auto open dropdown jika halaman aktif ada di dalamnya
    <?php if (in_array($current_page, ['barang.php', 'tambah_barang.php', 'edit_barang.php', 'kategori.php', 'pelanggan.php'])): ?>
        $('.menu-item-has-children.dropdown:has(a[href="barang.php"])').addClass('active');
    <?php endif; ?>
    
    <?php if (in_array($current_page, ['pesanan_baru.php', 'daftar_pesanan.php', 'output_pesanan.php'])): ?>
        $('.menu-item-has-children.dropdown:has(a[href="pesanan_baru.php"])').addClass('active');
    <?php endif; ?>
    
    <?php if (in_array($current_page, ['laporan_penjualan.php', 'laporan_stok.php', 'laporan_keuangan.php', 'laporan_pelanggan.php'])): ?>
        $('.menu-item-has-children.dropdown:has(a[href="laporan_penjualan.php"])').addClass('active');
    <?php endif; ?>
});
</script>