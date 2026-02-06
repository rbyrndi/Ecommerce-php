<?php 
session_start();
include '../config/koneksi.php';

if($_SESSION['role'] != 'user'){ header("location:../login.php"); exit(); }

$id_transaksi = $_GET['id'];
$id_user      = $_SESSION['id_user'];

// Ambil Header Transaksi (Pastikan punya user yang login biar gak bisa intip punya orang)
$query_trx = mysqli_query($koneksi, "SELECT * FROM transaksi41 WHERE id_transaksi='$id_transaksi' AND id_user='$id_user'");
$data_trx  = mysqli_fetch_assoc($query_trx);

// Jika ID ngawur
if(mysqli_num_rows($query_trx) < 1){
    header("location:dashboard.php");
    exit();
}

// Ambil Detail Barang
$query_detail = mysqli_query($koneksi, "SELECT detail_transaksi41.*, barang41.nama_barang 
                                        FROM detail_transaksi41 
                                        JOIN barang41 ON detail_transaksi41.id_barang = barang41.id_barang
                                        WHERE id_transaksi='$id_transaksi'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Transaksi #<?php echo $id_transaksi; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* CSS Khusus Cetak: Sembunyikan tombol saat di-print */
        @media print {
            .no-print { display: none; }
            .card { border: none !important; shadow: none !important; }
        }
    </style>
</head>
<body class="bg-light">

    <div class="container mt-5 mb-5" style="max-width: 600px;">
        <div class="card shadow border-0">
            <div class="card-body p-5">
                
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-success">TRANSAKSI BERHASIL</h3>
                    <p class="text-muted">Terima kasih telah berbelanja di Toko Dina 41</p>
                </div>

                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted">No. Invoice</small><br>
                        <strong>#TRX-<?php echo $data_trx['id_transaksi']; ?></strong>
                    </div>
                    <div class="col-6 text-end">
                        <small class="text-muted">Tanggal</small><br>
                        <strong><?php echo date('d M Y, H:i', strtotime($data_trx['tgl_transaksi'])); ?></strong>
                    </div>
                </div>

                <hr>

                <table class="table table-borderless table-sm">
                    <thead>
                        <tr class="text-muted">
                            <th>Produk</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($detail = mysqli_fetch_assoc($query_detail)) { ?>
                        <tr>
                            <td><?php echo $detail['nama_barang']; ?></td>
                            <td class="text-center"><?php echo $detail['qty']; ?></td>
                            <td class="text-end">Rp <?php echo number_format($detail['harga_satuan'] * $detail['qty'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot class="border-top mt-3">
                        <tr>
                            <td colspan="2" class="pt-3 fw-bold">Total Pembayaran</td>
                            <td class="pt-3 fw-bold text-end text-primary h5">Rp <?php echo number_format($data_trx['total_bayar'], 0, ',', '.'); ?></td>
                        </tr>
                    </tfoot>
                </table>

                <div class="mt-4 no-print d-grid gap-2">
                    <button onclick="window.print()" class="btn btn-secondary">
                        <i class="fas fa-print"></i> Cetak Nota
                    </button>
                    <a href="dashboard.php" class="btn btn-primary">Belanja Lagi</a>
                </div>

            </div>
        </div>
    </div>
<?php include '../layout/footer.php'; ?>
</body>
</html>