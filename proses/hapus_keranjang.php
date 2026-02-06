<?php
include '../config/koneksi.php';

$id = $_GET['id'];

// Hapus berdasarkan ID Keranjang
$query = mysqli_query($koneksi, "DELETE FROM keranjang41 WHERE id_keranjang='$id'");

if ($query) {
    header("Location: ../user/keranjang.php");
} else {
    echo "Gagal hapus";
}
?>