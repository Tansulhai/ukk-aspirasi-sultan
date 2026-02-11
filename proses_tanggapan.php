<?php
session_start();
include 'koneksi.php';

$id_pengaduan = $_POST['id_pengaduan'];
$id_petugas   = $_POST['id_petugas'];
$tanggapan    = $_POST['tanggapan'];
$status       = $_POST['status'];
$tgl_sekarang = date('Y-m-d');
$action       = $_POST['action_type']; // 'baru' atau 'edit'

if ($action == 'edit') {
    // LOGIKA UPDATE (EDIT)
    $id_tanggapan = $_POST['id_tanggapan'];
    
    // Update isi tanggapan
    $query_tanggapan = mysqli_query($koneksi, "UPDATE tanggapan SET tanggapan='$tanggapan', tgl_tanggapan='$tgl_sekarang', id_petugas='$id_petugas' WHERE id_tanggapan='$id_tanggapan'");
    
    // Update status aspirasi
    $query_aspirasi = mysqli_query($koneksi, "UPDATE aspirasi SET status='$status' WHERE id_pengaduan='$id_pengaduan'");

} else {
    // LOGIKA INSERT (BARU)
    $query_tanggapan = mysqli_query($koneksi, "INSERT INTO tanggapan VALUES(NULL, '$id_pengaduan', '$tgl_sekarang', '$tanggapan', '$id_petugas')");
    
    // Update status aspirasi
    $query_aspirasi = mysqli_query($koneksi, "UPDATE aspirasi SET status='$status' WHERE id_pengaduan='$id_pengaduan'");
}

if ($query_tanggapan && $query_aspirasi) {
    header("location:admin_dashboard.php?page=laporan&status=sukses_edit");
} else {
    echo "<script>alert('Gagal menyimpan data!'); window.history.back();</script>";
}
?>