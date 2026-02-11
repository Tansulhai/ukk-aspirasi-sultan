<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['level']) || $_SESSION['level'] != 'siswa'){
    header("location:login_siswa.php");
    exit();
}

$nisn_user = $_SESSION['user'];
$nama_user = $_SESSION['nama'];

// Ambil statistik laporan untuk dashboard
$count_total = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_pengaduan FROM aspirasi WHERE nisn='$nisn_user'"));
$count_selesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT id_pengaduan FROM aspirasi WHERE nisn='$nisn_user' AND status='selesai'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa | E-Aspirasi 12</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary-color: #4361ee; --secondary-color: #4cc9f0; --bg-body: #f8f9fa; }
        body { background-color: var(--bg-body); font-family: 'Inter', sans-serif; color: #2b2d42; }
        .navbar { background: rgba(255, 255, 255, 0.9) !important; backdrop-filter: blur(10px); border-bottom: 1px solid #edf2f7; }
        .welcome-card { background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); border: none; border-radius: 20px; color: white; overflow: hidden; position: relative; }
        .stat-card { border: none; border-radius: 15px; transition: transform 0.3s ease; }
        .stat-card:hover { transform: translateY(-5px); }
        .nav-pills { background: #fff; padding: 8px; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .nav-pills .nav-link { border-radius: 12px; color: #64748b; font-weight: 500; padding: 10px 25px; }
        .nav-pills .nav-link.active { background-color: var(--primary-color); shadow: 0 4px 14px 0 rgba(67, 97, 238, 0.39); }
        .form-control, .form-select { border: 1px solid #e2e8f0; padding: 12px 15px; border-radius: 10px; background-color: #fff; }
        .form-control:focus { border-color: var(--primary-color); box-shadow: none; }
        .table-container { background: white; border-radius: 20px; padding: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }
        .table thead th { background: #f8fafc; border-bottom: none; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.05em; }
        .status-badge { padding: 6px 14px; border-radius: 8px; font-size: 12px; font-weight: 600; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">
                <i class="fas fa-layer-group me-2"></i>E-ASPIRASI 12
            </a>
            <div class="ms-auto d-flex align-items-center">
                <div class="text-end me-3 d-none d-sm-block">
                    <p class="mb-0 small fw-bold"><?= $nama_user ?></p>
                    <p class="mb-0 x-small text-muted" style="font-size: 10px;">SISWA • <?= $nisn_user ?></p>
                </div>
                <button class="btn btn-light rounded-circle shadow-sm" data-bs-toggle="modal" data-bs-target="#logoutModal">
                    <i class="fas fa-sign-out-alt text-danger"></i>
                </button>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-lg-8">
                <div class="card welcome-card p-4 h-100 d-flex justify-content-center">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2">Semangat Pagi, <?= explode(' ', $nama_user)[0] ?>! 👋</h2>
                            <p class="mb-0 opacity-75">Suaramu adalah awal dari perubahan sekolah kita. Jangan ragu untuk berbagi aspirasi.</p>
                        </div>
                        <div class="col-md-4 text-center d-none d-md-block">
                            <i class="fas fa-comments fa-5x opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="row g-3">
                    <div class="col-6 col-lg-12">
                        <div class="card stat-card p-3 shadow-sm border-start border-primary border-4">
                            <p class="text-muted small mb-1 fw-medium">Total Laporan</p>
                            <h3 class="fw-bold mb-0"><?= $count_total ?></h3>
                        </div>
                    </div>
                    <div class="col-6 col-lg-12">
                        <div class="card stat-card p-3 shadow-sm border-start border-success border-4">
                            <p class="text-muted small mb-1 fw-medium">Laporan Selesai</p>
                            <h3 class="fw-bold mb-0"><?= $count_selesai ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-center mb-4">
            <ul class="nav nav-pills shadow-sm" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-tulis-tab" data-bs-toggle="pill" data-bs-target="#tulis" type="button"><i class="fas fa-plus-circle me-2"></i>Buat Aspirasi</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-riwayat-tab" data-bs-toggle="pill" data-bs-target="#riwayat" type="button"><i class="fas fa-history me-2"></i>Riwayat Saya</button>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="tulis">
                <div class="row justify-content-center">
                    <div class="col-md-9 col-lg-7">
                        <div class="card border-0 shadow-sm p-4 mb-5" style="border-radius: 20px;">
                            <div class="text-center mb-4">
                                <h5 class="fw-bold">Formulir Aspirasi Baru</h5>
                                <p class="text-muted small">Isi data di bawah ini dengan lengkap dan jujur</p>
                            </div>
                            <form action="simpan_pengaduan.php" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Pilih Kategori</label>
                                    <select name="id_kategori" class="form-select" required>
                                        <option value="" selected disabled>— Pilih Kategori Laporan —</option>
                                        <?php 
                                        $kat = mysqli_query($koneksi, "SELECT * FROM kategori");
                                        while($k = mysqli_fetch_array($kat)) echo "<option value='$k[id_kategori]'>$k[nama_kategori]</option>";
                                        ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Lokasi Kejadian</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-map-marker-alt text-primary"></i></span>
                                        <input type="text" name="lokasi" class="form-control border-start-0" placeholder="Misal: Kantin, Lab Komputer, Gedung C" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Detail Aspirasi</label>
                                    <textarea name="isi_laporan" class="form-control" rows="5" placeholder="Jelaskan secara rinci apa yang ingin Anda laporkan..." required></textarea>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label small fw-bold">Lampiran Foto (Opsional)</label>
                                    <input type="file" name="foto" class="form-control" accept="image/*">
                                    <div class="form-text mt-2"><i class="fas fa-info-circle me-1"></i> Format: JPG/PNG, Maksimal 2MB.</div>
                                </div>
                                <button type="submit" name="kirim" class="btn btn-primary w-100 py-3 fw-bold rounded-3">
                                    Kirim Laporan Sekarang <i class="fas fa-paper-plane ms-2"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="riwayat">
                <div class="table-container shadow-sm border-0 mb-5">
                    <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                        <h5 class="fw-bold mb-0">Daftar Aspirasi Anda</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kategori</th>
                                    <th>Isi Laporan</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = mysqli_query($koneksi, "SELECT aspirasi.*, kategori.nama_kategori FROM aspirasi JOIN kategori ON aspirasi.id_kategori = kategori.id_kategori WHERE nisn='$nisn_user' ORDER BY id_pengaduan DESC");
                                if(mysqli_num_rows($query) > 0){
                                    while($row = mysqli_fetch_array($query)){
                                        $st = $row['status'];
                                        if($st == '0') { $badge = "bg-secondary-subtle text-secondary"; $label = "Menunggu"; }
                                        elseif($st == 'proses') { $badge = "bg-warning-subtle text-warning"; $label = "Diproses"; }
                                        else { $badge = "bg-success-subtle text-success"; $label = "Selesai"; }
                                ?>
                                <tr>
                                    <td class="small text-muted"><?= date('d M Y', strtotime($row['tgl_pengaduan'])) ?></td>
                                    <td><span class="fw-medium"><?= $row['nama_kategori'] ?></span></td>
                                    <td><p class="mb-0 text-truncate" style="max-width: 200px;"><?= $row['isi_laporan'] ?></p></td>
                                    <td><span class="status-badge <?= $badge ?>"><?= $label ?></span></td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm rounded-3 overflow-hidden">
                                            <button title="Lihat Tanggapan Admin" class="btn btn-white btn-sm border" data-bs-toggle="modal" data-bs-target="#detail<?= $row['id_pengaduan'] ?>">
                                                <i class="fas fa-eye text-primary"></i>
                                            </button>
                                            
                                            <?php if($st == '0'): ?>
                                            <a href="hapus_aspirasi.php?id=<?= $row['id_pengaduan'] ?>" title="Hapus" class="btn btn-white btn-sm border text-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus aspirasi ini?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="detail<?= $row['id_pengaduan'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                                            <div class="modal-header border-0 pb-0">
                                                <h5 class="fw-bold">Detail Laporan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <span class="text-muted x-small text-uppercase fw-bold">Lokasi Kejadian</span>
                                                    <p class="fw-medium mb-0"><i class="fas fa-map-pin text-danger me-2"></i><?= $row['lokasi'] ?></p>
                                                </div>
                                                <div class="mb-4">
                                                    <span class="text-muted x-small text-uppercase fw-bold">Isi Aspirasi</span>
                                                    <p class="mt-1 bg-light p-3 rounded-3"><?= $row['isi_laporan'] ?></p>
                                                </div>
                                                
                                                <div class="alert <?= $st == 'selesai' ? 'alert-success' : 'alert-info' ?> border-0 rounded-4">
                                                    <h6 class="fw-bold small mb-2"><i class="fas fa-reply me-2"></i>Tanggapan Petugas:</h6>
                                                    <?php 
                                                    $t = mysqli_query($koneksi, "SELECT * FROM tanggapan WHERE id_pengaduan='".$row['id_pengaduan']."'");
                                                    if(mysqli_num_rows($t) > 0){
                                                        $dt = mysqli_fetch_array($t);
                                                        echo "<p class='mb-0 small'>" . nl2br($dt['tanggapan']) . "</p>";
                                                        echo "<hr><p class='x-small mb-0 opacity-75 text-end'>" . $dt['tgl_tanggapan'] . "</p>";
                                                    } else {
                                                        echo "<p class='mb-0 small text-muted'><em>Menunggu respon dari pihak sekolah.</em></p>";
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                                    } 
                                } else {
                                    echo "<tr><td colspan='5' class='text-center py-5 text-muted'>Anda belum pernah membuat laporan.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-sign-out-alt fa-4x text-danger opacity-50"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Konfirmasi Keluar</h4>
                    <p class="text-muted mb-4">Apakah kamu yakin ingin mengakhiri sesi ini?</p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <a href="logout.php" class="btn btn-danger rounded-pill px-4">Ya, Keluar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>