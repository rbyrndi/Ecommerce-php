<?php
session_start();
include '../config/koneksi.php';

// Cek keamanan
if ($_SESSION['role'] != 'admin') {
    header("location:../login.php");
    exit();
}

// Ambil data barang dari database
$query = mysqli_query($koneksi, "SELECT * FROM barang41 ORDER BY id_barang DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Barang - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 p-0 bg-dark">
                <?php include '../layout/sidebar.php'; ?>
            </div>

            <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4 py-4 bg-light" style="min-height: 100vh;">

                <h2 class="mb-4">Manajemen Produk</h2>

                <div class="card shadow border-0">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Data Semua Barang</h6>
                        <a href="input_barang.php" class="btn btn-primary btn-sm rounded-pill px-3">
                            <i class="fas fa-plus"></i> Tambah Barang
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-dark text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Gambar</th>
                                        <th>Nama Barang</th>
                                        <th>Kategori</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    // Looping data dari database
                                    while ($data = mysqli_fetch_assoc($query)) {
                                    ?>
                                        <tr>
                                            <td class="text-center"><?php echo $no++; ?></td>
                                            <td class="text-center">
                                                <img src="../assets/img/<?php echo $data['gambar']; ?>" width="60" height="60" style="object-fit: cover; border-radius: 5px;">
                                            </td>
                                            <td><?php echo $data['nama_barang']; ?></td>
                                            <td><?php echo $data['kategori']; ?></td>
                                            <td>Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></td>
                                            <td class="text-center"><?php echo $data['stok']; ?></td>
                                            <td class="text-center">
                                                <a href="edit_barang.php?id=<?php echo $data['id_barang']; ?>" class="btn btn-warning btn-sm text-white rounded-pill px-3">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <a href="../proses/admin_hapus_barang.php?id=<?php echo $data['id_barang']; ?>"
                                                    class="btn btn-danger btn-sm rounded-pill px-3"
                                                    onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>

                                    <?php if (mysqli_num_rows($query) == 0) { ?>
                                        <tr>
                                            <td colspan="7" class="text-center py-5 text-muted">Belum ada data barang. Silakan tambah dulu.</td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>