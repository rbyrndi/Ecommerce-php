<?php
session_start();
include '../config/koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("location:../login.php");
    exit();
}

$query = mysqli_query($koneksi, "SELECT * FROM user41 ORDER BY id_user DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data User - Admin</title>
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
            <h2 class="mb-4">Manajemen Pengguna</h2>
            
            <div class="card shadow border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-success">Daftar Pelanggan Terdaftar</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-success">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>No HP</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($data = mysqli_fetch_assoc($query)) {
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo $data['nama_lengkap']; ?></td>
                                    <td><?php echo $data['username']; ?></td>
                                    <td><?php echo $data['email']; ?></td>
                                    <td><?php echo $data['no_hp']; ?></td>
                                    <td>
                                        <a href="edit_user.php?id=<?php echo $data['id_user']; ?>" class="btn btn-warning btn-sm text-white rounded-pill px-3">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="../proses/admin_hapus_user.php?id=<?php echo $data['id_user']; ?>" 
                                           class="btn btn-danger btn-sm rounded-pill px-3"
                                           onclick="return confirm('Hapus user ini? Data transaksi mereka juga akan hilang.')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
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