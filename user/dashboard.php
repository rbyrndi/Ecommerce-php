<?php 
session_start();
include '../config/koneksi.php';

// Cek Login User
if($_SESSION['role'] != 'user'){
    header("location:../login.php?pesan=belum_login");
}

// Ambil data barang
$query = mysqli_query($koneksi, "SELECT * FROM barang41 ORDER BY id_barang DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Produk - DinaStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="../assets/css/style.css" rel="stylesheet">
    
    <style>
        /* CSS Khusus Halaman ini untuk mengatur tinggi gambar produk */
        .img-product { 
            height: 220px; 
            object-fit: cover; 
            width: 100%;
            border-bottom: 1px solid #f0f0f0;
        }
    </style>
</head>
<body class="bg-light">

    <?php include '../layout/navbar.php'; ?>

    <div class="container mb-5">
        
        <div class="hero-banner shadow-sm">
            <h1 class="display-4 fw-bold">Koleksi Terbaru 2026</h1>
            <p class="lead mb-4">Temukan barang impian Anda dengan kualitas terbaik dan harga terjangkau.</p>
            <a href="#katalog" class="btn btn-light btn-lg text-primary fw-bold shadow-sm rounded-pill px-5">
                Belanja Sekarang
            </a>
        </div>

        <div id="katalog" class="d-flex justify-content-between align-items-center mb-4 pt-4">
            <div>
                <h3 class="fw-bold text-dark border-start border-5 border-primary ps-3">Produk Pilihan</h3>
                <p class="text-muted small ms-3 mb-0">Menampilkan produk terbaru yang tersedia</p>
            </div>
            
            <div class="dropdown">
                <button class="btn btn-outline-secondary btn-sm dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-filter me-1"></i> Kategori
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li><a class="dropdown-item" href="#">Semua Kategori</a></li>
                    <li><a class="dropdown-item" href="#">Elektronik</a></li>
                    <li><a class="dropdown-item" href="#">Pakaian</a></li>
                    <li><a class="dropdown-item" href="#">Makanan</a></li>
                </ul>
            </div>
        </div>

        <div class="row">
            <?php while($data = mysqli_fetch_assoc($query)) { ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card h-100">
                        
                        <div class="position-relative">
                            <img src="../assets/img/<?php echo $data['gambar']; ?>" class="card-img-top img-product" alt="<?php echo $data['nama_barang']; ?>">
                            <span class="position-absolute top-0 end-0 badge bg-primary m-2 rounded-pill">
                                <?php echo $data['kategori']; ?>
                            </span>
                        </div>
                        
                        <div class="card-body d-flex flex-column p-3">
                            <h6 class="card-title fw-bold text-dark mb-1"><?php echo $data['nama_barang']; ?></h6>
                            <div class="mb-2">
                                <small class="text-warning">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </small>
                                <small class="text-muted ms-1">(4.5)</small>
                            </div>
                            
                            <h5 class="text-primary fw-bold mb-3">Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></h5>
                            
                            <div class="mt-auto d-grid gap-2">
                                <a href="detail_barang.php?id=<?php echo $data['id_barang']; ?>" class="btn btn-outline-primary btn-sm rounded-pill">
                                    Detail
                                </a>
                                <a href="detail_barang.php?id=<?php echo $data['id_barang']; ?>" class="btn btn-primary btn-sm rounded-pill text-white shadow-sm">
                                    <i class="fas fa-cart-plus me-1"></i> Beli
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
            
            <?php if(mysqli_num_rows($query) == 0) { ?>
                <div class="col-12 text-center py-5">
                    <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-2130356-1800917.png" width="200" style="opacity: 0.7;">
                    <h4 class="mt-3 fw-bold text-muted">Belum ada produk.</h4>
                    <p class="text-muted">Silakan kembali lagi nanti.</p>
                </div>
            <?php } ?>
        </div>
    </div>

    <?php include '../layout/footer.php'; ?>
</body>
</html>