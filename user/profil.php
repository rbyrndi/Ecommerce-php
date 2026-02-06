<?php 
session_start();
include '../config/koneksi.php';

// Cek Login User
if($_SESSION['role'] != 'user'){
    header("location:../login.php?pesan=belum_login");
}

$id_user = $_SESSION['id_user'];
// Ambil data user terbaru dari database
$query = mysqli_query($koneksi, "SELECT * FROM user41 WHERE id_user='$id_user'");
$data  = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

    <?php include '../layout/navbar.php'; ?>

    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i>Profil Saya</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <form action="../proses/user_update_profil.php" method="POST">
                            <input type="hidden" name="id_user" value="<?php echo $data['id_user']; ?>">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" name="username" class="form-control" value="<?php echo $data['username']; ?>" readonly style="background-color: #e9ecef;">
                                    <small class="text-muted">Username tidak bisa diganti</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control" value="<?php echo $data['nama_lengkap']; ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="<?php echo $data['email']; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No. Handphone</label>
                                    <input type="number" name="no_hp" class="form-control" value="<?php echo $data['no_hp']; ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" class="form-control" value="<?php echo $data['tgl_lahir']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="3" required><?php echo $data['alamat']; ?></textarea>
                            </div>

                            <hr>
                            <h6 class="text-danger mb-3">Ganti Password (Opsional)</h6>
                            <div class="mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                                <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
<?php include '../layout/footer.php'; ?>
</body>
</html>