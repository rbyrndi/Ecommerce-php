<?php
session_start();
include '../config/koneksi.php';

// Pastikan User Login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// 1. Hitung Total Bayar dulu dari keranjang
$query_keranjang = mysqli_query($koneksi, "SELECT keranjang41.*, barang41.harga 
                                           FROM keranjang41 
                                           JOIN barang41 ON keranjang41.id_barang = barang41.id_barang 
                                           WHERE id_user='$id_user'");

$total_bayar = 0;
while ($k = mysqli_fetch_assoc($query_keranjang)) {
    $total_bayar += ($k['harga'] * $k['qty']);
}

// Jika keranjang kosong, tendang balik
if ($total_bayar == 0) {
    echo "<script>alert('Keranjang kosong!'); window.location.href='../user/dashboard.php';</script>";
    exit();
}

// 2. Simpan ke Tabel TRANSAKSI (Header)
// Status default 'Selesai' (Anggap COD/Bayar ditempat biar simpel)
$query_transaksi = "INSERT INTO transaksi41 (id_user, tgl_transaksi, total_bayar, status) 
                    VALUES ('$id_user', NOW(), '$total_bayar', 'Selesai')";

if (mysqli_query($koneksi, $query_transaksi)) {
    
    // Ambil ID Transaksi yang baru saja dibuat
    $id_transaksi_baru = mysqli_insert_id($koneksi);

    // 3. Pindahkan isi keranjang ke DETAIL TRANSAKSI
    // Kita perlu looping lagi data keranjang yang tadi
    mysqli_data_seek($query_keranjang, 0); // Reset pointer query ke baris pertama

    while ($item = mysqli_fetch_assoc($query_keranjang)) {
        $id_barang = $item['id_barang'];
        $qty       = $item['qty'];
        $harga     = $item['harga']; // Harga saat beli (penting!)

        // Input ke Detail Transaksi
        mysqli_query($koneksi, "INSERT INTO detail_transaksi41 (id_transaksi, id_barang, qty, harga_satuan) 
                                VALUES ('$id_transaksi_baru', '$id_barang', '$qty', '$harga')");

        // 4. KURANGI STOK BARANG (Fitur Penting!)
        mysqli_query($koneksi, "UPDATE barang41 SET stok = stok - $qty WHERE id_barang='$id_barang'");
    }

    // 5. KOSONGKAN KERANJANG User Tersebut
    mysqli_query($koneksi, "DELETE FROM keranjang41 WHERE id_user='$id_user'");

    // Redirect ke Halaman Nota
    echo "<script>
            alert('Transaksi Berhasil! Terima kasih sudah berbelanja.');
            window.location.href = '../user/selesai.php?id=$id_transaksi_baru';
          </script>";

} else {
    echo "Gagal Checkout: " . mysqli_error($koneksi);
}
?>