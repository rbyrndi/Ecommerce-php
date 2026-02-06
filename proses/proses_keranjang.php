<?php
session_start();
include '../config/koneksi.php';

// Cek Login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_POST['tambah'])) {
    $id_user   = $_SESSION['id_user'];
    $id_barang = $_POST['id_barang'];
    $qty_beli  = $_POST['qty'];

    // 1. Cek dulu, apakah barang ini SUDAH ADA di keranjang user tersebut?
    $cek = mysqli_query($koneksi, "SELECT * FROM keranjang41 WHERE id_user='$id_user' AND id_barang='$id_barang'");
    
    if (mysqli_num_rows($cek) > 0) {
        // Jika SUDAH ADA, kita update jumlahnya saja (Qty lama + Qty baru)
        $data_lama = mysqli_fetch_assoc($cek);
        $qty_baru  = $data_lama['qty'] + $qty_beli;

        // Cek stok dulu biar tidak overload (Opsional tapi bagus)
        // ... (Logika cek stok bisa ditambahkan disini)

        $query = "UPDATE keranjang41 SET qty='$qty_baru' WHERE id_keranjang='" . $data_lama['id_keranjang'] . "'";
    } else {
        // Jika BELUM ADA, insert data baru
        $query = "INSERT INTO keranjang41 (id_user, id_barang, qty) VALUES ('$id_user', '$id_barang', '$qty_beli')";
    }

    // Eksekusi
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../user/keranjang.php"); // Redirect langsung ke halaman keranjang
    } else {
        echo "<script>alert('Gagal masuk keranjang!'); window.location.href='../user/dashboard.php';</script>";
    }
}
?>