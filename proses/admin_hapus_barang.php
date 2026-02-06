<?php
include '../config/koneksi.php';

// Ambil ID dari URL
if (isset($_GET['id'])) {
    $id_barang = $_GET['id'];

    // 1. Ambil nama file gambar dulu sebelum dihapus datanya
    $query_gambar = mysqli_query($koneksi, "SELECT gambar FROM barang41 WHERE id_barang='$id_barang'");
    $data_gambar  = mysqli_fetch_assoc($query_gambar);
    $nama_file    = $data_gambar['gambar'];

    // 2. Hapus file fisik di folder assets/img
    $lokasi_file  = "../assets/img/" . $nama_file;
    if (file_exists($lokasi_file)) {
        unlink($lokasi_file); // unlink = perintah hapus file di PHP
    }

    // 3. Hapus data di database
    $query_hapus = mysqli_query($koneksi, "DELETE FROM barang41 WHERE id_barang='$id_barang'");

    if ($query_hapus) {
        echo "<script>
                alert('Barang Berhasil Dihapus!');
                window.location.href = '../admin/data_barang.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal Hapus Data!');
                window.location.href = '../admin/data_barang.php';
              </script>";
    }
} else {
    header("location:../admin/data_barang.php");
}
?>