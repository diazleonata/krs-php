<?php
// --- BAGIAN 1: PERSIAPAN DATA (PHP) ---
session_start(); 
include 'koneksi.php';

// Cek apakah user sudah login? Kalau belum, tendang ke login.php
if(!isset($_SESSION['nim'])){ 
    header("location:login.php"); 
    exit; 
}

// Ambil Data Profil Mahasiswa yang sedang login
$nim_login = $_SESSION['nim'];
$query_mhs = mysqli_query($conn, "SELECT * FROM tb_mahasiswa WHERE nim='$nim_login'");
$mhs       = mysqli_fetch_assoc($query_mhs);

// Jika data tidak ditemukan (misal database error), paksa logout
if(!$mhs){ header("location:logout.php"); exit; }

// Siapkan Data KRS (Query ini kita taruh atas biar HTML di bawah bersih)
// Kita gabungkan (JOIN) tabel KRS, Matkul, dan Dosen
$query_krs = "SELECT k.*, mk.nama_matkul, mk.sks, d.nama_dosen 
              FROM tb_krs k 
              JOIN tb_matkul mk ON k.id_matkul = mk.id_matkul 
              JOIN tb_dosen d ON mk.id_dosen = d.id_dosen 
              WHERE k.nim = '$nim_login' 
              ORDER BY k.semester ASC";

$hasil_krs = mysqli_query($conn, $query_krs);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
</head>
<body>

    <div class="navbar">
        <h3>UNIVERSITY OF DREAMS</h3>
        <div>
            <a href="index.php" class="menu-item active">Dashboard</a>
            <a href="pengajuan.php" class="menu-item">Pengajuan KRS</a>
            <a href="logout.php" class="btn btn-red" style="margin-left:15px;">Logout</a>
        </div>
    </div>

    <div class="container" id="area_cetak" style="background:white; padding:40px;">
        
        <div style="text-align:center; border-bottom:3px solid #1565c0; padding-bottom:15px; margin-bottom:25px;">
            <h1 style="color:#1565c0; margin:0;">UNIVERSITY OF DREAMS</h1>
            <p>Fakultas Ilmu Komputer - Jl. Pendidikan No. 1, Indonesia</p>
        </div>

        <div class="card" style="box-shadow:none; border:1px solid #ccc;">
            <h3 style="color:#1565c0; margin-top:0;">DATA MAHASISWA</h3>
            <table style="border:none;">
                <tr><td width="150" style="border:none;">NIM</td><td style="border:none;">: <?= $mhs['nim']; ?></td></tr>
                <tr><td style="border:none;">Nama Lengkap</td><td style="border:none;">: <?= $mhs['nama_mhs']; ?></td></tr>
                <tr><td style="border:none;">Prodi</td><td style="border:none;">: <?= $mhs['prodi']; ?></td></tr>
                <tr><td style="border:none;">Dosen Wali</td><td style="border:none;">: <?= $mhs['dosen_wali']; ?></td></tr>
            </table>
        </div>

        <div class="card" style="box-shadow:none; border:1px solid #ccc;">
            <h3 style="color:#1565c0; margin-top:0;">KARTU RENCANA STUDI (KRS)</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Semester</th>
                        <th>Mata Kuliah</th>
                        <th>Kelas</th>
                        <th>SKS</th>
                        <th>Dosen Pengampu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $total_sks = 0;

                    // Cek apakah ada data KRS?
                    if(mysqli_num_rows($hasil_krs) > 0){
                        
                        // Ulangi (Looping) sebanyak data yang ditemukan
                        while($data = mysqli_fetch_assoc($hasil_krs)){ 
                            $total_sks += $data['sks']; // Hitung total SKS
                    ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $data['semester']; ?></td>
                                <td><?= $data['nama_matkul']; ?></td>
                                <td align="center">
                                    <span style="background:#e3f2fd; padding:2px 8px; border-radius:4px;">
                                        <?= $data['kelas']; ?>
                                    </span>
                                </td>
                                <td align="center"><?= $data['sks']; ?></td>
                                <td><?= $data['nama_dosen']; ?></td>
                            </tr>
                    <?php 
                        } // Tutup Kurung While
                    } else { 
                        // Jika tidak ada data
                        echo "<tr><td colspan='6' align='center'>Belum ada mata kuliah yang diambil.</td></tr>"; 
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr style="background:#f0f0f0; font-weight:bold;">
                        <td colspan="4" align="right">Total SKS:</td>
                        <td align="center"><?= $total_sks; ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div style="display:flex; justify-content:space-between; margin-top:60px; padding:0 30px;">
            <div style="text-align:center;">
                <p>Mengetahui,<br>Dosen Wali</p><br><br><br>
                <p style="border-top:1px solid black; font-weight:bold;"><?= $mhs['dosen_wali']; ?></p>
            </div>
            <div style="text-align:center;">
                <p>Mahasiswa Yang Bersangkutan</p><br><br><br>
                <p style="border-top:1px solid black; font-weight:bold;"><?= $mhs['nama_mhs']; ?></p>
            </div>
        </div>
    </div>

    <div style="text-align:center; margin:30px;">
        <button onclick="unduhPNG()" class="btn btn-purple">💾 DOWNLOAD KRS (PNG)</button>
    </div>

    <script>
    function unduhPNG() {
        // Ambil elemen dengan id="area_cetak" lalu foto
        html2canvas(document.getElementById("area_cetak")).then(canvas => {
            var link = document.createElement('a');
            link.download = 'KRS_Saya.png';       // Nama file saat didownload
            link.href = canvas.toDataURL("image/png");
            link.click();
        });
    }
    </script>
</body>
</html>