<?php
// Panggil koneksi database
// Menggunakan ../ karena file ini ada di dalam folder 'proses'
include '../config/koneksi.php';

// Cek apakah tombol register sudah ditekan
if (isset($_POST['register'])) {

    // Ambil data dari form
    $username     = $_POST['username'];
    $password     = $_POST['password'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $email        = $_POST['email'];
    $no_hp        = $_POST['no_hp'];
    $alamat       = $_POST['alamat'];
    $tgl_lahir    = $_POST['tgl_lahir'];

    // Enkripsi password (Wajib untuk keamanan!)
    // Kita gunakan password_hash() bawaan PHP
    $pass_enkripsi = password_hash($password, PASSWORD_DEFAULT);

    // Query Insert ke tabel user41
    $query = "INSERT INTO user41 (username, password, nama_lengkap, email, no_hp, alamat, tgl_lahir) 
              VALUES ('$username', '$pass_enkripsi', '$nama_lengkap', '$email', '$no_hp', '$alamat', '$tgl_lahir')";

    // Eksekusi Query
    $result = mysqli_query($koneksi, $query);

    // Cek keberhasilan
    if ($result) {
        echo "<script>
                alert('Pendaftaran Berhasil! Silakan Login.');
                window.location.href = '../login.php';
              </script>";
    } else {
        echo "<script>
                alert('Pendaftaran Gagal! Error: " . mysqli_error($koneksi) . "');
                window.location.href = '../register.php';
              </script>";
    }
} else {
    // Jika orang coba akses file ini langsung tanpa lewat form
    header("Location: ../register.php");
}
