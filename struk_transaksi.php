<?php
require 'config/koneksi.php';
include 'header.php';

$id = $_GET['id'];

$transaksi = $koneksi->query("SELECT * FROM transaksi WHERE id_transaksi='$id'")->fetch_assoc();

$detail = $koneksi->query("
    SELECT transaksi_detail.*, barang.nama_barang 
    FROM transaksi_detail 
    JOIN barang ON barang.id_barang = transaksi_detail.id_barang
    WHERE transaksi_detail.id_transaksi='$id'
");
?>

<div class="content">
    <div class="animated fadeIn">

        <div class="col-lg-6 offset-lg-3">

            <div class="card">
                <div class="card-header">
                    <strong>Struk Transaksi</strong>
                </div>

                <div class="card-body">

                    <p><b>ID Transaksi:</b> <?= $id ?></p>
                    <p><b>Tanggal:</b> <?= $transaksi['tanggal'] ?></p>

                    <table class="table table-bordered">
                        <tr>
                            <th>Barang</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>

                        <?php while($row = $detail->fetch_assoc()){ ?>
                        <tr>
                            <td><?= $row['nama_barang'] ?></td>
                            <td><?= $row['qty'] ?></td>
                            <td><?= number_format($row['harga']) ?></td>
                            <td><?= number_format($row['subtotal']) ?></td>
                        </tr>
                        <?php } ?>
                    </table>

                    <h4>Total: Rp <?= number_format($transaksi['total']) ?></h4>

                    <a href="transaksi.php" class="btn btn-primary btn-block">Transaksi Baru</a>

                </div>
            </div>

        </div>

    </div>
</div>

<?php include 'footer.php'; ?>
