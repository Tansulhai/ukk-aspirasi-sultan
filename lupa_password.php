<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | E-Aspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8f9fc; }
        .card-reset { max-width: 400px; margin: 80px auto; border: none; border-radius: 15px; }
    </style>
</head>
<body>

<div class="container">
    <div class="card card-reset shadow-sm p-4">
        <h4 class="fw-bold text-center mb-4 text-primary">Reset Password</h4>
        <p class="text-muted small text-center mb-4">Masukkan data yang sesuai untuk membuat password baru.</p>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="small fw-bold">NISN</label>
                <input type="text" name="nisn" class="form-control" placeholder="Masukkan NISN" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama sesuai pendaftaran" required>
            </div>
            <div class="mb-4">
                <label class="small fw-bold">Password Baru</label>
                <input type="password" name="new_pass" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>
            <button type="submit" name="reset" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">Simpan Password Baru</button>
            <a href="login_siswa.php" class="btn btn-light w-100 mt-2 small">Kembali ke Login</a>
        </form>

        <?php
        if (isset($_POST['reset'])) {
            $nisn = $_POST['nisn'];
            $nama = $_POST['nama'];
            $new_pass = $_POST['new_pass'];

            // Cek apakah data siswa ada
            $cek = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nisn='$nisn' AND nama_lengkap='$nama'");
            
            if (mysqli_num_rows($cek) > 0) {
                // Update password
                $update = mysqli_query($koneksi, "UPDATE siswa SET password='$new_pass' WHERE nisn='$nisn'");
                
                if ($update) {
                    echo "<script>
                        Swal.fire('Berhasil!', 'Password telah diperbarui.', 'success').then(() => {
                            window.location='login_siswa.php';
                        });
                    </script>";
                }
            } else {
                echo "<script>
                    Swal.fire('Gagal!', 'Data NISN dan Nama tidak cocok.', 'error');
                </script>";
            }
        }
        ?>
    </div>
</div>

</body>
</html>