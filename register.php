<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - E-Commerce 41</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        .register-container {
            max-width: 900px;
            margin: 50px auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .register-image {
            background: url('assets/img/bg-register.jpg') no-repeat center center;
            background-size: cover;
            min-height: 600px;
        }

        .register-form { padding: 40px; }
        
        .btn-register {
            background: #28a745;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: bold;
            color: white;
            width: 100%;
            transition: 0.3s;
        }
        .btn-register:hover { background: #218838; transform: scale(1.02); }

        .form-floating > .form-control { border-radius: 10px; }
    </style>
</head>
<body>

<div class="container">
    <div class="row register-container">
        
        <div class="col-md-5 d-none d-md-block register-image"></div>

        <div class="col-lg-7 register-form">
            <h3 class="fw-bold mb-4 text-primary">Buat Akun Baru</h3>
            
            <form action="proses/proses_register.php" method="POST">
                
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" name="username" class="form-control" id="user" placeholder="User" required>
                            <label for="user">Username</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="password" name="password" class="form-control" id="pass" placeholder="Pass" required>
                            <label for="pass">Password</label>
                        </div>
                    </div>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" name="nama_lengkap" class="form-control" id="nama" placeholder="Nama" required>
                    <label for="nama">Nama Lengkap</label>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
                            <label for="email">Email Address</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="number" name="no_hp" class="form-control" id="hp" placeholder="08xx" required>
                            <label for="hp">No. Handphone</label>
                        </div>
                    </div>
                </div>

                <div class="form-floating mb-3">
                    <input type="date" name="tgl_lahir" class="form-control" id="tgl" required>
                    <label for="tgl">Tanggal Lahir</label>
                </div>

                <div class="form-floating mb-4">
                    <textarea name="alamat" class="form-control" id="alamat" style="height: 100px" placeholder="Alamat" required></textarea>
                    <label for="alamat">Alamat Lengkap</label>
                </div>

                <button type="submit" name="register" class="btn btn-register mb-3">DAFTAR SEKARANG</button>
                
                <p class="text-center text-muted">
                    Sudah punya akun? <a href="login.php" class="text-decoration-none fw-bold">Login disini</a>
                </p>
            </form>
        </div>

    </div>
</div>

</body>
</html>