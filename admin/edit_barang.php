<?php
session_start();
include '../config/koneksi.php';

// Cek admin
if ($_SESSION['role'] != 'admin') {
    header("location:../login.php");
    exit();
}

// Ambil ID dari URL
$id_barang = $_GET['id'];

// Ambil data barang yang mau diedit
$query = mysqli_query($koneksi, "SELECT * FROM barang41 WHERE id_barang='$id_barang'");
$data  = mysqli_fetch_assoc($query);

// Jika ID ngawur/tidak ditemukan, kembalikan ke tabel
if (mysqli_num_rows($query) < 1) {
    header("location:data_barang.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Edit Data Barang</h5>
        </div>
        <div class="card-body">
            <form action="../proses/admin_edit_barang.php" method="POST" enctype="multipart/form-data">
                
                <input type="hidden" name="id_barang" value="<?php echo $data['id_barang']; ?>">
                <input type="hidden" name="foto_lama" value="<?php echo $data['gambar']; ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" value="<?php echo $data['nama_barang']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="Elektronik" <?php if($data['kategori']=='Elektronik') echo 'selected'; ?>>Elektronik</option>
                            <option value="Pakaian" <?php if($data['kategori']=='Pakaian') echo 'selected'; ?>>Pakaian</option>
                            <option value="Makanan" <?php if($data['kategori']=='Makanan') echo 'selected'; ?>>Makanan</option>
                            <option value="Aksesoris" <?php if($data['kategori']=='Aksesoris') echo 'selected'; ?>>Aksesoris</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="<?php echo $data['harga']; ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?php echo $data['stok']; ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Berat (Gram)</label>
                        <input type="number" name="berat" class="form-control" value="<?php echo $data['berat']; ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="d-block">Kondisi Barang</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="kondisi" value="Baru" <?php if($data['kondisi']=='Baru') echo 'checked'; ?>>
                        <label class="form-check-label">Baru</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="kondisi" value="Bekas" <?php if($data['kondisi']=='Bekas') echo 'checked'; ?>>
                        <label class="form-check-label">Bekas</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required><?php echo $data['deskripsi']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Foto Produk</label><br>
                    <img src="../assets/img/<?php echo $data['gambar']; ?>" width="100" class="mb-2 rounded">
                    <input type="file" name="gambar" class="form-control">
                    <small class="text-danger">*Biarkan kosong jika tidak ingin mengganti foto</small>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" name="update" class="btn btn-warning">Update Data</button>
                    <a href="data_barang.php" class="btn btn-secondary">Batal</a>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>