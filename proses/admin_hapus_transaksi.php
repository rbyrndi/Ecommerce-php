<?php
include '../config/koneksi.php';
$id = $_GET['id'];

// Hapus data di tabel detail dulu (Child), baru tabel transaksi (Parent)
// Tapi karena kita sudah set ON DELETE CASCADE di database (opsional), biasanya hapus parent saja cukup.
// Untuk aman, kita hapus parent saja:
mysqli_query($koneksi, "DELETE FROM transaksi41 WHERE id_transaksi='$id'");

header("location:../admin/riwayat_transaksi.php");
?>