<?php
include '../config/koneksi.php';

if (isset($_POST['update_user'])) {
    $id_user = $_POST['id_user'];
    $nama    = $_POST['nama_lengkap'];
    $user    = $_POST['username'];
    $email   = $_POST['email'];
    $hp      = $_POST['no_hp'];
    $pass    = $_POST['password'];

    // Logika Password: Jika admin isi kolom password, update passwordnya. Jika kosong, pakai yang lama.
    if (!empty($pass)) {
        $pass_hash = password_hash($pass, PASSWORD_DEFAULT);
        $query = "UPDATE user41 SET nama_lengkap='$nama', username='$user', email='$email', no_hp='$hp', password='$pass_hash' WHERE id_user='$id_user'";
    } else {
        $query = "UPDATE user41 SET nama_lengkap='$nama', username='$user', email='$email', no_hp='$hp' WHERE id_user='$id_user'";
    }

    if (mysqli_query($koneksi, $query)) {
        header("location:../admin/data_user.php");
    } else {
        echo "Gagal Update";
    }
}