<?php
// 1. Mengaktifkan session php
session_start();

// 2. Menghapus semua session
session_destroy();

// 3. Mengalihkan halaman kembali ke halaman login
// Tambahkan parameter ?pesan=logout biar bisa kita tangkap di login.php
header("location:../login.php?pesan=logout");
?>