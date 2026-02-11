<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Sekolah Sultan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-school me-2"></i>Pengaduan SMKN 12 Malang
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <?php
                    // LOGIKA PINTAR: Tentukan link berdasarkan siapa yang login
                    $link_beranda = "login.php"; // Default kalau belum login
                    $menu_text = "Login";

                    if(isset($_SESSION['level'])) {
                        if($_SESSION['level'] == "siswa") {
                            $link_beranda = "siswa_input.php";
                            $menu_text = "Beranda";
                        } else if ($_SESSION['level'] == "admin" || $_SESSION['level'] == "petugas") {
                            $link_beranda = "admin_dashboard.php"; // Admin diarahkan ke Dashboard
                            $menu_text = "Dashboard";
                        }
                    }
                    ?>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $link_beranda; ?>">
                            <?php echo $menu_text; ?>
                        </a>
                    </li>

                    <?php if(isset($_SESSION['status']) && $_SESSION['status'] == "login"): ?>
                        <li class="nav-item">
                            <a class="nav-link text-danger" href="logout.php">
                                <i class="fas fa-power-off"></i> Keluar
                            </a>
                        </li>
                    <?php endif; ?>

                </ul>
            </div>
        </div>
    </nav>

    <div class="container main-container"></div>
