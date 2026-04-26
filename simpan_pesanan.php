<?php
session_start();
require 'config/koneksi.php';

// Cek jika bukan POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Ambil data dari POST
$nama_kasir = isset($_POST['namaKasir']) ? $koneksi->real_escape_string(trim($_POST['namaKasir'])) : '';
$nama_pelanggan = isset($_POST['namaPelanggan']) ? $koneksi->real_escape_string(trim($_POST['namaPelanggan'])) : '';
$telepon_pelanggan = isset($_POST['teleponPelanggan']) ? $koneksi->real_escape_string(trim($_POST['teleponPelanggan'])) : '';
$email_pelanggan = isset($_POST['emailPelanggan']) ? $koneksi->real_escape_string(trim($_POST['emailPelanggan'])) : '';
$alamat_pelanggan = isset($_POST['alamatPelanggan']) ? $koneksi->real_escape_string(trim($_POST['alamatPelanggan'])) : '';
$metode_pembayaran = isset($_POST['metodePembayaran']) ? $koneksi->real_escape_string(trim($_POST['metodePembayaran'])) : 'tunai';
$uang_diterima = isset($_POST['uangDiterima']) ? floatval($_POST['uangDiterima']) : 0;
$total_nilai = isset($_POST['total_nilai']) ? floatval($_POST['total_nilai']) : 0;
$catatan = isset($_POST['catatanPesanan']) ? $koneksi->real_escape_string(trim($_POST['catatanPesanan'])) : '';

// Validasi data wajib
if (empty($nama_kasir)) {
    echo json_encode(['success' => false, 'message' => 'Nama kasir wajib diisi']);
    exit;
}

if (empty($nama_pelanggan)) {
    echo json_encode(['success' => false, 'message' => 'Nama pelanggan wajib diisi']);
    exit;
}

// Hitung kembalian
$kembalian = 0;
if ($metode_pembayaran === 'tunai') {
    $kembalian = max($uang_diterima - $total_nilai, 0);
    if ($uang_diterima > 0 && $uang_diterima < $total_nilai) {
        $kekurangan = $total_nilai - $uang_diterima;
        echo json_encode(['success' => false, 'message' => 'Uang diterima kurang dari total harga. Kekurangan: Rp ' . number_format($kekurangan, 0, ',', '.')]);
        exit;
    }
}

// Generate nomor pesanan
$nomor_pesanan = 'TRX-' . date('YmdHis') . rand(100, 999);

// Mulai transaksi
$koneksi->begin_transaction();

try {
    // =============== SIMPAN PELANGGAN ===============
    $id_pelanggan = null;
    
    // Cek apakah pelanggan sudah ada
    $check_sql = "SELECT id_pelanggan FROM pelanggan WHERE nama_pelanggan = ? LIMIT 1";
    $check_stmt = $koneksi->prepare($check_sql);
    $check_stmt->bind_param("s", $nama_pelanggan);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        // Pelanggan sudah ada, ambil ID-nya
        $row = $check_result->fetch_assoc();
        $id_pelanggan = $row['id_pelanggan'];
        
        // Update data pelanggan jika ada informasi baru
        if (!empty($telepon_pelanggan) || !empty($email_pelanggan) || !empty($alamat_pelanggan)) {
            $update_sql = "UPDATE pelanggan SET 
                          telepon = COALESCE(NULLIF(?, ''), telepon),
                          email = COALESCE(NULLIF(?, ''), email),
                          alamat = COALESCE(NULLIF(?, ''), alamat)
                          WHERE id_pelanggan = ?";
            $update_stmt = $koneksi->prepare($update_sql);
            $update_stmt->bind_param("sssi", 
                $telepon_pelanggan, 
                $email_pelanggan, 
                $alamat_pelanggan,
                $id_pelanggan
            );
            $update_stmt->execute();
            $update_stmt->close();
        }
    } else {
        // Pelanggan baru, simpan ke database
        $insert_sql = "INSERT INTO pelanggan (nama_pelanggan, telepon, email, alamat, created_at) 
                      VALUES (?, ?, ?, ?, NOW())";
        $insert_stmt = $koneksi->prepare($insert_sql);
        $insert_stmt->bind_param("ssss", 
            $nama_pelanggan, 
            $telepon_pelanggan, 
            $email_pelanggan, 
            $alamat_pelanggan
        );
        
        if ($insert_stmt->execute()) {
            $id_pelanggan = $insert_stmt->insert_id;
        }
        $insert_stmt->close();
    }
    $check_stmt->close();
    // =============== END SIMPAN PELANGGAN ===============
    
    // Simpan ke tabel pesanan
    $query_pesanan = "INSERT INTO pesanan (
        nomor_pesanan,
        nama_kasir,
        nama_pelanggan,
        telepon_pelanggan,
        email_pelanggan,
        alamat_pelanggan,
        metode_pembayaran,
        uang_diterima,
        total_harga,
        kembalian,
        catatan,
        created_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt_pesanan = $koneksi->prepare($query_pesanan);
    $stmt_pesanan->bind_param(
        "sssssssddss",
        $nomor_pesanan,
        $nama_kasir,
        $nama_pelanggan,
        $telepon_pelanggan,
        $email_pelanggan,
        $alamat_pelanggan,
        $metode_pembayaran,
        $uang_diterima,
        $total_nilai,
        $kembalian,
        $catatan
    );
    
    if (!$stmt_pesanan->execute()) {
        throw new Exception("Gagal menyimpan pesanan: " . $stmt_pesanan->error);
    }
    
    $id_pesanan = $koneksi->insert_id;
    $stmt_pesanan->close();
    
    // Simpan detail pesanan
    $items = json_decode($_POST['items'], true);
    
    if (is_array($items)) {
        $query_detail = "INSERT INTO detail_pesanan (
            id_pesanan,
            id_barang,
            nama_barang,
            harga_satuan,
            qty,
            subtotal,
            created_at
        ) VALUES (?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt_detail = $koneksi->prepare($query_detail);
        
        foreach ($items as $item) {
            $id_barang = intval($item['id']);
            $nama_barang = $koneksi->real_escape_string($item['nama']);
            $harga_satuan = floatval($item['harga']);
            $qty = intval($item['qty']);
            $subtotal = $harga_satuan * $qty;
            
            $stmt_detail->bind_param(
                "iisdid",
                $id_pesanan,
                $id_barang,
                $nama_barang,
                $harga_satuan,
                $qty,
                $subtotal
            );
            
            if (!$stmt_detail->execute()) {
                throw new Exception("Gagal menyimpan detail pesanan: " . $stmt_detail->error);
            }
            
            // Update stok barang
            $query_update_stok = "UPDATE barang SET stok = stok - ? WHERE id_barang = ? AND stok >= ?";
            $stmt_update = $koneksi->prepare($query_update_stok);
            $stmt_update->bind_param("iii", $qty, $id_barang, $qty);
            
            if (!$stmt_update->execute() || $stmt_update->affected_rows == 0) {
                throw new Exception("Stok barang '" . $nama_barang . "' tidak mencukupi");
            }
            
            $stmt_update->close();
        }
        
        $stmt_detail->close();
    }
    
    // Commit transaksi
    $koneksi->commit();
    
    // Response sukses
    echo json_encode([
        'success' => true,
        'message' => 'Pesanan berhasil disimpan',
        'nomor_pesanan' => $nomor_pesanan,
        'id_pesanan' => $id_pesanan,
        'id_pelanggan' => $id_pelanggan,
        'nama_pelanggan' => $nama_pelanggan,
        'total_harga' => $total_nilai,
        'kembalian' => $kembalian
    ]);
    
} catch (Exception $e) {
    // Rollback jika ada error
    $koneksi->rollback();
    
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>