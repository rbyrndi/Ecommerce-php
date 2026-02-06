<?php
session_start();
include '../config/koneksi.php';

if ($_SESSION['role'] != 'admin') { header("location:../login.php"); exit(); }

// Query JOIN: Mengambil data transaksi + nama user pemilik transaksi tersebut
$query = mysqli_query($koneksi, "SELECT transaksi41.*, user41.nama_lengkap 
                                 FROM transaksi41 
                                 JOIN user41 ON transaksi41.id_user = user41.id_user 
                                 ORDER BY tgl_transaksi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi</title>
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
            <h2 class="mb-4">Riwayat Transaksi</h2>
            
            <div class="card shadow border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Laporan Penjualan</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID Transaksi</th>
                                    <th>Tanggal</th>
                                    <th>Nama Pelanggan</th>
                                    <th>Total Bayar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($query) > 0) { 
                                    while ($data = mysqli_fetch_assoc($query)) { ?>
                                    <tr>
                                        <td>#TRX-<?php echo $data['id_transaksi']; ?></td>
                                        <td><?php echo $data['tgl_transaksi']; ?></td>
                                        <td><?php echo $data['nama_lengkap']; ?></td>
                                        <td>Rp <?php echo number_format($data['total_bayar'],0,',','.'); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo ($data['status'] == 'Selesai') ? 'success' : 'warning'; ?>">
                                                <?php echo $data['status']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="../proses/admin_hapus_transaksi.php?id=<?php echo $data['id_transaksi']; ?>" 
                                               class="btn btn-danger btn-sm rounded-pill"
                                               onclick="return confirm('Hapus riwayat transaksi ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } 
                                } else { ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat transaksi.</td>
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