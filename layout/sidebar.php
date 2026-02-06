<link href="../assets/css/style.css" rel="stylesheet">
<div class="d-flex flex-column flex-shrink-0 p-3 text-white " style="min-height: 100vh; background-color: var(--primary-color);">
    <a href="../admin/dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-4 fw-bold">Admin Panel 41</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="../admin/dashboard.php" class="nav-link text-white <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active bg-primary' : ''; ?>">
                <i class="fas fa-home me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="../admin/data_barang.php" class="nav-link text-white <?php echo (strpos($_SERVER['PHP_SELF'], 'barang') !== false) ? 'active bg-primary' : ''; ?>">
                <i class="fas fa-box me-2"></i> Data Barang
            </a>
        </li>
        <li>
            <a href="../admin/data_user.php" class="nav-link text-white <?php echo (strpos($_SERVER['PHP_SELF'], 'user') !== false) ? 'active bg-primary' : ''; ?>">
                <i class="fas fa-users me-2"></i> Data User
            </a>
        </li>
        <li>
            <a href="../admin/riwayat_transaksi.php" class="nav-link text-white">
                <i class="fas fa-shopping-cart me-2"></i> Riwayat Transaksi
            </a>
        </li>
    </ul>
    <hr>
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="https://ui-avatars.com/api/?name=Admin+41&background=random" alt="" width="32" height="32" class="rounded-circle me-2">
            <strong><?php echo $_SESSION['username']; ?></strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="../proses/proses_logout.php">Sign out</a></li>
        </ul>
    </div>
</div>