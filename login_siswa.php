<?php
session_start();
include 'koneksi.php';

// Jika sudah login, langsung ke dashboard
if(isset($_SESSION['level']) && $_SESSION['level'] == 'siswa'){
    header("location:siswa_dashboard.php");
    exit;
}

if(isset($_POST['login'])){
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nisn='$nisn' AND password='$password'");
    
    if(mysqli_num_rows($query) > 0){
        $data = mysqli_fetch_array($query);
        $_SESSION['user'] = $data['nisn'];
        $_SESSION['nama'] = $data['nama_lengkap'];
        $_SESSION['level'] = 'siswa';
        header("location:siswa_dashboard.php");
    } else {
        $error = "NISN atau Password Salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa | E-Aspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background: linear-gradient(135deg, #1f76f8f6 0%, #ffffff 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: #ffffff;
            border: none;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
        }
        .login-header {
            background: #0d6efd;
            padding: 30px;
            text-align: center;
            color: white;
        }
        .login-body {
            padding: 40px 30px;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            background-color: #f8f9fa;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
        }
        .btn-login {
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            background: #0d6efd;
            border: none;
            transition: 0.3s;
        }
        .btn-login:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
        }
        .brand-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <div class="brand-icon">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h4 class="fw-bold mb-0">Portal Siswa</h4>
            <p class="small opacity-75">Silakan login untuk melapor</p>
        </div>
        
        <div class="login-body">
            <?php if(isset($error)): ?>
                <div class="alert alert-danger border-0 small text-center py-2 mb-4" style="border-radius: 10px;">
                    <i class="fas fa-exclamation-circle me-1"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">NISN</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 12px 0 0 12px;">
                            <i class="fas fa-user"></i>
                        </span>
                        <input type="text" name="nisn" class="form-control border-start-0" placeholder="Masukkan NISN" required style="border-radius: 0 12px 12px 0;">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 12px 0 0 12px;">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="password" class="form-control border-start-0" placeholder="Masukkan Password" required style="border-radius: 0 12px 12px 0;">
                    </div>
                </div>

                <button name="login" class="btn btn-primary w-100 btn-login shadow-sm mb-3">
                    MASUK SEKARANG
                </button>
            </form>

            <div class="text-center">
                <div class="text-center mt-3">
                 <a href="lupa_password.php" class="small text-decoration-none text-muted">Lupa Password?</a>
                </div>
                <p class="small text-muted mb-0">Belum punya akun? <a href="registrasi.php" class="text-primary fw-bold text-decoration-none">Daftar Akun</a></p>
                <hr class="my-4 opacity-25">
                <a href="index.php" class="small text-muted text-decoration-none">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

</body>
</html>  