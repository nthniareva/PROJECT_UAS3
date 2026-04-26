<?php
require 'config/koneksi.php';

$type = $_GET['type'] ?? 'selesai';
$start_date = $_GET['start_date'] ?? date('Y-m-d', strtotime('-7 days'));
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$search = $_GET['search'] ?? '';

// Query untuk laporan
$query = "SELECT p.*, 
          COUNT(d.id_detail) as jumlah_item,
          SUM(d.subtotal) as total_item
          FROM pesanan p
          LEFT JOIN detail_pesanan d ON p.id_pesanan = d.id_pesanan
          WHERE p.status = 'selesai' 
          AND DATE(p.created_at) BETWEEN ? AND ? ";

if (!empty($search)) {
    $query .= " AND (p.nomor_pesanan LIKE ? OR p.nama_pelanggan LIKE ?) ";
}

$query .= " GROUP BY p.id_pesanan ORDER BY p.created_at DESC";

$stmt = $koneksi->prepare($query);

if (!empty($search)) {
    $search_term = "%$search%";
    $stmt->bind_param("ssss", $start_date, $end_date, $search_term, $search_term);
} else {
    $stmt->bind_param("ss", $start_date, $end_date);
}

$stmt->execute();
$result = $stmt->get_result();

// Hitung total
$total_query = "SELECT 
               COUNT(*) as total_pesanan,
               SUM(total_harga) as total_pendapatan,
               AVG(total_harga) as rata_rata
               FROM pesanan 
               WHERE status = 'selesai' 
               AND DATE(created_at) BETWEEN ? AND ?";

$total_stmt = $koneksi->prepare($total_query);
$total_stmt->bind_param("ss", $start_date, $end_date);
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$totals = $total_result->fetch_assoc();

$stmt->close();
$total_stmt->close();
$koneksi->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pesanan Selesai</title>
    <style>
        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }
            body {
                margin: 0;
                padding: 0;
                font-size: 10pt;
            }
            .no-print {
                display: none !important;
            }
        }
        
        body {
            font-family: 'Arial', sans-serif;
            margin: 20px;
            background: #f5f5f5;
        }
        
        .report-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #2ecc71;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .company-name {
            color: #2ecc71;
            font-size: 28px;
            font-weight: bold;
            margin: 0;
        }
        
        .report-title {
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
            color: #333;
        }
        
        .period-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #2ecc71;
        }
        
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin: 25px 0;
        }
        
        .summary-card {
            background: #e8f5e9;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            border-top: 4px solid #2ecc71;
        }
        
        .summary-value {
            font-size: 24px;
            font-weight: bold;
            color: #2ecc71;
            margin: 10px 0;
        }
        
        .summary-label {
            font-size: 14px;
            color: #666;
        }
        
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .report-table th {
            background: #2ecc71;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            font-size: 12px;
        }
        
        .report-table td {
            padding: 10px;
            border-bottom: 1px solid #dee2e6;
            font-size: 11px;
        }
        
        .report-table tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #dee2e6;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        
        .print-buttons {
            text-align: center;
            margin: 20px 0;
        }
        
        .btn-print {
            background: #2ecc71;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin: 5px;
        }
        
        .btn-back {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin: 5px;
        }
        
        .status-completed {
            background: #2ecc71;
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .total-row {
            font-weight: bold;
            background: #e8f5e9 !important;
        }
    </style>
</head>
<body>
    <div class="print-buttons no-print">
        <button class="btn-print" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak Laporan
        </button>
        <button class="btn-back" onclick="window.close()">
            <i class="fas fa-times"></i> Tutup
        </button>
    </div>
    
    <div class="report-container">
        <!-- Header -->
        <div class="header">
            <h1 class="company-name">TOKO KITA</h1>
            <p>Jl. Contoh No. 123, Kota Anda | Telp: 0812-3456-7890</p>
            
            <div class="report-title">
                LAPORAN PESANAN SELESAI
            </div>
            
            <div class="period-info">
                <p style="margin: 5px 0; font-weight: bold;">
                    Periode: <?php echo date('d/m/Y', strtotime($start_date)); ?> - <?php echo date('d/m/Y', strtotime($end_date)); ?>
                </p>
                <p style="margin: 5px 0;">
                    Dicetak pada: <?php echo date('d/m/Y H:i:s'); ?>
                </p>
            </div>
        </div>
        
        <!-- Summary -->
        <div class="summary-cards">
            <div class="summary-card">
                <div class="summary-label">Total Pesanan</div>
                <div class="summary-value"><?php echo $totals['total_pesanan'] ?? 0; ?></div>
            </div>
            
            <div class="summary-card">
                <div class="summary-label">Total Pendapatan</div>
                <div class="summary-value">Rp <?php echo number_format($totals['total_pendapatan'] ?? 0, 0, ',', '.'); ?></div>
            </div>
            
            <div class="summary-card">
                <div class="summary-label">Rata-rata</div>
                <div class="summary-value">Rp <?php echo number_format($totals['rata_rata'] ?? 0, 0, ',', '.'); ?></div>
            </div>
            
            <div class="summary-card">
                <div class="summary-label">Halaman</div>
                <div class="summary-value">1</div>
            </div>
        </div>
        
        <!-- Table -->
        <table class="report-table">
            <thead>
                <tr>
                    <th width="30">NO</th>
                    <th>NO. PESANAN</th>
                    <th>PELANGGAN</th>
                    <th class="text-center">ITEMS</th>
                    <th class="text-right">TOTAL</th>
                    <th class="text-center">PEMBAYARAN</th>
                    <th class="text-center">TANGGAL</th>
                    <th class="text-center">KASIR</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $grand_total = 0;
                if ($result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                        $grand_total += $row['total_harga'];
                ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td><?php echo $row['nomor_pesanan']; ?></td>
                    <td><?php echo htmlspecialchars($row['nama_pelanggan']); ?></td>
                    <td class="text-center"><?php echo $row['jumlah_item']; ?></td>
                    <td class="text-right">Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                    <td class="text-center"><?php echo strtoupper($row['metode_pembayaran']); ?></td>
                    <td class="text-center"><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($row['nama_kasir']); ?></td>
                </tr>
                <?php 
                    endwhile;
                else: 
                ?>
                <tr>
                    <td colspan="8" class="text-center" style="padding: 30px;">
                        Tidak ada data pesanan selesai pada periode ini
                    </td>
                </tr>
                <?php endif; ?>
                
                <!-- Total Row -->
                <tr class="total-row">
                    <td colspan="4" class="text-right"><strong>GRAND TOTAL:</strong></td>
                    <td class="text-right"><strong>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></strong></td>
                    <td colspan="3"></td>
                </tr>
            </tbody>
        </table>
        
        <!-- Footer -->
        <div class="footer">
            <p>Laporan ini dibuat secara otomatis oleh sistem</p>
            <p>www.tokokita.com | © <?php echo date('Y'); ?> Toko Kita. All rights reserved.</p>
        </div>
    </div>
    
    <script>
    window.onload = function() {
        // Auto print setelah 1 detik (opsional)
        // setTimeout(function() {
        //     window.print();
        // }, 1000);
    };
    </script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>