<?php
session_start();
// Cek keamanan: Hanya admin yang boleh masuk
if ($_SESSION['role'] != 'admin') {
    header("location:../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Barang - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Admin Panel - Dina Fauzi 41</a>
        <a href="../proses/logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mb-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Form Input Data Barang</h5>
        </div>
        <div class="card-body">
            <form action="../proses/admin_input_barang.php" method="POST" enctype="multipart/form-data">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Elektronik">Elektronik</option>
                            <option value="Pakaian">Pakaian</option>
                            <option value="Makanan">Makanan</option>
                            <option value="Aksesoris">Aksesoris</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Stok Awal</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label>Berat (Gram)</label>
                        <input type="number" name="berat" class="form-control" required placeholder="Contoh: 500">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="d-block">Kondisi Barang</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="kondisi" value="Baru" checked>
                        <label class="form-check-label">Baru</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="kondisi" value="Bekas">
                        <label class="form-check-label">Bekas</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Deskripsi Lengkap</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label>Foto Produk</label>
                    <input type="file" name="gambar" class="form-control" accept=".jpg, .jpeg, .png" required>
                    <small class="text-muted">Format: JPG/PNG, Maksimal 2MB</small>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan Produk</button>
                    <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>