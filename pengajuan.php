<?php
// ==========================================
// BAGIAN 1: LOGIKA (BACKEND)
// ==========================================

session_start();
include 'koneksi.php';

// 1. Cek Login: Kalau belum login, usir ke halaman login
if(!isset($_SESSION['nim'])){ 
    header("location:login.php"); 
    exit;
}

// 2. Proses Simpan KRS (Saat tombol diklik)
if(isset($_POST['simpan'])){
    
    // Ambil data dari form
    $nim      = $_SESSION['nim'];
    $matkul   = $_POST['matkul'];
    $semester = $_POST['semester'];
    $kelas    = $_POST['kelas'];

    // Cek: Apakah mata kuliah dipilih?
    if(empty($matkul)){
        echo "<script>alert('Harap pilih Mata Kuliah!');</script>";
    } else {
        // Cek Duplikat: Apakah matkul ini sudah diambil sebelumnya?
        $cek_duplikat = mysqli_query($conn, "SELECT * FROM tb_krs WHERE nim='$nim' AND id_matkul='$matkul'");
        
        if(mysqli_num_rows($cek_duplikat) > 0){
            echo "<script>alert('Mata Kuliah ini sudah Anda ambil!');</script>";
        } else {
            // Simpan ke Database
            $query_simpan = "INSERT INTO tb_krs VALUES (NULL, '$nim', '$matkul', '$semester', '$kelas')";
            
            if(mysqli_query($conn, $query_simpan)){
                echo "<script>alert('Berhasil Menambahkan Matkul!');</script>";
            } else {
                echo "<script>alert('Gagal menyimpan data!');</script>";
            }
        }
    }
}

// 3. Proses Hapus KRS
if(isset($_GET['hapus'])){
    $id_krs = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM tb_krs WHERE id_krs='$id_krs'");
    header("location:pengajuan.php"); // Refresh halaman
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengajuan KRS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="navbar">
        <h3>UNIVERSITY OF DREAMS</h3>
        <div>
            <a href="index.php" class="menu-item">Dashboard</a>
            <a href="pengajuan.php" class="menu-item active">Pengajuan KRS</a>
            <a href="logout.php" class="btn btn-red" style="margin-left:15px;">Logout</a>
        </div>
    </div>

    <div class="container">
        
        <div class="card">
            <h2 style="color:#1565c0; border-bottom:2px solid #eee; padding-bottom:10px;">Formulir Pengajuan KRS</h2>
            
            <form method="POST">
                
                <label><b>1. Pilih Semester:</b></label>
                <select name="semester" class="input-form" required>
                    <option value="Semester 1">Semester 1</option>
                    <?php for($i=2;$i<=8;$i++){ echo "<option value='Semester $i'>Semester $i</option>"; } ?>
                </select>

                <label><b>2. Pilih Kelas:</b></label>
                <select name="kelas" class="input-form">
                    <option value="Kelas A">Kelas A (Pagi)</option>
                    <option value="Kelas B">Kelas B (Siang)</option>
                    <option value="Kelas C">Kelas C (Sore)</option>
                </select>

                <label><b>3. Pilih Mata Kuliah:</b></label>
                <select name="matkul" class="input-form" required>
                    <option value="">- Cari Mata Kuliah -</option>
                    <?php
                    // Ambil SEMUA data matkul + nama dosen
                    // Kita urutkan berdasarkan 'semester_paket' supaya yang Semester 1 ada di paling atas
                    $query_matkul = mysqli_query($conn, "SELECT mk.*, d.nama_dosen 
                                                         FROM tb_matkul mk 
                                                         JOIN tb_dosen d ON mk.id_dosen = d.id_dosen 
                                                         ORDER BY mk.semester_paket ASC, mk.nama_matkul ASC");
                    
                    // Tampilkan dalam dropdown
                    while($data = mysqli_fetch_array($query_matkul)){
                        echo "<option value='$data[id_matkul]'> [$data[semester_paket]] $data[nama_matkul] ($data[sks] SKS) - $data[nama_dosen] </option>";
                    }
                    ?>
                </select>

                <br>
                <button type="submit" name="simpan" class="btn btn-blue" style="width:auto;">+ TAMBAHKAN KE KRS</button>
            </form>
        </div>

        <div class="card">
            <h3>Mata Kuliah Yang Telah Diambil</h3>
            <table>
                <thead>
                    <tr>
                        <th>Semester</th>
                        <th>Mata Kuliah</th>
                        <th>Kelas</th>
                        <th>SKS</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Ambil data KRS milik mahasiswa yang login
                    $nim_login = $_SESSION['nim'];
                    $query_krs = mysqli_query($conn, "SELECT k.*, mk.nama_matkul, mk.sks 
                                                      FROM tb_krs k 
                                                      JOIN tb_matkul mk ON k.id_matkul = mk.id_matkul 
                                                      WHERE k.nim='$nim_login' 
                                                      ORDER BY k.semester ASC");
                    
                    if(mysqli_num_rows($query_krs) > 0){
                        // Looping Data
                        while($data = mysqli_fetch_assoc($query_krs)){
                    ?>
                            <tr>
                                <td><?= $data['semester']; ?></td>
                                <td><?= $data['nama_matkul']; ?></td>
                                <td>
                                    <span style="background:#e3f2fd; padding:2px 8px; border-radius:4px;">
                                        <?= $data['kelas']; ?>
                                    </span>
                                </td>
                                <td><?= $data['sks']; ?></td>
                                <td>
                                    <a href="pengajuan.php?hapus=<?= $data['id_krs']; ?>" class="btn btn-red" style="font-size:12px; padding:5px 10px;" onclick="return confirm('Hapus Matkul ini?')">Hapus</a>
                                </td>
                            </tr>
                    <?php 
                        } // Akhir While
                    } else { 
                        echo "<tr><td colspan='5' align='center'>Belum ada data.</td></tr>"; 
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>