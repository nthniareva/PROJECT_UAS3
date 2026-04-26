<?php
require 'config/koneksi.php';
include 'header.php';

$page_title = "Laporan Pesanan";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <style>
        .content-wrapper {
            padding: 20px;
            min-height: calc(100vh - 70px);
        }
        
        .report-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
            padding: 30px;
            margin-bottom: 30px;
        }
        
        .form-control {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            padding: 10px;
        }
        
        .btn-generate {
            background: #2ecc71;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-generate:hover {
            background: #27ae60;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
        }
        
        .preview-section {
            margin-top: 40px;
        }
        
        .preview-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 20px;
            border-bottom: 2px solid #2ecc71;
            padding-bottom: 10px;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>
    
    <div class="content-wrapper">
        <div class="report-card">
            <h2 class="mb-4" style="color: #2ecc71;">
                <i class="fas fa-chart-bar mr-2"></i> Laporan Pesanan
            </h2>
            
            <form action="cetak_laporan.php" method="GET" target="_blank">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Jenis Laporan</label>
                        <select class="form-control" name="type" required>
                            <option value="selesai" selected>Pesanan Selesai</option>
                            <option value="semua">Semua Pesanan</option>
                            <option value="harian">Harian</option>
                            <option value="bulanan">Bulanan</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" name="start_date" 
                               value="<?php echo date('Y-m-d', strtotime('-7 days')); ?>" required>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" name="end_date" 
                               value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Filter (Opsional)</label>
                        <input type="text" class="form-control" name="search" 
                               placeholder="No. Pesanan / Pelanggan">
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-12">
                        <button type="submit" class="btn-generate">
                            <i class="fas fa-file-pdf mr-2"></i> Generate Laporan PDF
                        </button>
                        
                        <a href="pesanan_selesai.php" class="btn btn-secondary ml-2">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali
                        </a>
                    </div>
                </div>
            </form>
            
            <div class="preview-section">
                <h3 class="preview-title">
                    <i class="fas fa-eye mr-2"></i> Preview Laporan
                </h3>
                <p>Laporan akan ditampilkan dalam format PDF yang siap dicetak. Fitur yang tersedia:</p>
                <ul>
                    <li>📊 Laporan pesanan selesai dengan periode tertentu</li>
                    <li>💰 Total pendapatan dan rata-rata transaksi</li>
                    <li>📋 Detail setiap pesanan lengkap</li>
                    <li>🖨️ Format printer-friendly</li>
                    <li>📈 Statistik penjualan</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>