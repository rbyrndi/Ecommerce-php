<?php
session_start();
include '../config/koneksi.php';

if (isset($_POST['update'])) {
    $id_user      = $_POST['id_user'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $email        = $_POST['email'];
    $no_hp        = $_POST['no_hp'];
    $tgl_lahir    = $_POST['tgl_lahir'];
    $alamat       = $_POST['alamat'];
    $password     = $_POST['password'];

    // Cek apakah user mengisi password baru?
    if (!empty($password)) {
        // Jika isi password, maka enkripsi dan update semua
        $pass_hash = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "UPDATE user41 SET 
                    nama_lengkap='$nama_lengkap',
                    email='$email',
                    no_hp='$no_hp',
                    tgl_lahir='$tgl_lahir',
                    alamat='$alamat',
                    password='$pass_hash'
                  WHERE id_user='$id_user'";
    } else {
        // Jika password kosong, update data diri saja (Password lama aman)
        $query = "UPDATE user41 SET 
                    nama_lengkap='$nama_lengkap',
                    email='$email',
                    no_hp='$no_hp',
                    tgl_lahir='$tgl_lahir',
                    alamat='$alamat'
                  WHERE id_user='$id_user'";
    }

    $result = mysqli_query($koneksi, $query);

    if ($result) {
        // Update session nama juga biar navbar langsung berubah
        $_SESSION['nama_lengkap'] = $nama_lengkap;
        
        echo "<script>
                alert('Profil Berhasil Diperbarui!');
                window.location.href = '../user/profil.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal Update Profil: " . mysqli_error($koneksi) . "');
                window.location.href = '../user/profil.php';
              </script>";
    }

} else {
    header("Location: ../user/profil.php");
}
?>