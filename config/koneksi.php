<?php
$host       = "localhost";
$user       = "root";
$pass       = "";
$db_name    = "dinafauzi41"; // Sesuai nama database + NIM 41

// Melakukan koneksi ke database
$koneksi = mysqli_connect($host, $user, $pass, $db_name);

// Cek apakah koneksi berhasil atau gagal
if (!$koneksi) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
} else {
    // echo "Koneksi Database Berhasil";
}
?>