<?php
include 'koneksi.php';

if(isset($_POST['daftar'])){
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $pass = mysqli_real_escape_string($koneksi, $_POST['password']);
    
    // Cek NISN ganda
    $cek = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nisn='$nisn'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('NISN sudah terdaftar! Gunakan NISN lain.');</script>";
    } else {
        // Sesuaikan urutan kolom tabel siswa: nisn, password, nama_lengkap, kelas
        $input = mysqli_query($koneksi, "INSERT INTO siswa VALUES('$nisn', '$pass', '$nama', '$kelas')");
        if($input){
            echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='login_siswa.php';</script>";
        } else {
            echo "Gagal daftar: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Siswa | E-Aspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            background: linear-gradient(135deg, #f5f7fa 0%, #5b92eb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            padding: 20px 0;
        }
        .regis-card {
            background: #ffffff;
            border: none;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
        }
        .regis-header {
            background: #0d6efd;
            padding: 25px;
            text-align: center;
            color: white;
        }
        .regis-body {
            padding: 30px 35px;
        }
        .form-control {
            border-radius: 12px;
            padding: 10px 15px;
            border: 1px solid #f1f1f1;
            background-color: #f8f9fa;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
        }
        .btn-regis {
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
            background: #0d6efd;
            border: none;
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn-regis:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }
    </style>
</head>
<body>

    <div class="regis-card shadow">
        <div class="regis-header">
            <h4 class="fw-bold mb-0"><i class="fas fa-user-plus me-2"></i>Daftar Siswa Baru</h4>
            <p class="small opacity-75 mb-0">Lengkapi data diri Anda untuk melapor</p>
        </div>
        
        <div class="regis-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">NISN</label>
                    <input type="text" name="nisn" class="form-control" placeholder="Masukkan NISN Anda" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama Sesuai Absen" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Kelas</label>
                    <input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 2" required>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">Password Akun</label>
                    <input type="password" name="password" class="form-control" placeholder="Buat password baru" required>
                </div>

                <button type="submit" name="daftar" class="btn btn-primary w-100 btn-regis shadow-sm">
                    DAFTAR SEKARANG
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="small text-muted mb-0">Sudah punya akun? <a href="login_siswa.php" class="text-primary fw-bold text-decoration-none">Login ke Portal</a></p>
                <hr class="my-4 opacity-25">
                <a href="index.php" class="small text-muted text-decoration-none">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

</body>
</html>