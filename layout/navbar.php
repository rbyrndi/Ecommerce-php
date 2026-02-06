<link href="../assets/css/style.css" rel="stylesheet"> 

<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            <i class="fas fa-gem me-2 text-primary"></i>DinaStore<span class="text-muted fs-6">.41</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>" href="dashboard.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'keranjang.php') ? 'active' : ''; ?>" href="keranjang.php">
                        <i class="fas fa-shopping-bag"></i>
                        <?php 
                        // Fitur Bonus: Menampilkan angka jumlah barang di keranjang
                        // Error handling kalau session belum ada
                        if(isset($_SESSION['id_user'])){
                            $id_u = $_SESSION['id_user'];
                            $q_count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM keranjang41 WHERE id_user='$id_u'");
                            $d_count = mysqli_fetch_assoc($q_count);
                            if($d_count['total'] > 0){
                                echo "<span class='badge bg-danger rounded-pill ms-1'>".$d_count['total']."</span>";
                            }
                        }
                        ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'riwayat.php') ? 'active' : ''; ?>" href="riwayat.php">Transaksi</a>
                </li>
                
                <li class="nav-item dropdown ms-3">
                    <a class="nav-link dropdown-toggle btn btn-light rounded-pill px-4" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-2"></i> <?php echo $_SESSION['username']; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
                        <li><a class="dropdown-item" href="profil.php">Edit Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="../proses/proses_logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div style="margin-top: 100px;"></div>