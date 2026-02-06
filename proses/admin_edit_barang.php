<?php
include '../config/koneksi.php';

if (isset($_POST['update'])) {
    // 1. Tangkap Data Text
    $id_barang   = $_POST['id_barang'];
    $foto_lama   = $_POST['foto_lama']; // Nama file lama
    
    $nama_barang = $_POST['nama_barang'];
    $kategori    = $_POST['kategori'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];
    $berat       = $_POST['berat'];
    $kondisi     = $_POST['kondisi'];
    $deskripsi   = $_POST['deskripsi'];

    // 2. Cek apakah admin upload gambar baru?
    // Error 4 artinya tidak ada file yang diupload
    if ($_FILES['gambar']['error'] === 4) {
        $gambar = $foto_lama; // Pakai nama file lama
    } else {
        // Jika ada gambar baru, lakukan proses upload
        $foto_nama = $_FILES['gambar']['name'];
        $foto_tmp  = $_FILES['gambar']['tmp_name'];
        
        $gambar = rand() . '_' . $foto_nama; // Nama baru
        
        // Upload file baru
        move_uploaded_file($foto_tmp, '../assets/img/' . $gambar);

        // Hapus file lama dari folder agar hemat penyimpanan
        // Cek dulu apakah file lama ada
        if (file_exists('../assets/img/' . $foto_lama)) {
            unlink('../assets/img/' . $foto_lama);
        }
    }

    // 3. Update Database
    $query = "UPDATE barang41 SET 
                nama_barang = '$nama_barang',
                harga       = '$harga',
                stok        = '$stok',
                kategori    = '$kategori',
                deskripsi   = '$deskripsi',
                gambar      = '$gambar',
                berat       = '$berat',
                kondisi     = '$kondisi'
              WHERE id_barang = '$id_barang'";

    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
                alert('Data Berhasil Diupdate!');
                window.location.href = '../admin/data_barang.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal Update: " . mysqli_error($koneksi) . "');
                window.location.href = '../admin/data_barang.php';
              </script>";
    }

} else {
    header("Location: ../admin/data_barang.php");
}
?>