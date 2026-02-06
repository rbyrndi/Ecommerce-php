<?php 
session_start();
include '../config/koneksi.php';

if($_SESSION['role'] != 'user'){ header("location:../login.php"); exit(); }

$id_user = $_SESSION['id_user'];

// Query JOIN: Ambil data keranjang + data barangnya
$query = mysqli_query($koneksi, "SELECT keranjang41.*, barang41.nama_barang, barang41.harga, barang41.gambar 
                                 FROM keranjang41 
                                 JOIN barang41 ON keranjang41.id_barang = barang41.id_barang
                                 WHERE keranjang41.id_user='$id_user'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

    <?php include '../layout/navbar.php'; ?>

    <div class="container mt-4 mb-5">
        <h2 class="mb-4 fw-bold"><i class="fas fa-shopping-cart me-2"></i>Keranjang Saya</h2>

        <div class="row">
            <div class="col-md-8">
                <div class="card shadow border-0 mb-3">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th class="text-center">Qty</th>
                                        <th>Subtotal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $grand_total = 0;
                                    if(mysqli_num_rows($query) > 0) {
                                        while($data = mysqli_fetch_assoc($query)) { 
                                            $subtotal = $data['harga'] * $data['qty'];
                                            $grand_total += $subtotal;
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="../assets/img/<?php echo $data['gambar']; ?>" width="60" class="rounded me-3">
                                                <div>
                                                    <h6 class="mb-0 fw-bold"><?php echo $data['nama_barang']; ?></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Rp <?php echo number_format($data['harga'],0,',','.'); ?></td>
                                        <td class="text-center"><?php echo $data['qty']; ?></td>
                                        <td class="fw-bold text-primary">Rp <?php echo number_format($subtotal,0,',','.'); ?></td>
                                        <td>
                                            <a href="../proses/hapus_keranjang.php?id=<?php echo $data['id_keranjang']; ?>" 
                                               class="btn btn-danger btn-sm rounded-circle"
                                               onclick="return confirm('Hapus barang ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } 
                                    } else { ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="fas fa-shopping-basket fa-3x mb-3"></i><br>
                                                Keranjang Anda masih kosong. <br>
                                                <a href="dashboard.php" class="btn btn-primary btn-sm mt-2">Belanja Sekarang</a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <a href="dashboard.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Lanjut Belanja</a>
            </div>

            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-header bg-white fw-bold">Ringkasan Pesanan</div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Harga</span>
                            <span class="fw-bold">Rp <?php echo number_format($grand_total,0,',','.'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Ongkos Kirim</span>
                            <span class="text-success">Gratis</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold h5">Total Bayar</span>
                            <span class="fw-bold h5 text-primary">Rp <?php echo number_format($grand_total,0,',','.'); ?></span>
                        </div>

                        <?php if($grand_total > 0) { ?>
                            <a href="../proses/proses_checkout.php" class="btn btn-primary w-100 py-2 fw-bold" onclick="return confirm('Apakah Anda yakin ingin Checkout pesanan ini?')">
                                <i class="fas fa-money-bill-wave me-2"></i> CHECKOUT SEKARANG
                            </a>
                        <?php } else { ?>
                            <button class="btn btn-secondary w-100 py-2" disabled>CHECKOUT SEKARANG</button>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php include '../layout/footer.php'; ?>
</body>
</html>