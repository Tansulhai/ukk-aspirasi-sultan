<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Ambil nama file foto dulu untuk dihapus dari folder
    $cari = mysqli_query($koneksi, "SELECT foto FROM aspirasi WHERE id_pengaduan = '$id'");
    $data = mysqli_fetch_assoc($cari);
    
    if ($data['foto'] != "" && file_exists("img/" . $data['foto'])) {
        unlink("img/" . $data['foto']);
    }

    // 2. Hapus tanggapan terkait (relasi)
    mysqli_query($koneksi, "DELETE FROM tanggapan WHERE id_pengaduan = '$id'");

    // 3. Hapus data utama di tabel aspirasi
    $hapus = mysqli_query($koneksi, "DELETE FROM aspirasi WHERE id_pengaduan = '$id'");

    if ($hapus) {
        echo "<script>alert('Data Berhasil Dihapus'); window.location='admin_dashboard.php';</script>";
    }
}
?>