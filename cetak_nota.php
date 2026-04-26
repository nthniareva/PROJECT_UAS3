<?php
require 'config/koneksi.php';

$id_pesanan = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_pesanan <= 0) {
    die("ID pesanan tidak valid");
}

// Ambil data pesanan
$query = "SELECT p.*, 
          COUNT(d.id_detail) as jumlah_item,
          GROUP_CONCAT(CONCAT(b.nama_barang, ' (', d.qty, 'x)') SEPARATOR ', ') as barang_pesanan
          FROM pesanan p
          LEFT JOIN detail_pesanan d ON p.id_pesanan = d.id_pesanan
          LEFT JOIN barang b ON d.id_barang = b.id_barang
          WHERE p.id_pesanan = ?
          GROUP BY p.id_pesanan";

$stmt = $koneksi->prepare($query);
$stmt->bind_param("i", $id_pesanan);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Data pesanan tidak ditemukan");
}

$pesanan = $result->fetch_assoc();
$stmt->close();

// Ambil detail barang
$query_detail = "SELECT b.nama_barang, d.qty, d.subtotal, b.harga 
                 FROM detail_pesanan d 
                 JOIN barang b ON d.id_barang = b.id_barang 
                 WHERE d.id_pesanan = ?";
$stmt2 = $koneksi->prepare($query_detail);
$stmt2->bind_param("i", $id_pesanan);
$stmt2->execute();
$detail_items = $stmt2->get_result();
$stmt2->close();

$koneksi->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Pesanan #<?php echo $pesanan['nomor_pesanan']; ?></title>
    <style>
        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }
            body {
                margin: 0;
                padding: 0;
                font-size: 12pt;
            }
            .no-print {
                display: none !important;
            }
            .break-page {
                page-break-before: always;
            }
        }
        
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        
        .nota-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 30px;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #2ecc71;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .store-name {
            color: #2ecc71;
            font-size: 28px;
            font-weight: bold;
            margin: 0;
        }
        
        .store-address {
            color: #666;
            font-size: 14px;
            margin: 5px 0;
        }
        
        .invoice-title {
            font-size: 20px;
            font-weight: bold;
            margin: 20px 0;
            color: #333;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #2ecc71;
        }
        
        .info-label {
            font-weight: bold;
            color: #2ecc71;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 16px;
            color: #333;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .items-table th {
            background: #2ecc71;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }
        
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .items-table tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .total-section {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            font-size: 16px;
        }
        
        .grand-total {
            font-size: 24px;
            font-weight: bold;
            color: #2ecc71;
            border-top: 2px solid #2ecc71;
            padding-top: 10px;
            margin-top: 10px;
        }
        
        .payment-info {
            margin-top: 30px;
            padding: 20px;
            background: #e8f5e9;
            border-radius: 8px;
            border-left: 4px solid #2ecc71;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            color: #666;
            font-size: 14px;
            border-top: 1px solid #dee2e6;
            padding-top: 20px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            background: #2ecc71;
            color: white;
            border-radius: 20px;
            font-weight: bold;
            font-size: 14px;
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
            transition: background 0.3s;
        }
        
        .btn-print:hover {
            background: #27ae60;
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
            transition: background 0.3s;
        }
        
        .btn-back:hover {
            background: #2980b9;
        }
        
        .note-box {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #ffc107;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="print-buttons no-print">
        <button class="btn-print" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak Nota
        </button>
        <button class="btn-back" onclick="window.close()">
            <i class="fas fa-times"></i> Tutup
        </button>
    </div>
    
    <div class="nota-container">
        <!-- Header -->
        <div class="header">
            <h1 class="store-name">TOKO KITA</h1>
            <p class="store-address">Jl. Contoh No. 123, Kota Anda</p>
            <p class="store-address">Telp: 0812-3456-7890 | Email: info@tokokita.com</p>
            
            <div class="invoice-title">
                NOTA PENJUALAN
            </div>
        </div>
        
        <!-- Info Pesanan -->
        <div class="info-grid">
            <div class="info-box">
                <div class="info-label">NO. NOTA</div>
                <div class="info-value"><?php echo $pesanan['nomor_pesanan']; ?></div>
            </div>
            
            <div class="info-box">
                <div class="info-label">TANGGAL</div>
                <div class="info-value"><?php echo date('d/m/Y H:i', strtotime($pesanan['created_at'])); ?></div>
            </div>
            
            <div class="info-box">
                <div class="info-label">PELANGGAN</div>
                <div class="info-value"><?php echo htmlspecialchars($pesanan['nama_pelanggan']); ?></div>
            </div>
            
            <div class="info-box">
                <div class="info-label">KASIR</div>
                <div class="info-value"><?php echo htmlspecialchars($pesanan['nama_kasir']); ?></div>
            </div>
        </div>
        
        <!-- Status -->
        <div style="text-align: center; margin: 20px 0;">
            <span class="status-badge"><?php echo strtoupper($pesanan['status']); ?></span>
        </div>
        
        <!-- Daftar Barang -->
        <h3 style="color: #2ecc71; margin-bottom: 15px;">DAFTAR BARANG</h3>
        <table class="items-table">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NAMA BARANG</th>
                    <th class="text-center">QTY</th>
                    <th class="text-right">HARGA</th>
                    <th class="text-right">SUBTOTAL</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $total_all = 0;
                while ($item = $detail_items->fetch_assoc()):
                    $total_all += $item['subtotal'];
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($item['nama_barang']); ?></td>
                    <td class="text-center"><?php echo $item['qty']; ?></td>
                    <td class="text-right">Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                    <td class="text-right">Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <!-- Total -->
        <div class="total-section">
            <div class="total-row">
                <span>Total Barang:</span>
                <span><?php echo $pesanan['jumlah_item']; ?> item</span>
            </div>
            <div class="total-row">
                <span>Subtotal:</span>
                <span>Rp <?php echo number_format($total_all, 0, ',', '.'); ?></span>
            </div>
            
            <?php if ($pesanan['metode_pembayaran'] == 'tunai'): ?>
            <div class="total-row">
                <span>Uang Diterima:</span>
                <span>Rp <?php echo number_format($pesanan['uang_diterima'], 0, ',', '.'); ?></span>
            </div>
            <div class="total-row">
                <span>Kembalian:</span>
                <span>Rp <?php echo number_format($pesanan['kembalian'], 0, ',', '.'); ?></span>
            </div>
            <?php endif; ?>
            
            <div class="total-row grand-total">
                <span>TOTAL PEMBAYARAN:</span>
                <span>Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></span>
            </div>
        </div>
        
        <!-- Info Pembayaran -->
        <div class="payment-info">
            <h4 style="color: #2ecc71; margin-top: 0;">INFORMASI PEMBAYARAN</h4>
            <div class="total-row">
                <span>Metode Pembayaran:</span>
                <span style="font-weight: bold; color: #2ecc71;"><?php echo strtoupper($pesanan['metode_pembayaran']); ?></span>
            </div>
            <div class="total-row">
                <span>Status:</span>
                <span class="status-badge"><?php echo strtoupper($pesanan['status']); ?></span>
            </div>
        </div>
        
        <?php if (!empty($pesanan['catatan'])): ?>
        <!-- Catatan -->
        <div class="note-box">
            <h4 style="color: #856404; margin-top: 0;">CATATAN</h4>
            <p><?php echo nl2br(htmlspecialchars($pesanan['catatan'])); ?></p>
        </div>
        <?php endif; ?>
    </div>
    
    <script>
    // Auto print ketika halaman dimuat (opsional)
    window.onload = function() {
        // Opsional: auto print setelah 1 detik
        // setTimeout(function() {
        //     window.print();
        // }, 1000);
    };
    
    // After print, kembali ke halaman sebelumnya
    window.onafterprint = function() {
        // Opsional: close window setelah print
        // window.close();
    };
    </script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>