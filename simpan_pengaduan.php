<?php
session_start();
include 'koneksi.php';

// Pastikan hanya siswa yang bisa akses proses ini
if(!isset($_SESSION['level']) || $_SESSION['level'] != 'siswa'){
    header("location:login_siswa.php");
    exit();
}

// Cek apakah tombol submit sudah diklik
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tgl_pengaduan = date("Y-m-d");
    $nisn          = $_SESSION['user']; // NISN diambil dari session login
    $id_kategori   = $_POST['id_kategori'];
    $lokasi        = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $isi_laporan   = mysqli_real_escape_string($koneksi, $_POST['isi_laporan']);
    
    // Inisialisasi variabel foto
    $nama_foto = "";

    // Proses Upload Foto (Jika ada file yang dipilih)
    if (isset($_FILES['foto']['name']) && $_FILES['foto']['name'] != "") {
        $foto_nama = $_FILES['foto']['name'];
        $foto_size = $_FILES['foto']['size'];
        $foto_tmp  = $_FILES['foto']['tmp_name'];
        $ekstensi_boleh = array('png', 'jpg', 'jpeg');
        $x = explode('.', $foto_nama);
        $ekstensi = strtolower(end($x));

        // Validasi Ekstensi & Ukuran (Max 2MB)
        if (in_array($ekstensi, $ekstensi_boleh) === true) {
            if ($foto_size < 2044070) { 
                // Beri nama unik pada foto agar tidak tertukar
                $nama_foto = date('dmYHis') . '_' . $foto_nama;
                move_uploaded_file($foto_tmp, 'img/' . $nama_foto);
            } else {
                echo "<script>alert('Ukuran foto terlalu besar (Max 2MB)'); window.history.back();</script>";
                exit();
            }
        } else {
            echo "<script>alert('Ekstensi file tidak diperbolehkan (Gunakan JPG/PNG)'); window.history.back();</script>";
            exit();
        }
    }

    // Insert ke Database (Sesuai urutan kolom tabel aspirasi kamu)
    // Urutan: id_pengaduan (NULL), tgl, nisn, isi, foto, status ('0'), id_kategori, lokasi
    $query = "INSERT INTO aspirasi VALUES (
        NULL, 
        '$tgl_pengaduan', 
        '$nisn', 
        '$isi_laporan', 
        '$nama_foto', 
        '0', 
        '$id_kategori', 
        '$lokasi'
    )";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Aspirasi berhasil terkirim! Terima kasih atas laporan Anda.');
                window.location='siswa_dashboard.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>