<?php
session_start();
include '../config/koneksi.php';

if ($_SESSION['role'] != 'admin') { header("location:../login.php"); exit(); }

$id_user = $_GET['id'];
$query   = mysqli_query($koneksi, "SELECT * FROM user41 WHERE id_user='$id_user'");
$data    = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow">
            <div class="card-header bg-warning">
                <h5 class="mb-0">Edit Data User</h5>
            </div>
            <div class="card-body">
                <form action="../proses/admin_edit_user.php" method="POST">
                    <input type="hidden" name="id_user" value="<?php echo $data['id_user']; ?>">
                    
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="<?php echo $data['nama_lengkap']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="<?php echo $data['username']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $data['email']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control" value="<?php echo $data['no_hp']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Password Baru <small class="text-danger">(Isi jika ingin mereset password user)</small></label>
                        <input type="password" name="password" class="form-control" placeholder="Biarkan kosong jika tidak diganti">
                    </div>

                    <button type="submit" name="update_user" class="btn btn-warning w-100">Simpan Perubahan</button>
                    <a href="data_user.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                </form>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>