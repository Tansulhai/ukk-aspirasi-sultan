<?php
session_start();
include 'koneksi.php';

// Proteksi: Hanya admin/petugas yang boleh akses
if (!isset($_SESSION['level'])) {
    header("location:login_admin.php");
    exit;
}

if (isset($_POST['update_siswa'])) {
    $nisn = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cek apakah password diisi atau dikosongkan
    if (!empty($password)) {
        // Jika password diisi, maka update beserta passwordnya
        $query = "UPDATE siswa SET nama_lengkap='$nama', kelas='$kelas', password='$password' WHERE nisn='$nisn'";
    } else {
        // Jika password kosong, update nama dan kelas saja
        $query = "UPDATE siswa SET nama_lengkap='$nama', kelas='$kelas' WHERE nisn='$nisn'";
    }

    $update = mysqli_query($koneksi, $query);

    if ($update) {
        header("location:admin_dashboard.php?page=siswa&status=sukses_edit");
    } else {
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
} else {
    header("location:admin_dashboard.php?page=siswa");
}
?>