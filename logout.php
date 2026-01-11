<?php
// --- BAGIAN 1: CARI SESI YANG AKTIF ---
// Unik memang, sebelum mematikan sesi, kita harus "menghidupkan" atau "memanggilnya" dulu.
// Tujuannya agar server tahu, sesi milik SIAPA yang mau dihapus.
session_start();

// --- BAGIAN 2: HANCURKAN SESI ---
// Ini perintah intinya.
// Semua data seperti $_SESSION['nim'] akan dihapus dari memori server.
// Ibarat merobek tiket masuk, jadi tiketnya tidak berlaku lagi.
session_destroy();

// --- BAGIAN 3: ALIH KAN HALAMAN ---
// Setelah "diusir" (datanya dihapus), user dikembalikan ke halaman depan (Login).
header("location:login.php");
?>