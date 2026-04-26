<?php
session_start();
require 'config/koneksi.php';

$id = $_GET['id'] ?? 0;

$transaksi = $koneksi->query("
    SELECT t.*, p.nama as pelanggan_nama, p.telepon, p.email, p.alamat 
    FROM transaksi t 
    LEFT JOIN pelanggan p ON t.pelanggan_id = p.id_pelanggan 
    WHERE t.id_transaksi = '$id'
")->fetch_assoc();

if (!$transaksi) {
    die("Transaksi tidak ditemukan");
}

$detail = $koneksi->query("
    SELECT d.*, b.nama_barang 
    FROM detail_transaksi d 
    JOIN barang b ON d.barang_id = b.id_barang 
    WHERE d.transaksi_id = '$id'
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $transaksi['no_transaksi'] ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .invoice { max-width: 800px; margin: 0 auto; border: 1px solid #ddd; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .info { margin-bottom: 30px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table th, .table td { border: 1px solid #ddd; padding: 10px; }
        .table th { background: #f5f5f5; }
        .total { text-align: right; }
        .footer { margin-top: 50px; text-align: center; color: #666; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="invoice">
        <div class="header">
            <h1>TOKO YAN</h1>
            <p>Sistem Penjualan Barang</p>
            <h2>INVOICE</h2>
        </div>
        
        <div class="info">
            <table width="100%">
                <tr>
                    <td width="50%">
                        <strong>No. Transaksi:</strong> <?= $transaksi['no_transaksi'] ?><br>
                        <strong>Tanggal:</strong> <?= date('d/m/Y H:i', strtotime($transaksi['tanggal'])) ?>
                    </td>
                    <td width="50%">
                        <strong>Pelanggan:</strong> <?= $transaksi['pelanggan_nama'] ?><br>
                        <strong>Telepon:</strong> <?= $transaksi['telepon'] ?>
                    </td>
                </tr>
            </table>
        </div>
        
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $total = 0;
                while($row = $detail->fetch_assoc()): 
                    $total += $row['subtotal'];
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td><?= $row['qty'] ?></td>
                    <td>Rp <?= number_format($row['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div class="total">
            <table style="margin-left: auto; width: 300px;">
                <tr>
                    <td>Subtotal:</td>
                    <td>Rp <?= number_format($total, 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td>Diskon:</td>
                    <td>Rp <?= number_format($transaksi['diskon'], 0, ',', '.') ?></td>
                </tr>
                <tr style="border-top: 2px solid #000;">
                    <td><strong>Total:</strong></td>
                    <td><strong>Rp <?= number_format($transaksi['total'], 0, ',', '.') ?></strong></td>
                </tr>
                <tr>
                    <td>Uang Diterima:</td>
                    <td>Rp <?= number_format($transaksi['uang_diterima'], 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td>Kembalian:</td>
                    <td>Rp <?= number_format($transaksi['uang_diterima'] - $transaksi['total'], 0, ',', '.') ?></td>
                </tr>
            </table>
        </div>
        
        <div class="footer">
            <p>Terima kasih telah berbelanja di Toko Yan</p>
            <p>Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan</p>
        </div>
        
        <div class="no-print" style="text-align: center; margin-top: 20px;">
            <button onclick="window.print()" class="btn btn-primary">Cetak Invoice</button>
            <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
        </div>
    </div>
</body>
</html>