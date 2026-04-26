
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Transaksi - Pembelian</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, #4b6cb7 0%, #182848 100%);
            color: white;
            padding: 20px 0;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo i {
            font-size: 2.5rem;
        }
        
        .logo h1 {
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background-color: rgba(255, 255, 255, 0.1);
            padding: 8px 15px;
            border-radius: 50px;
        }
        
        .user-info i {
            font-size: 1.2rem;
        }
        
        nav {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            overflow: hidden;
        }
        
        .nav-tabs {
            display: flex;
            list-style: none;
            flex-wrap: wrap;
        }
        
        .nav-tabs li {
            flex: 1;
            text-align: center;
        }
        
        .nav-tabs a {
            display: block;
            padding: 20px 15px;
            text-decoration: none;
            color: #555;
            font-weight: 600;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }
        
        .nav-tabs a:hover {
            background-color: #f8f9fa;
            color: #4b6cb7;
        }
        
        .nav-tabs a.active {
            color: #4b6cb7;
            border-bottom: 3px solid #4b6cb7;
            background-color: #f0f5ff;
        }
        
        .nav-tabs a i {
            margin-right: 8px;
            font-size: 1.1rem;
        }
        
        .page-title {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eaeaea;
        }
        
        .page-title i {
            color: #4b6cb7;
            font-size: 2rem;
        }
        
        .page-title h2 {
            font-size: 1.8rem;
            color: #2c3e50;
        }
        
        .status-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .status-card {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            border-top: 5px solid;
        }
        
        .status-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }
        
        .card-new {
            border-top-color: #3498db;
        }
        
        .card-processed {
            border-top-color: #f39c12;
        }
        
        .card-completed {
            border-top-color: #27ae60;
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .card-count {
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .card-new .card-count {
            color: #3498db;
        }
        
        .card-processed .card-count {
            color: #f39c12;
        }
        
        .card-completed .card-count {
            color: #27ae60;
        }
        
        .card-content {
            color: #7f8c8d;
            margin-bottom: 20px;
        }
        
        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #95a5a6;
            font-size: 0.9rem;
        }
        
        .view-link {
            color: #4b6cb7;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .view-link:hover {
            text-decoration: underline;
        }
        
        .orders-section {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 1.4rem;
            color: #2c3e50;
            font-weight: 600;
        }
        
        .filter-options {
            display: flex;
            gap: 10px;
        }
        
        .filter-btn {
            padding: 8px 15px;
            background-color: #f8f9fa;
            border: 1px solid #eaeaea;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .filter-btn:hover {
            background-color: #e9ecef;
        }
        
        .filter-btn.active {
            background-color: #4b6cb7;
            color: white;
            border-color: #4b6cb7;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background-color: #f8f9fa;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
            border-bottom: 2px solid #eaeaea;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eaeaea;
        }
        
        tr:hover {
            background-color: #f9f9f9;
        }
        
        .order-id {
            color: #4b6cb7;
            font-weight: 600;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-new {
            background-color: #e3f2fd;
            color: #1976d2;
        }
        
        .status-processed {
            background-color: #fff3e0;
            color: #f57c00;
        }
        
        .status-completed {
            background-color: #e8f5e9;
            color: #388e3c;
        }
        
        .action-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.2s ease;
        }
        
        .action-detail {
            background-color: #e3f2fd;
            color: #1976d2;
        }
        
        .action-detail:hover {
            background-color: #bbdefb;
        }
        
        footer {
            text-align: center;
            padding: 20px;
            color: #7f8c8d;
            font-size: 0.9rem;
            border-top: 1px solid #eaeaea;
            margin-top: 30px;
        }
        
        @media (max-width: 768px) {
            .status-cards {
                grid-template-columns: 1fr;
            }
            
            .nav-tabs {
                flex-direction: column;
            }
            
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-shopping-cart"></i>
                    <h1>Sistem Transaksi</h1>
                </div>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin Pembelian</span>
                </div>
            </div>
        </header>
        
        <nav>
            <ul class="nav-tabs">
                <li><a href="#"><i class="fas fa-tasks"></i> Transaksi</a></li>
                <li><a href="#"><i class="fas fa-clipboard-list"></i> Pemesanan</a></li>
                <li><a href="#"><i class="fas fa-plus-circle"></i> Pesanan Baru</a></li>
                <li><a href="#" class="active"><i class="fas fa-cart-arrow-down"></i> Pembelian</a></li>
                <li><a href="#"><i class="fas fa-list"></i> Daftar Pesanan</a></li>
                <li><a href="#"><i class="fas fa-cogs"></i> Pesanan Diproses</a></li>
                <li><a href="#"><i class="fas fa-check-circle"></i> Pesanan Selesai</a></li>
            </ul>
        </nav>
        
        <div class="page-title">
            <i class="fas fa-cart-arrow-down"></i>
            <h2>Halaman Pembelian</h2>
        </div>
        
        <p style="margin-bottom: 30px; color: #555; font-size: 1.1rem;">
            Halaman ini menampilkan ringkasan dan detail status pesanan yang terhubung dengan sistem pembelian. 
            Klik pada kartu status atau gunakan filter tabel untuk melihat daftar pesanan berdasarkan statusnya.
        </p>
        
        <div class="status-cards">
            <div class="status-card card-new" id="new-orders-card">
                <div class="card-header">
                    <div class="card-title">Daftar Pesanan Baru</div>
                    <div class="card-count">12</div>
                </div>
                <div class="card-content">
                    Pesanan baru yang masuk dan belum diproses. Pesanan ini membutuhkan konfirmasi dan persiapan sebelum diproses lebih lanjut.
                </div>
                <div class="card-footer">
                    <span>Terakhir diperbarui: 2 jam lalu</span>
                    <a href="#daftar-pesanan" class="view-link">Lihat Detail <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <div class="status-card card-processed" id="processed-orders-card">
                <div class="card-header">
                    <div class="card-title">Pesanan Diproses</div>
                    <div class="card-count">8</div>
                </div>
                <div class="card-content">
                    Pesanan yang sedang dalam proses pemenuhan. Termasuk pengambilan barang, pengepakan, dan persiapan pengiriman.
                </div>
                <div class="card-footer">
                    <span>Terakhir diperbarui: 1 jam lalu</span>
                    <a href="#pesanan-diproses" class="view-link">Lihat Detail <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            
            <div class="status-card card-completed" id="completed-orders-card">
                <div class="card-header">
                    <div class="card-title">Pesanan Selesai</div>
                    <div class="card-count">24</div>
                </div>
                <div class="card-content">
                    Pesanan yang telah selesai diproses dan dikirimkan ke pelanggan. Termasuk pesanan yang sudah diterima dan dikonfirmasi.
                </div>
                <div class="card-footer">
                    <span>Terakhir diperbarui: Hari ini</span>
                    <a href="#pesanan-selesai" class="view-link">Lihat Detail <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
        
        <div class="orders-section">
            <div class="section-header">
                <h3 class="section-title">Daftar Pesanan Pembelian</h3>
                <div class="filter-options">
                    <button class="filter-btn active" data-filter="all">Semua</button>
                    <button class="filter-btn" data-filter="new">Daftar Pesanan</button>
                    <button class="filter-btn" data-filter="processed">Diproses</button>
                    <button class="filter-btn" data-filter="completed">Selesai</button>
                </div>
            </div>
            
            <table id="orders-table">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data pesanan baru -->
                    <tr class="order-row new">
                        <td><span class="order-id">PO-2023-001</span></td>
                        <td>10 Mei 2023</td>
                        <td>Laptop Dell XPS 13</td>
                        <td>5 unit</td>
                        <td><span class="status-badge status-new">Daftar Pesanan</span></td>
                        <td><button class="action-btn action-detail">Detail</button></td>
                    </tr>
                    <tr class="order-row new">
                        <td><span class="order-id">PO-2023-002</span></td>
                        <td>11 Mei 2023</td>
                        <td>Monitor LG 24"</td>
                        <td>10 unit</td>
                        <td><span class="status-badge status-new">Daftar Pesanan</span></td>
                        <td><button class="action-btn action-detail">Detail</button></td>
                    </tr>
                    
                    <!-- Data pesanan diproses -->
                    <tr class="order-row processed">
                        <td><span class="order-id">PO-2023-005</span></td>
                        <td>8 Mei 2023</td>
                        <td>Keyboard Mechanical</td>
                        <td>15 unit</td>
                        <td><span class="status-badge status-processed">Diproses</span></td>
                        <td><button class="action-btn action-detail">Detail</button></td>
                    </tr>
                    <tr class="order-row processed">
                        <td><span class="order-id">PO-2023-006</span></td>
                        <td>9 Mei 2023</td>
                        <td>Mouse Wireless</td>
                        <td>25 unit</td>
                        <td><span class="status-badge status-processed">Diproses</span></td>
                        <td><button class="action-btn action-detail">Detail</button></td>
                    </tr>
                    
                    <!-- Data pesanan selesai -->
                    <tr class="order-row completed">
                        <td><span class="order-id">PO-2023-010</span></td>
                        <td>5 Mei 2023</td>
                        <td>Webcam HD</td>
                        <td>8 unit</td>
                        <td><span class="status-badge status-completed">Selesai</span></td>
                        <td><button class="action-btn action-detail">Detail</button></td>
                    </tr>
                    <tr class="order-row completed">
                        <td><span class="order-id">PO-2023-011</span></td>
                        <td>6 Mei 2023</td>
                        <td>Speaker Bluetooth</td>
                        <td>12 unit</td>
                        <td><span class="status-badge status-completed">Selesai</span></td>
                        <td><button class="action-btn action-detail">Detail</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <footer>
            <p>&copy; 2023 Sistem Transaksi - Halaman Pembelian. Semua hak dilindungi.</p>
            <p>Versi 1.0 | Terakhir diperbarui: 12 Mei 2023</p>
        </footer>
    </div>

    <script>
        // Filter tabel berdasarkan status
        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Hapus kelas aktif dari semua tombol
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                
                // Tambahkan kelas aktif ke tombol yang diklik
                this.classList.add('active');
                
                const filter = this.getAttribute('data-filter');
                const rows = document.querySelectorAll('.order-row');
                
                rows.forEach(row => {
                    if (filter === 'all' || row.classList.contains(filter)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
        
        // Navigasi ke bagian tertentu ketika kartu status diklik
        document.getElementById('new-orders-card').addEventListener('click', function() {
            document.querySelector('[data-filter="new"]').click();
            document.querySelector('.section-title').scrollIntoView({ behavior: 'smooth' });
        });
        
        document.getElementById('processed-orders-card').addEventListener('click', function() {
            document.querySelector('[data-filter="processed"]').click();
            document.querySelector('.section-title').scrollIntoView({ behavior: 'smooth' });
        });
        
        document.getElementById('completed-orders-card').addEventListener('click', function() {
            document.querySelector('[data-filter="completed"]').click();
            document.querySelector('.section-title').scrollIntoView({ behavior: 'smooth' });
        });
        
        // Aksi tombol detail
        document.querySelectorAll('.action-detail').forEach(button => {
            button.addEventListener('click', function() {
                const orderId = this.closest('tr').querySelector('.order-id').textContent;
                alert(`Menampilkan detail untuk pesanan: ${orderId}\n\nFitur ini akan menampilkan informasi lengkap tentang pesanan tersebut.`);
            });
        });
        
        // Simulasi perubahan data dinamis
        function updateOrderCounts() {
            const newOrdersCount = document.querySelectorAll('.order-row.new').length;
            const processedOrdersCount = document.querySelectorAll('.order-row.processed').length;
            const completedOrdersCount = document.querySelectorAll('.order-row.completed').length;
            
            document.querySelector('.card-new .card-count').textContent = newOrdersCount;
            document.querySelector('.card-processed .card-count').textContent = processedOrdersCount;
            document.querySelector('.card-completed .card-count').textContent = completedOrdersCount;
        }
        
        // Inisialisasi
        document.addEventListener('DOMContentLoaded', function() {
            updateOrderCounts();
        });
    </script>
</body>
</html>