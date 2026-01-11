<?php
// --- BAGIAN 1: LOGIKA PEMROSESAN (PHP) ---
// Kita taruh semua logika di atas agar HTML di bawah bersih.

session_start();        // Wajib: Hidupkan fitur session (penyimpanan sementara)
include 'koneksi.php';  // Panggil jembatan ke database

// Cek: Apakah tombol "MASUK DASHBOARD" (name="login") sudah diklik?
if(isset($_POST['login'])){

    // 1. Ambil data yang diketik user di form
    $nim_input      = $_POST['nim'];
    $password_input = $_POST['password'];

    // 2. Tanya Database: "Ada gak user dengan NIM ini?"
    $query_cek = mysqli_query($conn, "SELECT * FROM tb_user WHERE nim='$nim_input'");

    // 3. Cek Hasilnya
    if(mysqli_num_rows($query_cek) > 0){
        
        // Tahap A: Jika NIM ditemukan, ambil datanya
        $data_user = mysqli_fetch_assoc($query_cek);

        // Tahap B: Verifikasi Password
        // password_verify() bertugas mencocokkan password ketikan user dengan password acak (hash) di database
        if(password_verify($password_input, $data_user['password'])){
            
            // SUKSES: Buat Tiket Session
            $_SESSION['nim'] = $data_user['nim'];
            
            // Arahkan ke Dashboard
            header("location:index.php"); 
            
        } else {
            // GAGAL: Password Salah
            echo "<script>alert('Password yang Anda masukkan SALAH!');</script>";
        }

    } else {
        // GAGAL: NIM tidak ada di database
        echo "<script>alert('NIM tidak ditemukan / Belum terdaftar!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-login">

    <div class="login-box">
        
        <h2 style="color:#1565c0;">UNIVERSITY OF DREAMS</h2>
        <p>Sistem Informasi Akademik</p>
        
        <form method="POST">
            
            <input type="text" name="nim" class="input-form" placeholder="Masukkan NIM" required>
            
            <input type="password" name="password" class="input-form" placeholder="Masukkan Password" required>
            
            <button type="submit" name="login" class="btn btn-blue">MASUK DASHBOARD</button>
        
        </form>
        
        <br>
        <a href="register.php">Belum punya akun? Daftar disini</a>

    </div>

</body>
</html>