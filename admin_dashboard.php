<?php 
session_start();
include 'koneksi.php';

// Proteksi Login
if (!isset($_SESSION['level'])) {
    header("location:login_admin.php");
    exit;
}

// Ambil halaman aktif dari URL (default ke dashboard)
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Aspirasi | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root { --sidebar-width: 260px; --primary-color: #4e73df; --danger-color: #e74a3b; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8f9fc; overflow-x: hidden; }
        
        .sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; background: #fff; border-right: 1px solid #e3e6f0; z-index: 1000; }
        .sidebar-brand { padding: 1.5rem; color: var(--danger-color); font-weight: 800; font-size: 1.2rem; border-bottom: 1px solid #f8f9fc; }
        .nav-link { color: #858796; padding: 12px 25px; font-weight: 600; transition: 0.2s; }
        .nav-link:hover, .nav-link.active { color: var(--danger-color); background: #fff5f5; }
        .nav-link i { width: 20px; margin-right: 10px; }

        .main-content { margin-left: var(--sidebar-width); padding: 2rem; transition: all 0.3s; }
        .top-bar { background: #fff; padding: 1rem 2rem; border-bottom: 1px solid #e3e6f0; margin-bottom: 2rem; border-radius: 15px; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1); }
        
        .card-stat { border: none; border-radius: 15px; transition: transform 0.3s; }
        .card-stat:hover { transform: translateY(-5px); box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15) !important; }
        .border-left-primary { border-bottom: 4px solid #4e73df !important; }
        .border-left-success { border-bottom: 4px solid #1cc88a !important; }
        .border-left-warning { border-bottom: 4px solid #f6c23e !important; }

        .table-container { background: #fff; border-radius: 15px; padding: 1.5rem; box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.05); }
        .img-preview { width: 45px; height: 45px; object-fit: cover; border-radius: 8px; cursor: pointer; transition: transform 0.2s; }
        .img-preview:hover { transform: scale(1.5); }

        /* Style tambahan untuk membedakan Search & Filter */
        .search-group { border-right: 2px solid #e3e6f0; }
        @media (max-width: 768px) { .search-group { border-right: none; border-bottom: 2px solid #e3e6f0; padding-bottom: 15px; margin-bottom: 15px; } }
        
        @media print {
            .sidebar, .top-bar, .btn-group, .filter-section, .no-print { display: none !important; }
            .main-content { margin-left: 0; padding: 0; }
            .table-container { box-shadow: none; border: 1px solid #000; }
        }
    </style>
</head>
<body>

<div class="sidebar d-none d-md-block no-print">
    <div class="sidebar-brand"><i class="fas fa-bullhorn me-2"></i>E-ASPIRASI 12</div>
    <div class="nav flex-column mt-3">
        <a href="admin_dashboard.php?page=dashboard" class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <div class="px-4 py-2 small text-muted text-uppercase">Data Utama</div>
        <a href="admin_dashboard.php?page=laporan" class="nav-link <?= $page == 'laporan' ? 'active' : '' ?>"><i class="fas fa-clipboard-list"></i> Semua Laporan</a>
        <a href="admin_dashboard.php?page=siswa" class="nav-link <?= $page == 'siswa' ? 'active' : '' ?>"><i class="fas fa-users"></i> Data Siswa</a>
        <?php if($_SESSION['level'] == 'admin'): ?>
        <a href="admin_dashboard.php?page=petugas" class="nav-link <?= $page == 'petugas' ? 'active' : '' ?>"><i class="fas fa-user-shield"></i> Data Petugas</a>
        <?php endif; ?>
        <hr class="mx-3">
        <a href="#" id="btnLogout" class="nav-link text-danger fw-bold">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
    </div>
</div>

<div class="main-content">
    <div class="top-bar d-flex justify-content-between align-items-center no-print">
        <h5 class="fw-bold mb-0 text-gray-800">Panel <?= ucfirst($page) ?></h5>
        <div class="d-flex align-items-center">
            <div class="text-end me-3">
                <span class="d-block text-gray-600 small">Halo, Admin</span>
                <span class="fw-bold text-dark"><?= $_SESSION['nama'] ?></span>
            </div>
            <img src="https://ui-avatars.com/api/?name=<?= $_SESSION['nama'] ?>&background=e74a3b&color=fff" class="rounded-circle shadow-sm" width="40">
        </div>
    </div>

    <?php if ($page == 'dashboard'): ?>
        <div class="row g-4 mb-4 no-print">
            <?php
            $total = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM aspirasi"));
            $pending = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM aspirasi WHERE status='0'"));
            $selesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM aspirasi WHERE status='selesai'"));
            ?>
            <div class="col-xl-4 col-md-6">
                <div class="card card-stat h-100 border-left-primary shadow-sm py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 small">Total Laporan</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total ?></div>
                            </div>
                            <div class="col-auto"><i class="fas fa-comments fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="card card-stat h-100 border-left-warning shadow-sm py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1 small">Pending</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $pending ?></div>
                            </div>
                            <div class="col-auto"><i class="fas fa-clock fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="card card-stat h-100 border-left-success shadow-sm py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1 small">Selesai</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $selesai ?></div>
                            </div>
                            <div class="col-auto"><i class="fas fa-check-circle fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-container shadow-sm">
            <h6 class="fw-bold text-danger mb-4"><i class="fas fa-clock me-2"></i>5 Laporan Terbaru</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light"><tr><th>ID</th><th>Tgl</th><th>Laporan</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($koneksi, "SELECT * FROM aspirasi ORDER BY tgl_pengaduan DESC LIMIT 5");
                        while($r = mysqli_fetch_assoc($q)){
                        ?>
                        <tr>
                            <td class="fw-bold text-muted">#<?= $r['id_pengaduan'] ?></td>
                            <td><?= date('d M Y', strtotime($r['tgl_pengaduan'])) ?></td>
                            <td class="text-truncate" style="max-width:200px"><?= $r['isi_laporan'] ?></td>
                            <td>
                                <?php if($r['status']=='0'): ?> <span class="badge bg-warning text-dark">Menunggu</span>
                                <?php elseif($r['status']=='proses'): ?> <span class="badge bg-primary">Proses</span>
                                <?php else: ?> <span class="badge bg-success">Selesai</span> <?php endif; ?>
                            </td>
                            <td><a href="tanggapan.php?id=<?= $r['id_pengaduan'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3"><i class="fas fa-reply me-1"></i> Respon</a></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php elseif ($page == 'laporan'): ?>
        <div class="table-container shadow-sm border-0">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h6 class="fw-bold text-danger mb-0"><i class="fas fa-list me-2"></i>Semua Aspirasi</h6>
                <button onclick="window.print()" class="btn btn-sm btn-danger rounded-pill px-3 no-print shadow-sm"><i class="fas fa-print me-1"></i> Cetak PDF</button>
            </div>

            <form method="GET" class="filter-section no-print bg-light p-4 rounded-4 mb-4 shadow-sm border-0">
                <input type="hidden" name="page" value="laporan">
                
                <div class="row align-items-center">
                    <div class="col-lg-4 search-group">
                        <label class="small fw-bold text-primary mb-2"><i class="fas fa-search me-1"></i> CARI DATA</label>
                        <div class="input-group">
                            <input type="text" name="keyword" class="form-control border-primary" placeholder="Masukkan Nama atau NISN..." value="<?= @$_GET['keyword'] ?>">
                        </div>
                        <small class="text-muted">Cari spesifik siswa atau nomor induk</small>
                    </div>

                    <div class="col-lg-8">
                        <label class="small fw-bold text-danger mb-2"><i class="fas fa-filter me-1"></i> FILTER LAPORAN</label>
                        <div class="row g-2">
                            <div class="col-md-3">
                                <input type="date" name="tgl" class="form-control form-control-sm" value="<?= @$_GET['tgl'] ?>" title="Filter Tanggal">
                            </div>
                            <div class="col-md-3">
                                <select name="bulan" class="form-select form-select-sm">
                                    <option value="">Pilih Bulan</option>
                                    <?php 
                                    $bln = ["01"=>"Januari","02"=>"Februari","03"=>"Maret","04"=>"April","05"=>"Mei","06"=>"Juni","07"=>"Juli","08"=>"Agustus","09"=>"September","10"=>"Oktober","11"=>"November","12"=>"Desember"];
                                    foreach($bln as $key => $val) {
                                        echo "<option value='$key' ".(@$_GET['bulan'] == $key ? 'selected' : '').">$val</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="kategori" class="form-select form-select-sm">
                                    <option value="">Kategori</option>
                                    <option value="1" <?= @$_GET['kategori'] == '1' ? 'selected' : '' ?>>Sarana</option>
                                    <option value="2" <?= @$_GET['kategori'] == '2' ? 'selected' : '' ?>>Kurikulum</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-sm btn-dark w-100 fw-bold"><i class="fas fa-sync-alt me-1"></i> Terapkan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr><th>ID</th><th>Pelapor</th><th>Tanggal</th><th>Isi Laporan</th><th>Foto</th><th>Status</th><th class="no-print text-center">Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $where = " WHERE 1=1 ";
                        if(!empty($_GET['keyword'])) {
                            $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
                            $where .= " AND (s.nama_lengkap LIKE '%$keyword%' OR a.nisn LIKE '%$keyword%') ";
                        }
                        if(!empty($_GET['tgl'])) {
                            $tgl = mysqli_real_escape_string($koneksi, $_GET['tgl']);
                            $where .= " AND a.tgl_pengaduan = '$tgl' ";
                        }
                        if(!empty($_GET['bulan'])) {
                            $bulan = mysqli_real_escape_string($koneksi, $_GET['bulan']);
                            $where .= " AND MONTH(a.tgl_pengaduan) = '$bulan' ";
                        }

                        $query = mysqli_query($koneksi, "SELECT a.*, s.nama_lengkap FROM aspirasi a LEFT JOIN siswa s ON a.nisn = s.nisn $where ORDER BY a.tgl_pengaduan DESC");
                        
                        if(mysqli_num_rows($query) > 0) {
                            while($row = mysqli_fetch_assoc($query)) {
                        ?>
                        <tr>
                            <td class="fw-bold">#<?= $row['id_pengaduan'] ?></td>
                            <td>
                                <div class="fw-bold text-dark"><?= $row['nama_lengkap'] ?? 'Anonim' ?></div>
                                <small class="text-muted"><?= $row['nisn'] ?></small>
                            </td>
                            <td><?= date('d/m/Y', strtotime($row['tgl_pengaduan'])) ?></td>
                            <td style="max-width: 200px;" class="text-truncate"><?= $row['isi_laporan'] ?></td>
                            <td>
                                <?php if($row['foto']): ?>
                                    <img src="img/<?= $row['foto'] ?>" class="img-preview rounded shadow-sm" onclick="window.open(this.src)">
                                <?php else: ?> - <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['status']=='0'): ?> <span class="badge bg-warning text-dark">Pending</span>
                                <?php elseif($row['status']=='proses'): ?> <span class="badge bg-primary">Proses</span>
                                <?php else: ?> <span class="badge bg-success">Selesai</span> <?php endif; ?>
                            </td>
                            <td class="no-print text-center">
                                <a href="tanggapan.php?id=<?= $row['id_pengaduan'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                                <a href="hapus_aspirasi.php?id=<?= $row['id_pengaduan'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php } 
                        } else { ?>
                            <tr><td colspan="7" class="text-center py-5 text-muted">Data tidak ditemukan sesuai kriteria pencarian/filter.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php elseif ($page == 'siswa'): ?>
        <div class="table-container shadow-sm">
            <div class="d-flex justify-content-between align-items-md-center flex-column flex-md-row mb-4">
                <div>
                    <h6 class="fw-bold text-danger mb-0"><i class="fas fa-users me-2"></i>Cari Data Siswa</h6>
                </div>
                <div class="mt-3 mt-md-0">
                    <form method="GET" class="d-flex gap-2">
                        <input type="hidden" name="page" value="siswa">
                        <div class="input-group shadow-sm">
                            <input type="text" name="cari" class="form-control" placeholder="NISN / Nama..." value="<?= @$_GET['cari'] ?>" required>
                            <button class="btn btn-danger fw-bold" type="submit">Cari</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="table-responsive">
                <?php
                $keyword = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';
                if ($keyword == ''): ?>
                    <div class="text-center py-5"><h5 class="text-muted">Silakan cari siswa terlebih dahulu.</h5></div>
                <?php else: 
                    $qs = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nisn LIKE '%$keyword%' OR nama_lengkap LIKE '%$keyword%'");
                ?>
                <table class="table table-striped align-middle">
                    <thead class="table-dark"><tr><th>NISN</th><th>Nama</th><th>Kelas</th><th class="text-center">Aksi</th></tr></thead>
                    <tbody>
                        <?php while($rs = mysqli_fetch_assoc($qs)): ?>
                        <tr>
                            <td><?= $rs['nisn'] ?></td><td><?= $rs['nama_lengkap'] ?></td><td><?= $rs['kelas'] ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#modalRiwayat<?= $rs['nisn'] ?>"><i class="fas fa-history"></i></button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php endif; ?>
             </div>
        </div>

    <?php elseif ($page == 'petugas'): ?>
        <div class="table-container shadow-sm">
            <h6 class="fw-bold text-danger mb-4"><i class="fas fa-user-shield me-2"></i>Daftar Petugas & Admin</h6>
            <table class="table table-striped align-middle">
                <thead class="table-dark">
                    <tr><th>Nama Petugas</th><th>Username</th><th>No. Telepon</th><th>Level</th></tr>
                </thead>
                <tbody>
                    <?php
                    $qp = mysqli_query($koneksi, "SELECT * FROM petugas");
                    while($rp = mysqli_fetch_assoc($qp)){
                    ?>
                    <tr>
                        <td><?= $rp['nama_petugas'] ?></td>
                        <td><?= $rp['username'] ?></td>
                        <td><?= $rp['telp'] ?? '-' ?></td> 
                        <td><span class="badge bg-info"><?= $rp['level'] ?></span></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // SweetAlert Logic tetap sama
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('status') === 'sukses_edit') { Swal.fire('Berhasil!', 'Data diperbarui.', 'success'); }
    
    document.getElementById('btnLogout').addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Logout?', text: "Yakin ingin keluar?", icon: 'question',
            showCancelButton: true, confirmButtonColor: '#e74a3b', confirmButtonText: 'Ya, Keluar'
        }).then((result) => { if (result.isConfirmed) { window.location.href = 'logout.php'; } })
    });
</script>
</body>
</html>