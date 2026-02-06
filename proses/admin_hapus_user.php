<?php
include '../config/koneksi.php';
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM user41 WHERE id_user='$id'");
header("location:../admin/data_user.php");
?>