<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['level'])) {
    header("location:login_admin.php");
    exit;
}

$id = $_GET['id'];

// Ambil data aspirasi
$query = mysqli_query($koneksi, "SELECT * FROM aspirasi WHERE id_pengaduan='$id'");
$data = mysqli_fetch_assoc($query);

// Cek apakah sudah ada tanggapan sebelumnya? (Untuk fitur History & Edit)
$cek_tanggapan = mysqli_query($koneksi, "SELECT * FROM tanggapan WHERE id_pengaduan='$id'");
$is_responded = mysqli_num_rows($cek_tanggapan) > 0;
$tanggapan_lama = mysqli_fetch_assoc($cek_tanggapan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beri Tanggapan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8f9fc; font-family: sans-serif; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h5 class="fw-bold text-primary"><i class="fas fa-file-alt me-2"></i>Detail Laporan</h5>
                </div>
                <div class="card-body px-4">
                    <div class="mb-3">
                        <label class="small text-muted fw-bold">Pelapor (NISN)</label>
                        <p class="mb-0 fw-bold text-dark"><?= $data['nisn'] ?></p>
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted fw-bold">Tanggal Pengaduan</label>
                        <p class="mb-0"><i class="far fa-calendar me-1"></i> <?= date('d M Y', strtotime($data['tgl_pengaduan'])) ?></p>
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted fw-bold">Isi Laporan</label>
                        <div class="p-3 bg-light rounded border">
                            <?= $data['isi_laporan'] ?>
                        </div>
                    </div>
                    <?php if ($data['foto']) : ?>
                        <div class="mb-3">
                            <label class="small text-muted fw-bold">Bukti Foto</label>
                            <img src="img/<?= $data['foto'] ?>" class="d-block w-100 rounded shadow-sm mt-2">
                        </div>
                    <?php endif; ?>
                    <a href="admin_dashboard.php?page=laporan" class="btn btn-outline-secondary w-100 mt-3"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
                </div>
            </div>
        </div>

        <div class="col-md-7 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4 d-flex justify-content-between">
                    <h5 class="fw-bold text-success"><i class="fas fa-edit me-2"></i>Respon Admin</h5>
                    <?php if($is_responded): ?>
                        <span class="badge bg-warning text-dark"><i class="fas fa-history me-1"></i> Mode Edit</span>
                    <?php else: ?>
                        <span class="badge bg-success"><i class="fas fa-plus me-1"></i> Respon Baru</span>
                    <?php endif; ?>
                </div>
                <div class="card-body px-4">
                    <form action="proses_tanggapan.php" method="POST">
                        <input type="hidden" name="id_pengaduan" value="<?= $id ?>">
                        <input type="hidden" name="id_petugas" value="<?= $_SESSION['id_petugas'] ?>">
                        
                        <?php if($is_responded): ?>
                            <input type="hidden" name="action_type" value="edit">
                            <input type="hidden" name="id_tanggapan" value="<?= $tanggapan_lama['id_tanggapan'] ?>">
                            <div class="alert alert-info small py-2">
                                <i class="fas fa-info-circle me-1"></i> Anda pernah menanggapi laporan ini pada <b><?= date('d/m/Y', strtotime($tanggapan_lama['tgl_tanggapan'])) ?></b>. Silakan ubah isinya di bawah jika ingin mengoreksi.
                            </div>
                        <?php else: ?>
                            <input type="hidden" name="action_type" value="baru">
                        <?php endif; ?>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Isi Tanggapan / Feedback</label>
                            <textarea name="tanggapan" class="form-control" rows="8" placeholder="Tulis tanggapan penyelesaian disini..." required><?= $is_responded ? $tanggapan_lama['tanggapan'] : '' ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Update Status Laporan</label>
                            <select name="status" class="form-select">
                                <option value="proses" <?= $data['status'] == 'proses' ? 'selected' : '' ?>>Sedang Diproses</option>
                                <option value="selesai" <?= $data['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-start mt-3">
                            <button type="submit" class="btn btn-primary fw-bold px-4 py-2 shadow-sm">
                             <i class="fas fa-paper-plane me-2"></i> 
                               <?= $is_responded ? 'Simpan Perubahan' : 'Kirim Tanggapan' ?>
                          </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>