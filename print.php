<?php
include 'koneksi.php';
session_start();

// Validasi Admin
if (!isset($_SESSION['level'])) { header("location:login_admin.php"); exit; }

// Filter Tanggal (Opsional)
$tgl_awal  = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-d');

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Aspirasi Siswa</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 12pt; color: #000; }
        .container { width: 100%; max-width: 800px; margin: 0 auto; }
        
        /* Kop Surat */
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px double #000; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18pt; text-transform: uppercase; }
        .header h3 { margin: 5px 0; font-size: 14pt; }
        .header p { margin: 0; font-size: 10pt; font-style: italic; }
        .logo { width: 80px; height: 80px; position: absolute; left: 0; top: 0; }
        .header-content { position: relative; min-height: 80px; padding-left: 0; }

        /* Judul Laporan */
        .judul-laporan { text-align: center; margin-bottom: 20px; }
        .judul-laporan h4 { margin: 0; text-decoration: underline; }

        /* Tabel */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table, th, td { border: 1px solid #000; }
        th { background-color: #f2f2f2; padding: 8px; text-align: center; font-weight: bold; }
        td { padding: 6px 8px; vertical-align: top; }
        
        /* Tanda Tangan */
        .signature { width: 100%; margin-top: 50px; display: flex; justify-content: flex-end; }
        .signature-box { width: 250px; text-align: center; }
        .signature-box p { margin: 0; }
        .ttd-space { height: 70px; }

        /* Tombol Print (Hilang saat diprint) */
        .no-print { background: #333; color: #fff; padding: 10px; text-align: center; margin-bottom: 20px; font-family: sans-serif; }
        .btn-print { background: #fff; color: #333; padding: 5px 15px; text-decoration: none; border-radius: 3px; font-weight: bold; cursor: pointer; }

        @media print {
            .no-print { display: none; }
            @page { margin: 2cm; size: A4 portrait; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        Filter: <?= date('d M Y', strtotime($tgl_awal)) ?> s/d <?= date('d M Y', strtotime($tgl_akhir)) ?>
        | <button onclick="window.print()" class="btn-print">Cetak Laporan</button>
    </div>

    <div class="container">
        <div class="header">
            <div class="header-content">
                <img src="https://via.placeholder.com/80?text=LOGO" class="logo" alt="Logo"> 
                <h2>PEMERINTAH PROVINSI JAWA TIMUR</h2>
                <h3>SMK NEGERI CONTOH JAKARTA</h3>
                <p>Jl. Pendidikan No. 123, Kota Administrasi, Telp: (021) 12345678</p>
                <p>Website: www.smkcontoh.sch.id | Email: info@smkcontoh.sch.id</p>
            </div>
        </div>

        <div class="judul-laporan">
            <h4>LAPORAN PENGADUAN SISWA</h4>
            <span style="font-size: 11pt;">Periode: <?= date('d F Y', strtotime($tgl_awal)) ?> s.d. <?= date('d F Y', strtotime($tgl_akhir)) ?></span>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Tanggal</th>
                    <th width="15%">NISN</th>
                    <th width="35%">Isi Aduan</th>
                    <th width="20%">Tanggapan Admin</th>
                    <th width="10%">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $query = mysqli_query($koneksi, "SELECT a.*, t.tanggapan FROM aspirasi a 
                                                LEFT JOIN tanggapan t ON a.id_pengaduan = t.id_pengaduan 
                                                WHERE a.tgl_pengaduan BETWEEN '$tgl_awal' AND '$tgl_akhir'
                                                ORDER BY a.tgl_pengaduan ASC");
                
                if(mysqli_num_rows($query) > 0):
                    while($r = mysqli_fetch_assoc($query)):
                ?>
                <tr>
                    <td style="text-align:center;"><?= $no++ ?></td>
                    <td style="text-align:center;"><?= date('d/m/Y', strtotime($r['tgl_pengaduan'])) ?></td>
                    <td style="text-align:center;"><?= $r['nisn'] ?></td>
                    <td><?= $r['isi_laporan'] ?></td>
                    <td><?= $r['tanggapan'] ? $r['tanggapan'] : '-' ?></td>
                    <td style="text-align:center; text-transform:uppercase; font-size: 10pt;"><?= $r['status'] ?></td>
                </tr>
                <?php 
                    endwhile;
                else:
                ?>
                <tr>
                    <td colspan="6" style="text-align:center; padding: 20px;">Tidak ada data pada periode ini.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="signature">
            <div class="signature-box">
                <p>Malang, <?= date('d F Y') ?></p>
                <p>Kepala Tata Usaha,</p>
                <div class="ttd-space"></div>
                <p style="font-weight: bold; text-decoration: underline;"><?= $_SESSION['nama'] ?></p>
                <p>NIP. 19800101 200001 1 001</p>
            </div>
        </div>
    </div>

</body>
</html>