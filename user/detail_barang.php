<?php 
session_start();
include '../config/koneksi.php';

if($_SESSION['role'] != 'user'){ header("location:../login.php"); exit(); }

// Ambil ID Barang
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM barang41 WHERE id_barang='$id'");
$data  = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail - <?php echo $data['nama_barang']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

    <?php include '../layout/navbar.php'; ?>

    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail Produk</li>
            </ol>
        </nav>

        <div class="card shadow border-0">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-5">
                        <img src="../assets/img/<?php echo $data['gambar']; ?>" class="img-fluid rounded shadow-sm w-100">
                    </div>

                    <div class="col-md-7">
                        <h2 class="fw-bold"><?php echo $data['nama_barang']; ?></h2>
                        <h3 class="text-primary fw-bold my-3">Rp <?php echo number_format($data['harga'], 0, ',', '.'); ?></h3>
                        
                        <hr>
                        
                        <p class="lead" style="font-size: 16px;"><?php echo nl2br($data['deskripsi']); ?></p>
                        
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item bg-transparent"><strong>Kategori:</strong> <?php echo $data['kategori']; ?></li>
                                    <li class="list-group-item bg-transparent"><strong>Berat:</strong> <?php echo $data['berat']; ?> Gram</li>
                                    <li class="list-group-item bg-transparent"><strong>Kondisi:</strong> <span class="badge bg-secondary"><?php echo $data['kondisi']; ?></span></li>
                                    <li class="list-group-item bg-transparent"><strong>Stok:</strong> <?php echo $data['stok']; ?> pcs</li>
                                </ul>
                            </div>
                        </div>

                        <hr>

                        <form action="../proses/proses_keranjang.php" method="POST" class="mt-3">
                            <input type="hidden" name="id_barang" value="<?php echo $data['id_barang']; ?>">
                            
                            <div class="row align-items-end">
                                <div class="col-md-4">
                                    <label class="fw-bold mb-1">Jumlah Beli</label>
                                    <input type="number" name="qty" class="form-control" value="1" min="1" max="<?php echo $data['stok']; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" name="tambah" class="btn btn-success w-100">
                                        <i class="fas fa-cart-plus me-2"></i> Masukkan Keranjang
                                    </button>
                                </div>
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