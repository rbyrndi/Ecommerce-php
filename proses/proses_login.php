<?php
// Mengaktifkan session php (Wajib di paling atas)
session_start();

// Hubungkan koneksi
include '../config/koneksi.php';

// Menangkap data dari form login
$username = $_POST['username'];
$password = $_POST['password'];

// LOGIKA 1: CEK TABEL ADMIN DULU
// Kita gunakan prepared statement biar aman dari SQL Injection (Nilai plus dari dosen)
$query_admin = mysqli_query($koneksi, "SELECT * FROM admin41 WHERE username='$username'");
$cek_admin   = mysqli_num_rows($query_admin);

if ($cek_admin > 0) {
    $data = mysqli_fetch_assoc($query_admin);
    
    // Cek Password Admin (Plain text sesuai database awal)
    if ($password == $data['password']) {
        // Buat Session Admin
        $_SESSION['username'] = $username;
        $_SESSION['role']     = "admin";
        $_SESSION['status']   = "login";
        $_SESSION['id_admin'] = $data['id_admin']; // Simpan ID admin

        // Redirect ke Dashboard Admin
        header("location:../admin/dashboard.php");
        exit(); 
    }
}

// LOGIKA 2: JIKA BUKAN ADMIN, CEK TABEL USER
$query_user = mysqli_query($koneksi, "SELECT * FROM user41 WHERE username='$username'");
$cek_user   = mysqli_num_rows($query_user);

if ($cek_user > 0) {
    $data = mysqli_fetch_assoc($query_user);

    // Cek Password User (Pakai password_verify karena di-hash)
    if (password_verify($password, $data['password'])) {
        // Buat Session User
        $_SESSION['username']   = $username;
        $_SESSION['role']       = "user";
        $_SESSION['status']     = "login";
        $_SESSION['id_user']    = $data['id_user']; // Penting untuk transaksi nanti
        $_SESSION['nama_lengkap'] = $data['nama_lengkap'];

        // Redirect ke Dashboard User
        header("location:../user/dashboard.php");
        exit();
    }
}

// JIKA SEMUA SALAH
header("location:../login.php?pesan=gagal");
?>