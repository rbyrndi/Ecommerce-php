<?php
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    // 1. Tangkap Data Form (Selain Gambar)
    $nama_barang = $_POST['nama_barang'];
    $kategori    = $_POST['kategori'];
    $harga       = $_POST['harga'];
    $stok        = $_POST['stok'];
    $berat       = $_POST['berat'];
    $kondisi     = $_POST['kondisi'];
    $deskripsi   = $_POST['deskripsi'];

    // 2. Proses Upload Gambar
    $foto_nama = $_FILES['gambar']['name'];
    $foto_tmp  = $_FILES['gambar']['tmp_name'];
    
    // Buat nama file unik agar tidak bentrok (tambah angka acak + waktu)
    // Contoh hasil: 123456_sepatu.jpg
    $nama_baru = rand() . '_' . $foto_nama;
    
    // Tentukan folder tujuan (harus ada folder assets/img dulu!)
    $lokasi_upload = '../assets/img/' . $nama_baru;

    // Coba pindahkan file
    if (move_uploaded_file($foto_tmp, $lokasi_upload)) {
        
        // 3. Jika upload sukses, baru INSERT ke Database
        $query = "INSERT INTO barang41 (nama_barang, harga, stok, kategori, deskripsi, gambar, berat, kondisi) 
                  VALUES ('$nama_barang', '$harga', '$stok', '$kategori', '$deskripsi', '$nama_baru', '$berat', '$kondisi')";
        
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            echo "<script>
                    alert('Data Barang Berhasil Disimpan!');
                    window.location.href = '../admin/dashboard.php'; 
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal simpan ke database: " . mysqli_error($koneksi) . "');
                    window.location.href = '../admin/input_barang.php';
                  </script>";
        }

    } else {
        echo "<script>
                alert('Gagal Upload Gambar! Pastikan folder assets/img tersedia.');
                window.location.href = '../admin/input_barang.php';
              </script>";
    }

} else {
    // Jika akses langsung tanpa tombol simpan
    header("Location: ../admin/input_barang.php");
}
?>