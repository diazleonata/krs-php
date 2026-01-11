<?php
// ==========================================
// BAGIAN 1: LOGIKA PEMROGRAMAN (BACKEND)
// ==========================================

include 'koneksi.php'; // Panggil database dulu

// Cek: Apakah tombol "DAFTAR SEKARANG" sudah diklik?
if(isset($_POST['daftar'])){

    // 1. Tampung data dari form ke variabel biar mudah dipanggil
    $nim        = $_POST['nim'];
    $nama       = $_POST['nama'];
    $fakultas   = $_POST['fakultas'];
    $prodi      = $_POST['prodi'];
    $angkatan   = $_POST['angkatan'];
    $dosen_wali = $_POST['dosen_wali'];
    $password   = $_POST['password'];

    // 2. Amankan Password (Enkripsi)
    $pass_aman = password_hash($password, PASSWORD_DEFAULT);

    // 3. Masukkan ke Tabel Mahasiswa (Data Diri)
    // Kita pisah query-nya ke variabel biar tidak kepanjangan
    $query_mhs = "INSERT INTO tb_mahasiswa 
                  VALUES ('$nim', '$nama', '$fakultas', '$prodi', '$angkatan', '$dosen_wali')";
    
    // Jalankan Query Mahasiswa
    $simpan_mhs = mysqli_query($conn, $query_mhs);

    // 4. Cek apakah berhasil disimpan?
    if($simpan_mhs){
        // Jika Berhasil, lanjut simpan ke Tabel User (Untuk Login)
        // ID User kita kasih NULL karena dia Auto Increment (Otomatis nambah)
        $query_user = "INSERT INTO tb_user VALUES (NULL, '$nim', '$pass_aman')";
        mysqli_query($conn, $query_user);

        // Beri pesan sukses dan pindah ke Login
        echo "<script>
                alert('Pendaftaran Berhasil! Silakan Login.');
                window.location='login.php';
              </script>";
    } else {
        // Jika Gagal (Biasanya karena NIM sudah ada)
        echo "<script>alert('Gagal Mendaftar! NIM mungkin sudah terdaftar.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-login">

    <div class="login-box">
        <h2 style="color:#1565c0;">DAFTAR AKUN BARU</h2>
        
        <form method="POST">
            <input type="text" name="nim" class="input-form" placeholder="NIM" required>
            <input type="text" name="nama" class="input-form" placeholder="Nama Lengkap" required>
            
            <select name="fakultas" class="input-form" required>
                <option value="">- Pilih Fakultas -</option>
                <option value="Ilmu Komputer">Ilmu Komputer</option>
            </select>
            
            <select name="prodi" class="input-form" required>
                <option value="">- Pilih Prodi -</option>
                <option value="Teknik Informatika">Teknik Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
            </select>
            
            <input type="text" name="angkatan" class="input-form" placeholder="Tahun Angkatan (Contoh: 2024)" required>
            
            <label style="float:left; font-size:12px; font-weight:bold; margin-top:5px;">Pilih Dosen Wali:</label>
            <select name="dosen_wali" class="input-form">
                <?php
                // Kita ambil data dosen dari database
                $query_dosen = mysqli_query($conn, "SELECT * FROM tb_dosen");
                
                // Looping: Tampilkan semua nama dosen yang ditemukan
                while($data_dosen = mysqli_fetch_array($query_dosen)){ 
                    echo "<option value='$data_dosen[nama_dosen]'> $data_dosen[nama_dosen] </option>"; 
                }
                ?>
            </select>

            <input type="password" name="password" class="input-form" placeholder="Buat Password" required>
            
            <button type="submit" name="daftar" class="btn btn-blue">DAFTAR SEKARANG</button>
        </form>

        <br>
        <a href="login.php" style="color:#1565c0;">Sudah punya akun? Login</a>
    </div>

</body>
</html>