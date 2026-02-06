<?php 
session_start();
// Redirect jika sudah login
if(isset($_SESSION['status']) && $_SESSION['status'] == "login"){
    if($_SESSION['role'] == 'admin'){
        header("location:admin/dashboard.php");
    } else {
        header("location:user/dashboard.php");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Commerce 41</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html { height: 100%; background-color: #f8f9fa; }
        .login-container { height: 100vh; overflow: hidden; }
        
        /* Bagian Gambar Kiri */
        .bg-login-image {
            background: url('assets/img/bg-login.jpg') no-repeat center center;
            background-size: cover;
            position: relative;
        }
        /* Overlay Gelap di gambar supaya teks terbaca kalau mau tambah teks */
        .bg-login-image::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.3);
        }

        /* Bagian Form Kanan */
        .login-form-section {
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
        }
        .login-wrapper { width: 80%; max-width: 400px; }
        
        .btn-custom {
            background: linear-gradient(to right, #4e73df, #224abe);
            border: none;
            color: white;
            padding: 12px;
            font-weight: bold;
            border-radius: 50px;
            transition: all 0.3s;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
            color: white;
        }
    </style>
</head>
<body>

<div class="container-fluid login-container">
    <div class="row h-100">
        
        <div class="col-md-7 bg-login-image d-none d-md-block">
            </div>

        <div class="col-md-5 login-form-section">
            <div class="login-wrapper">
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-dark">Welcome Back!</h2>
                    <p class="text-muted">Silakan login untuk mengelola akun Anda</p>
                </div>

                <?php 
                if(isset($_GET['pesan'])){
                    if($_GET['pesan'] == "gagal"){
                        echo "<div class='alert alert-danger shadow-sm border-0'>Username atau Password salah!</div>";
                    } else if($_GET['pesan'] == "logout"){
                        echo "<div class='alert alert-success shadow-sm border-0'>Anda berhasil logout.</div>";
                    } else if($_GET['pesan'] == "belum_login"){
                        echo "<div class='alert alert-warning shadow-sm border-0'>Sesi habis, silakan login kembali.</div>";
                    }
                }
                ?>

                <form action="proses/proses_login.php" method="POST">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control rounded-pill" id="username" name="username" placeholder="Username" required>
                        <label for="username">Username</label>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="password" class="form-control rounded-pill" id="password" name="password" placeholder="Password" required>
                        <label for="password">Password</label>
                    </div>

                    <div class="d-grid">
                        <buttol type="submit" name="login" class="btn btn-custom btn-block">LOGIN SEKARANG</buttol>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <small class="text-muted">Belum punya akun? <a href="register.php" class="text-primary fw-bold text-decoration-none">Daftar disini</a></small>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>