<?php
session_start();
include 'koneksi.php';

// Proteksi: Hanya admin yang boleh menghapus
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'admin') {
    header("location:login_admin.php");
    exit;
}

if (isset($_GET['nisn'])) {
    $nisn = mysqli_real_escape_string($koneksi, $_GET['nisn']);

    // 1. Hapus foto-foto aspirasi siswa ini dari folder img agar tidak menuhi storage
    $pilih_foto = mysqli_query($koneksi, "SELECT foto FROM aspirasi WHERE nisn='$nisn'");
    while ($f = mysqli_fetch_assoc($pilih_foto)) {
        if ($f['foto'] != '' && file_exists("img/" . $f['foto'])) {
            unlink("img/" . $f['foto']);
        }
    }

    // 2. Hapus data tanggapan yang berhubungan dengan aspirasi siswa ini
    mysqli_query($koneksi, "DELETE FROM tanggapan WHERE id_pengaduan IN (SELECT id_pengaduan FROM aspirasi WHERE nisn='$nisn')");

    // 3. Hapus data aspirasi siswa
    mysqli_query($koneksi, "DELETE FROM aspirasi WHERE nisn='$nisn'");

    // 4. Baru hapus data siswanya
    $hapus = mysqli_query($koneksi, "DELETE FROM siswa WHERE nisn='$nisn'");

    if ($hapus) {
        header("location:admin_dashboard.php?page=siswa&status=sukses_hapus");
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
} else {
    header("location:admin_dashboard.php?page=siswa");
}
?>