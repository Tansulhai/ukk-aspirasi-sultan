<?php
session_start();
include 'koneksi.php';

// Jika sudah login admin, langsung lempar ke dashboard
if(isset($_SESSION['level']) && ($_SESSION['level'] == 'admin' || $_SESSION['level'] == 'petugas')){
    header("location:admin_dashboard.php");
    exit;
}

if(isset($_POST['login_admin'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = mysqli_query($koneksi, "SELECT * FROM petugas WHERE username='$username' AND password='$password'");
    
    if(mysqli_num_rows($query) > 0){
        $data = mysqli_fetch_array($query);
        $_SESSION['id_petugas'] = $data['id_petugas'];
        $_SESSION['nama'] = $data['nama_petugas'];
        $_SESSION['level'] = $data['level']; 
        header("location:admin_dashboard.php");
    } else {
        $error = "Akses Ditolak! Username/Password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas | E-Aspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background: linear-gradient(135deg, #f00000db 0%, #ffffff 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .login-card {
            background: #ffffff;
            border: none;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(220, 53, 69, 0.15);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
        }
        .login-header {
            background: #dc3545; /* Warna Merah */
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
            border: 1px solid #f1f1f1;
            background-color: #fdfdfd;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: #dc3545;
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.1);
        }
        .btn-admin {
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
            background: #dc3545;
            border: none;
            transition: 0.3s;
            letter-spacing: 1px;
        }
        .btn-admin:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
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
                <i class="fas fa-user-shield"></i>
            </div>
            <h4 class="fw-bold mb-0">PORTAL PETUGAS</h4>
            <p class="small opacity-75">Restricted Access Area</p>
        </div>
        
        <div class="login-body">
            <?php if(isset($error)): ?>
                <div class="alert alert-danger border-0 small text-center py-2 mb-4" style="border-radius: 10px; background: #fff5f5; color: #dc3545;">
                    <i class="fas fa-lock me-1"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">USERNAME</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 12px 0 0 12px;">
                            <i class="fas fa-id-badge"></i>
                        </span>
                        <input type="text" name="username" class="form-control border-start-0" placeholder="Username Petugas" required style="border-radius: 0 12px 12px 0;">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">PASSWORD SECRET</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 12px 0 0 12px;">
                            <i class="fas fa-key"></i>
                        </span>
                        <input type="password" name="password" class="form-control border-start-0" placeholder="••••••••" required style="border-radius: 0 12px 12px 0;">
                    </div>
                </div>

                <button name="login_admin" class="btn btn-danger w-100 btn-admin shadow-sm mb-3">
                    MASUK KE SISTEM
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="index.php" class="small text-muted text-decoration-none">
                    <i class="fas fa-home me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

</body>
</html>