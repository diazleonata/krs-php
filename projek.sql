-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql213.infinityfree.com
-- Waktu pembuatan: 11 Jan 2026 pada 06.15
-- Versi server: 11.4.9-MariaDB
-- Versi PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_40828069_db_akademi_baru`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_dosen`
--

CREATE TABLE `tb_dosen` (
  `id_dosen` varchar(5) NOT NULL,
  `nama_dosen` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_dosen`
--

INSERT INTO `tb_dosen` (`id_dosen`, `nama_dosen`) VALUES
('D01', 'Prof. Dr. Budi Harsono, M.Kom.'),
('D02', 'Dr. Siti Aminah, S.T., M.T.'),
('D03', 'Rahmat Hidayat, Ph.D.'),
('D04', 'Dewi Sartika, M.Cs.'),
('D05', 'Ir. Eko Prasetyo, M.Eng.'),
('D06', 'Linda Kusuma, S.Pd., M.Hum.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_krs`
--

CREATE TABLE `tb_krs` (
  `id_krs` int(11) NOT NULL,
  `nim` varchar(10) DEFAULT NULL,
  `id_matkul` varchar(5) DEFAULT NULL,
  `semester` varchar(20) DEFAULT NULL,
  `kelas` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_krs`
--

INSERT INTO `tb_krs` (`id_krs`, `nim`, `id_matkul`, `semester`, `kelas`) VALUES
(7, '25SA11A057', 'MK201', 'Semester 1', 'Kelas A'),
(8, '25SA11A057', 'MK203', 'Semester 1', 'Kelas A'),
(9, '25SA11A057', 'MK204', 'Semester 1', 'Kelas A'),
(10, '25SA11A057', 'MK205', 'Semester 1', 'Kelas A'),
(11, '25SA11A057', 'MK202', 'Semester 1', 'Kelas A');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_mahasiswa`
--

CREATE TABLE `tb_mahasiswa` (
  `nim` varchar(10) NOT NULL,
  `nama_mhs` varchar(50) DEFAULT NULL,
  `fakultas` varchar(50) DEFAULT NULL,
  `prodi` varchar(50) DEFAULT NULL,
  `angkatan` varchar(4) DEFAULT NULL,
  `dosen_wali` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_mahasiswa`
--

INSERT INTO `tb_mahasiswa` (`nim`, `nama_mhs`, `fakultas`, `prodi`, `angkatan`, `dosen_wali`) VALUES
('2025', 'ff', 'Ilmu Komputer', 'Teknik Informatika', '2222', 'Dr. Siti Aminah, S.T., M.T.'),
('25SA11A057', 'FARHAN NURZAKY', 'Ilmu Komputer', 'Teknik Informatika', '2020', 'Dewi Sartika, M.Cs.'),
('333', '333', 'Ilmu Komputer', 'Teknik Informatika', '2025', 'Prof. Dr. Budi Harsono, M.Kom.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_matkul`
--

CREATE TABLE `tb_matkul` (
  `id_matkul` varchar(5) NOT NULL,
  `nama_matkul` varchar(50) DEFAULT NULL,
  `sks` int(11) DEFAULT NULL,
  `semester_paket` varchar(20) DEFAULT NULL,
  `id_dosen` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_matkul`
--

INSERT INTO `tb_matkul` (`id_matkul`, `nama_matkul`, `sks`, `semester_paket`, `id_dosen`) VALUES
('MK101', 'Dasar Pemrograman', 4, 'Semester 1', 'D01'),
('MK102', 'Pengantar Teknologi Info', 2, 'Semester 1', 'D02'),
('MK103', 'Kalkulus Informatika', 3, 'Semester 1', 'D04'),
('MK104', 'Bahasa Inggris', 2, 'Semester 1', 'D06'),
('MK105', 'Logika Informatika', 3, 'Semester 1', 'D04'),
('MK201', 'Algoritma & Struktur Data', 4, 'Semester 2', 'D01'),
('MK202', 'Statistika Probabilitas', 3, 'Semester 2', 'D03'),
('MK203', 'Arsitektur Komputer', 3, 'Semester 2', 'D05'),
('MK204', 'Interaksi Manusia Komputer', 3, 'Semester 2', 'D06'),
('MK205', 'Pendidikan Pancasila', 2, 'Semester 2', 'D06'),
('MK301', 'Basis Data 1', 4, 'Semester 3', 'D03'),
('MK302', 'Sistem Operasi', 3, 'Semester 3', 'D05'),
('MK303', 'Pemrograman Web 1', 3, 'Semester 3', 'D01'),
('MK304', 'Aljabar Linear', 3, 'Semester 3', 'D04'),
('MK305', 'Jaringan Komputer Dasar', 3, 'Semester 3', 'D02'),
('MK401', 'Jaringan Komputer Lanjut', 3, 'Semester 4', 'D02'),
('MK402', 'Rekayasa Perangkat Lunak', 3, 'Semester 4', 'D01'),
('MK403', 'Kecerdasan Buatan (AI)', 3, 'Semester 4', 'D03'),
('MK404', 'Pemrograman Web 2', 3, 'Semester 4', 'D01'),
('MK405', 'Basis Data Lanjut', 3, 'Semester 4', 'D03'),
('MK501', 'Keamanan Siber (Cyber Sec)', 3, 'Semester 5', 'D02'),
('MK502', 'Pemrograman Mobile', 4, 'Semester 5', 'D01'),
('MK503', 'Data Mining', 3, 'Semester 5', 'D03'),
('MK504', 'Internet of Things (IoT)', 3, 'Semester 5', 'D05'),
('MK505', 'Metode Penelitian', 2, 'Semester 5', 'D06'),
('MK601', 'Kerja Praktik / Magang', 4, 'Semester 6', 'D05'),
('MK602', 'Kuliah Kerja Nyata (KKN)', 4, 'Semester 6', 'D06'),
('MK603', 'Technopreneurship', 2, 'Semester 6', 'D04'),
('MK701', 'Seminar Proposal Skripsi', 2, 'Semester 7', 'D01'),
('MK702', 'Etika Profesi IT', 2, 'Semester 7', 'D02'),
('MK703', 'Manajemen Proyek IT', 3, 'Semester 7', 'D05'),
('MK801', 'Tugas Akhir / Skripsi', 6, 'Semester 8', 'D01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `nim` varchar(10) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nim`, `password`) VALUES
(1, '25SA11A057', '$2y$10$0XIUv3lDi9MQSflEWVdxs.J3EWl34lbEMCO1TARGHAAU01Euh714i'),
(2, '2025', '$2y$10$qDV1TfxTZZQPPfXI2nox9uLZ7bF9CxQxqtM0SYcDZNQ9cMut1Ww7e'),
(3, '333', '$2y$10$dOOU5BCajt0.d7LFt4xqi.jja8jVL.BxJFibA9ZKtPfKoSVhSlbjy');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_dosen`
--
ALTER TABLE `tb_dosen`
  ADD PRIMARY KEY (`id_dosen`);

--
-- Indeks untuk tabel `tb_krs`
--
ALTER TABLE `tb_krs`
  ADD PRIMARY KEY (`id_krs`),
  ADD KEY `nim` (`nim`),
  ADD KEY `id_matkul` (`id_matkul`);

--
-- Indeks untuk tabel `tb_mahasiswa`
--
ALTER TABLE `tb_mahasiswa`
  ADD PRIMARY KEY (`nim`);

--
-- Indeks untuk tabel `tb_matkul`
--
ALTER TABLE `tb_matkul`
  ADD PRIMARY KEY (`id_matkul`),
  ADD KEY `id_dosen` (`id_dosen`);

--
-- Indeks untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `nim` (`nim`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_krs`
--
ALTER TABLE `tb_krs`
  MODIFY `id_krs` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tb_krs`
--
ALTER TABLE `tb_krs`
  ADD CONSTRAINT `tb_krs_ibfk_1` FOREIGN KEY (`nim`) REFERENCES `tb_mahasiswa` (`nim`),
  ADD CONSTRAINT `tb_krs_ibfk_2` FOREIGN KEY (`id_matkul`) REFERENCES `tb_matkul` (`id_matkul`);

--
-- Ketidakleluasaan untuk tabel `tb_matkul`
--
ALTER TABLE `tb_matkul`
  ADD CONSTRAINT `tb_matkul_ibfk_1` FOREIGN KEY (`id_dosen`) REFERENCES `tb_dosen` (`id_dosen`);

--
-- Ketidakleluasaan untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  ADD CONSTRAINT `tb_user_ibfk_1` FOREIGN KEY (`nim`) REFERENCES `tb_mahasiswa` (`nim`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
