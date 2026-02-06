<?php 
session_start();
include '../config/koneksi.php';
if($_SESSION['role'] != 'user'){ header("location:../login.php"); exit(); }

$id_user = $_SESSION['id_user'];
$query   = mysqli_query($koneksi, "SELECT * FROM transaksi41 WHERE id_user='$id_user' ORDER BY tgl_transaksi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

    <?php include '../layout/navbar.php'; ?>

    <div class="container mt-4">
        <h2 class="mb-4 fw-bold">Riwayat Pesanan</h2>

        <div class="card shadow border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Total Bayar</th>
                                <th>Status</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while($data = mysqli_fetch_assoc($query)) { 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo date('d-m-Y H:i', strtotime($data['tgl_transaksi'])); ?></td>
                                <td class="fw-bold">Rp <?php echo number_format($data['total_bayar'], 0, ',', '.'); ?></td>
                                <td><span class="badge bg-success"><?php echo $data['status']; ?></span></td>
                                <td>
                                    <a href="selesai.php?id=<?php echo $data['id_transaksi']; ?>" class="btn btn-info btn-sm text-white btn-sm">
                                        <i class="fas fa-file-invoice"></i> Lihat Nota
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    
                    <?php if(mysqli_num_rows($query) == 0) { echo "<p class='text-center py-3'>Belum ada riwayat belanja.</p>"; } ?>
                </div>
            </div>
        </div>
    </div>
    <?php include '../layout/footer.php'; ?>
</body>
</html>