<?php
session_start();
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Aspirasi | SMKN 12 Malang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #5399fb;
            color: #2d3436;
            scroll-behavior: smooth;
        }
        
        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }

        /* Hero Section */
        .hero-section {
            padding: 150px 0 100px 0;
            background: radial-gradient(circle at top right, #e3f2fd, #ffffff);
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            background: linear-gradient(45deg, #0d6efd, #00c6ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Card Styling */
        .feature-card {
            border: none;
            border-radius: 24px;
            padding: 40px;
            transition: all 0.3s ease;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(13, 110, 253, 0.1);
        }

        .icon-box {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 25px auto;
        }

        /* Prosedur Styling */
        .step-container {
            position: relative;
            padding: 20px;
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: #0d6efd;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            margin: 0 auto 15px auto;
            border: 4px solid #e3f2fd;
        }

        .btn-custom {
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        footer {
            background: #f8f9fa;
            padding: 40px 0;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">
                <i class="fas fa-paper-plane me-2"></i>E-ASPIRASI <span class="text-dark">12</span>
            </a>
            <div class="ms-auto d-flex gap-2">
                <a href="login_admin.php" class="btn btn-outline-danger btn-custom">
                    <i class="fas fa-user-shield me-2"></i>Admin
                </a>
                <a href="login_siswa.php" class="btn btn-primary btn-custom shadow">
                    <i class="fas fa-sign-in-alt me-2"></i>Login Siswa
                </a>
            </div>
        </div>
    </nav>

    <section class="hero-section text-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase">Layanan Pengaduan Siswa</span>
                    <h1 class="hero-title mb-4">Sampaikan Aspirasimu Untuk Sekolah Lebih Baik</h1>
                    <p class="lead text-muted mb-5 px-lg-5">Wadah resmi bagi siswa SMKN 12 Malang untuk melaporkan keluhan, saran, dan aspirasi secara aman dan terverifikasi.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="login_siswa.php" class="btn btn-primary btn-lg btn-custom shadow-lg">Mulai Lapor Sekarang</a>
                        <a href="#prosedur" class="btn btn-outline-secondary btn-lg btn-custom">Lihat Prosedur</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-box bg-primary-subtle text-primary">
                        <i class="fas fa-edit"></i>
                    </div>
                    <h5 class="fw-bold">Tulis Laporan</h5>
                    <p class="text-muted small">Laporkan kendala atau saran Anda melalui formulir yang tersedia.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-box bg-warning-subtle text-warning">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h5 class="fw-bold">Pantau Status</h5>
                    <p class="text-muted small">Cek secara berkala apakah laporan Anda sedang diproses atau selesai.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="icon-box bg-success-subtle text-success">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h5 class="fw-bold">Dapatkan Jawaban</h5>
                    <p class="text-muted small">Terima tanggapan langsung dari pihak sekolah terkait laporan Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="prosedur" class="py-5 bg-light mt-5" style="border-radius: 60px 60px 0 0;">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Tata Cara Pengaduan</h2>
                <p class="text-muted">Proses mudah dan transparan untuk setiap aspirasi Anda</p>
            </div>

            <div class="row g-4">
                <div class="col-md-3 text-center step-container">
                    <div class="step-number shadow-sm">1</div>
                    <h6 class="fw-bold">Login Siswa</h6>
                    <p class="small text-muted px-3">Masuk menggunakan NISN Anda yang telah terdaftar.</p>
                </div>
                <div class="col-md-3 text-center step-container">
                    <div class="step-number shadow-sm">2</div>
                    <h6 class="fw-bold">Isi Formulir</h6>
                    <p class="small text-muted px-3">Tulis detail aspirasi dan unggah foto bukti jika ada.</p>
                </div>
                <div class="col-md-3 text-center step-container">
                    <div class="step-number shadow-sm">3</div>
                    <h6 class="fw-bold">Verifikasi Data</h6>
                    <p class="small text-muted px-3">Petugas akan memvalidasi laporan Anda sesegera mungkin.</p>
                </div>
                <div class="col-md-3 text-center step-container">
                    <div class="step-number shadow-sm">4</div>
                    <h6 class="fw-bold">Tindak Lanjut</h6>
                    <p class="small text-muted px-3">Selesai! Anda bisa melihat tanggapan resmi di dashboard.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center">
        <div class="container">
            <h5 class="fw-bold text-primary mb-3"><i class="fas fa-paper-plane me-2"></i>E-ASPIRASI 12</h5>
            <p class="text-muted small">Sistem Informasi Pengaduan & Aspirasi Siswa SMKN 12 Malang</p>
            <hr class="w-25 mx-auto">
            <p class="text-muted mb-0 small">&copy; 2026 UKK RPL - Project Sultan. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>