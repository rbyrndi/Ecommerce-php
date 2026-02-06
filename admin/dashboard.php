<?php 
session_start();
include '../config/koneksi.php';

// Cek keamanan
if($_SESSION['role'] != 'admin'){
    header("location:../login.php?pesan=belum_login");
}

// Menghitung Jumlah Data untuk Widget
$barang = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM barang41"));
$user   = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM user41"));
// $transaksi = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM transaksi41")); // Nanti diaktifkan
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Profesional</title>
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
            
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard Overview</h1>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-primary text-white shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-uppercase mb-1">Total Produk</div>
                                    <div class="h3 mb-0 font-weight-bold"><?php echo $barang; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-box fa-2x text-white-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card bg-success text-white shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-uppercase mb-1">Total Pelanggan</div>
                                    <div class="h3 mb-0 font-weight-bold"><?php echo $user; ?></div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-users fa-2x text-white-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card bg-warning text-dark shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-uppercase mb-1">Pesanan Masuk</div>
                                    <div class="h3 mb-0 font-weight-bold">0</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert alert-info shadow-sm">
                <strong>Halo, <?php echo $_SESSION['username']; ?>!</strong> Selamat datang kembali di panel administrasi. 
                Gunakan menu di sebelah kiri untuk mengelola data.
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>