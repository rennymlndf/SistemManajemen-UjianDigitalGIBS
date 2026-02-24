-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 05, 2026 at 09:40 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cbt_eschool`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama_admin` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `nama_admin`, `password`, `created_at`) VALUES
(2, 'administrator', 'Renny Melanda Febriyanti', '$2y$10$ToodhIVTtnx9n.XGMCoZTOvx5hv.IGjL74dwHUbASii84FdoHvmBa', '2025-12-03 06:51:11');

-- --------------------------------------------------------

--
-- Table structure for table `butir_soal`
--

CREATE TABLE `butir_soal` (
  `id_soal` int(11) NOT NULL,
  `nomer_soal` int(11) NOT NULL,
  `kode_soal` varchar(50) NOT NULL,
  `pertanyaan` text NOT NULL,
  `tipe_soal` enum('Pilihan Ganda','Pilihan Ganda Kompleks','Benar/Salah','Uraian','Menjodohkan') NOT NULL,
  `pilihan_1` varchar(255) DEFAULT NULL,
  `pilihan_2` varchar(255) DEFAULT NULL,
  `pilihan_3` varchar(255) DEFAULT NULL,
  `pilihan_4` varchar(255) DEFAULT NULL,
  `jawaban_benar` text DEFAULT NULL,
  `status_soal` enum('Aktif','Tidak Aktif') DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `butir_soal`
--

INSERT INTO `butir_soal` (`id_soal`, `nomer_soal`, `kode_soal`, `pertanyaan`, `tipe_soal`, `pilihan_1`, `pilihan_2`, `pilihan_3`, `pilihan_4`, `jawaban_benar`, `status_soal`, `created_at`) VALUES
(1, 1, 'MTK01', 'Sebuah persegi panjang memiliki panjang 15 cm dan lebar 10 cm.<div>Luas persegi panjang tersebut adalah …</div>', 'Pilihan Ganda', '100 cm²', '125 cm²', '150 cm²', '300 cm²', 'pilihan_3', 'Aktif', '2025-12-28 12:53:37'),
(2, 2, 'MTK01', 'Sebuah segitiga memiliki alas 12 cm dan tinggi 8 cm.<div>Luas segitiga tersebut adalah …</div>', 'Pilihan Ganda', '48 cm²', '64 cm²', '96 cm²', '192 cm²', 'pilihan_1', 'Aktif', '2025-12-28 13:02:14'),
(3, 3, 'MTK01', 'Jari-jari sebuah lingkaran adalah 14 cm.<div>Keliling lingkaran tersebut adalah … (π = 22/7)</div>', 'Pilihan Ganda', '44 cm', '88 cm', '132 cm', '616 cm', 'pilihan_2', 'Aktif', '2025-12-28 13:05:23'),
(4, 4, 'MTK01', 'Sebuah jajar genjang memiliki alas 18 cm dan tinggi 10 cm.<div>Luas jajar genjang tersebut adalah …</div>', 'Pilihan Ganda', '90 cm²', '120 cm²', '180 cm²', '360 cm²', 'pilihan_3', 'Aktif', '2025-12-28 13:07:14'),
(5, 5, 'MTK01', 'Diagonal-diagonal sebuah belah ketupat masing-masing 16 cm dan 12 cm.<div>Luas belah ketupat tersebut adalah …</div>', 'Pilihan Ganda', '96 cm²', '112 cm²', '192 cm²', '384 cm²', 'pilihan_3', 'Aktif', '2025-12-28 13:08:00');

-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE `chat` (
  `id` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `pesan` text NOT NULL,
  `waktu` datetime DEFAULT current_timestamp(),
  `deleted` tinyint(1) DEFAULT 0,
  `role` enum('siswa','admin') NOT NULL DEFAULT 'siswa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chat`
--

INSERT INTO `chat` (`id`, `id_user`, `pesan`, `waktu`, `deleted`, `role`) VALUES
(75, 2, 'halooo', '2026-01-02 16:44:04', 0, 'admin'),
(76, 2, 'haiii', '2026-01-02 16:44:15', 0, 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

CREATE TABLE `faq` (
  `id` int(11) NOT NULL,
  `question` text NOT NULL,
  `answer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`id`, `question`, `answer`) VALUES
(1, 'cara Ujian?', 'Siswa dapat mengikuti ujian dengan login ke dashboard, memilih menu \'Ujian\', dan mengikuti instruksi yang tersedia.'),
(2, 'Lupa password', 'Hubungi admin atau Guru untuk reset password'),
(3, 'jawaban hilang', 'Jika koneksi terputus jawaban masih tersimpan dan kamu bisa melanjutkan ujian lagi. Silakan hubungi guru atau admin untuk informasi lebih lanjut.'),
(4, 'hasil ujian', 'Setelah ujian selesai, hasil dapat dilihat pada menu \'Nilai\' di dashboard siswa.'),
(5, 'Perangkat', 'Ujian dapat diakses melalui komputer, laptop, atau perangkat mobile dengan koneksi internet yang stabil.'),
(6, 'Jaringan Terputus', 'Silakan buka kembali aplikasi ujian seperti biasa,  Jika tidak bisa masuk atau muncul pesan error, segera hubungi pengawas atau admin ujian untuk reset login.'),
(13, 'Reset Login.', 'hubungi pengawas atau admin ujian untuk reset login.'),
(20, 'Nilai tersembunyi', 'ya, admin bisa menyembunyikan maupun menampilkan nilai, agar siswa tidak bisa melihat jawaban benar.'),
(21, 'Apa itu CBT?', 'CBT adalah Computer-Based Test atau ujian berbasis komputer.');

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_siswa`
--

CREATE TABLE `jawaban_siswa` (
  `id_jawaban` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `nama_siswa` text NOT NULL,
  `kode_soal` varchar(50) NOT NULL,
  `total_soal` text NOT NULL,
  `jawaban_siswa` text DEFAULT NULL,
  `waktu_sisa` text NOT NULL,
  `waktu_dijawab` timestamp NOT NULL DEFAULT current_timestamp(),
  `status_ujian` enum('Aktif','Non-Aktif','Selesai') DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jawaban_siswa`
--

INSERT INTO `jawaban_siswa` (`id_jawaban`, `id_siswa`, `nama_siswa`, `kode_soal`, `total_soal`, `jawaban_siswa`, `waktu_sisa`, `waktu_dijawab`, `status_ujian`) VALUES
(1, 1, 'Dwina Syifa ', 'MTK01', '', '[1:pilihan_3][2:pilihan_2][3:pilihan_2][4:pilihan_1][5:pilihan_2]', '30', '2025-12-28 12:56:45', 'Selesai'),
(4, 2, 'Ayu Wulandari', 'MTK01', '', '[1:pilihan_1][2:pilihan_3][3:pilihan_2][4:pilihan_3][5:pilihan_2]', '30', '2025-12-28 13:11:49', 'Selesai'),
(6, 3, 'Davina Septiani', 'MTK01', '', '[1:pilihan_3][2:pilihan_3][3:pilihan_2][4:pilihan_2][5:pilihan_2]', '30', '2025-12-28 13:12:46', 'Selesai'),
(8, 4, 'Muhammad Rendy Saputra', 'MTK01', '', '[1:pilihan_3][2:pilihan_2][3:pilihan_2][4:pilihan_3][5:pilihan_2]', '30', '2025-12-28 13:13:50', 'Selesai'),
(10, 5, 'Ahmad Rasyid Ilmi', 'MTK01', '', '[1:pilihan_2][2:pilihan_3][3:pilihan_2][4:pilihan_2][5:pilihan_2]', '30', '2025-12-28 13:14:46', 'Selesai'),
(12, 6, 'Rachel Vivian', 'MTK01', '', '[1:pilihan_3][2:pilihan_1][3:pilihan_2][4:pilihan_3][5:pilihan_3]', '30', '2025-12-28 13:16:17', 'Selesai'),
(14, 7, 'Dwiki Rayyanza', 'MTK01', '', '[1:pilihan_3][2:pilihan_1][3:pilihan_2][4:pilihan_3][5:pilihan_3]', '30', '2025-12-28 13:17:22', 'Selesai');

-- --------------------------------------------------------

--
-- Table structure for table `nilai`
--

CREATE TABLE `nilai` (
  `id_nilai` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `nama_siswa` text NOT NULL,
  `kode_soal` varchar(250) NOT NULL,
  `total_soal` int(11) NOT NULL,
  `jawaban_benar` varchar(100) NOT NULL,
  `jawaban_salah` varchar(100) NOT NULL,
  `jawaban_kurang` varchar(100) NOT NULL,
  `jawaban_siswa` text NOT NULL,
  `kunci` text NOT NULL,
  `nilai` decimal(5,2) NOT NULL,
  `nilai_uraian` decimal(5,2) DEFAULT 0.00,
  `detail_uraian` text NOT NULL,
  `tanggal_ujian` datetime NOT NULL,
  `status_penilaian` enum('otomatis','perlu_dinilai','selesai') DEFAULT 'otomatis'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nilai`
--

INSERT INTO `nilai` (`id_nilai`, `id_siswa`, `nama_siswa`, `kode_soal`, `total_soal`, `jawaban_benar`, `jawaban_salah`, `jawaban_kurang`, `jawaban_siswa`, `kunci`, `nilai`, `nilai_uraian`, `detail_uraian`, `tanggal_ujian`, `status_penilaian`) VALUES
(2, 1, 'Dwina Syifa ', 'MTK01', 5, '2', '3', '0', '[1:pilihan_3][2:pilihan_2][3:pilihan_2][4:pilihan_1][5:pilihan_2]', '[1:pilihan_3],[2:pilihan_1],[3:pilihan_2],[4:pilihan_3],[5:pilihan_3]', 40.00, 0.00, '', '2025-12-28 20:09:56', 'selesai'),
(3, 2, 'Ayu Wulandari', 'MTK01', 5, '2', '3', '0', '[1:pilihan_1][2:pilihan_3][3:pilihan_2][4:pilihan_3][5:pilihan_2]', '[1:pilihan_3],[2:pilihan_1],[3:pilihan_2],[4:pilihan_3],[5:pilihan_3]', 40.00, 0.00, '', '2025-12-28 20:12:15', 'selesai'),
(4, 3, 'Davina Septiani', 'MTK01', 5, '2', '3', '0', '[1:pilihan_3][2:pilihan_3][3:pilihan_2][4:pilihan_2][5:pilihan_2]', '[1:pilihan_3],[2:pilihan_1],[3:pilihan_2],[4:pilihan_3],[5:pilihan_3]', 40.00, 0.00, '', '2025-12-28 20:13:10', 'selesai'),
(5, 4, 'Muhammad Rendy Saputra', 'MTK01', 5, '3', '2', '0', '[1:pilihan_3][2:pilihan_2][3:pilihan_2][4:pilihan_3][5:pilihan_2]', '[1:pilihan_3],[2:pilihan_1],[3:pilihan_2],[4:pilihan_3],[5:pilihan_3]', 60.00, 0.00, '', '2025-12-28 20:14:13', 'selesai'),
(6, 5, 'Ahmad Rasyid Ilmi', 'MTK01', 5, '1', '4', '0', '[1:pilihan_2][2:pilihan_3][3:pilihan_2][4:pilihan_2][5:pilihan_2]', '[1:pilihan_3],[2:pilihan_1],[3:pilihan_2],[4:pilihan_3],[5:pilihan_3]', 20.00, 0.00, '', '2025-12-28 20:15:07', 'selesai'),
(7, 6, 'Rachel Vivian', 'MTK01', 5, '5', '0', '0', '[1:pilihan_3][2:pilihan_1][3:pilihan_2][4:pilihan_3][5:pilihan_3]', '[1:pilihan_3],[2:pilihan_1],[3:pilihan_2],[4:pilihan_3],[5:pilihan_3]', 100.00, 0.00, '', '2025-12-28 20:16:44', 'selesai'),
(8, 7, 'Dwiki Rayyanza', 'MTK01', 5, '5', '0', '0', '[1:pilihan_3][2:pilihan_1][3:pilihan_2][4:pilihan_3][5:pilihan_3]', '[1:pilihan_3],[2:pilihan_1],[3:pilihan_2],[4:pilihan_3],[5:pilihan_3]', 100.00, 0.00, '', '2025-12-28 20:17:44', 'selesai');

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL DEFAULT 1,
  `nama_aplikasi` varchar(100) DEFAULT 'CBT Siswa',
  `logo_sekolah` varchar(255) DEFAULT '',
  `warna_tema` varchar(10) DEFAULT '#0d6efd',
  `waktu_sinkronisasi` int(11) DEFAULT 60,
  `sembunyikan_nilai` tinyint(1) DEFAULT 0,
  `login_ganda` enum('izinkan','blokir') DEFAULT 'blokir',
  `chat` varchar(100) NOT NULL,
  `versi_aplikasi` varchar(20) DEFAULT '1.0.0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama_aplikasi`, `logo_sekolah`, `warna_tema`, `waktu_sinkronisasi`, `sembunyikan_nilai`, `login_ganda`, `chat`, `versi_aplikasi`) VALUES
(1, 'CBT-Eschool', 'logo_1747650742.png', '#2f90c1', 60, 0, 'izinkan', 'izinkan', '1.1.7');

-- --------------------------------------------------------

--
-- Table structure for table `profil`
--

CREATE TABLE `profil` (
  `id` int(11) NOT NULL,
  `encrypt` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profil`
--

INSERT INTO `profil` (`id`, `encrypt`) VALUES
(1, 'JmNvcHk7IDIwMjUgR2x1ZHVnIGNvZGVsaXRl');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `password` text NOT NULL,
  `username` varchar(200) NOT NULL,
  `kelas` varchar(100) NOT NULL,
  `rombel` varchar(100) NOT NULL,
  `status` text NOT NULL DEFAULT 'Nonaktif',
  `session_token` varchar(255) NOT NULL,
  `last_activity` datetime DEFAULT NULL,
  `page_url` text NOT NULL,
  `force_logout` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nama_siswa`, `password`, `username`, `kelas`, `rombel`, `status`, `session_token`, `last_activity`, `page_url`, `force_logout`) VALUES
(1, 'Dwina Syifa ', 'cA6mRmb5yDZ5IwIDzbULPlBkNWdLQTladEY0alNwWXNIclRVTlE9PQ==', 'siswa1', '9', 'A', 'Nonaktif', '09731c202159a995d5c384e0780e11493e1c1d669403b55fe6aab00505e1f512', '2026-01-02 15:48:18', 'http://localhost/cbt-eschool/siswa/dashboard.php', 0),
(2, 'Ayu Wulandari', 'FEuHBfG5HWMi0EY/9DSeWjQ3Tk5mcEpRcjJGc3lVV0ZNOWxWM2c9PQ==', 'siswa2', '9', 'A', 'Nonaktif', '', '2025-12-28 20:12:19', 'http://localhost/cbt-eschool/siswa/dashboard.php', 0),
(3, 'Davina Septiani', 'fjiiPgyUXOgSmfacoui6GXUxeGRWekRkUnVWVGdKU0FhdkpwQkE9PQ==', 'siswa3', '9', 'A', 'Nonaktif', '', '2025-12-28 20:13:15', 'http://localhost/cbt-eschool/siswa/dashboard.php', 0),
(4, 'Muhammad Rendy Saputra', 'eN8YIEiFy9Cak7vBFELcSExzR3dUZThoZFllT3lWSDV3dlFPWUE9PQ==', 'siswa4', '9', 'A', 'Nonaktif', '', '2025-12-28 20:14:17', 'http://localhost/cbt-eschool/siswa/dashboard.php', 0),
(5, 'Ahmad Rasyid Ilmi', 'qXSV6LuJ8APRM9+0NU0H10xrVTJ5WXcralh1Qmt4RVZQUFIxRHc9PQ==', 'siswa5', '9', 'A', 'Nonaktif', '', '2025-12-28 20:15:12', 'http://localhost/cbt-eschool/siswa/dashboard.php', 0),
(6, 'Rachel Vivian', 'IG2bRUyQkixQSXLVx1tcxlV1SEhXWHhxM2UxN2M5a2QweFYzQVE9PQ==', 'siswa6', '9', 'A', 'Nonaktif', '', '2025-12-28 20:16:53', 'http://localhost/cbt-eschool/siswa/ujian.php', 0),
(7, 'Dwiki Rayyanza', 'NANaG2Gm3t37UmFpNeDHm2Q0S3F6M3RxTjRSWm1RWTl2YjIvNkE9PQ==', 'siswa7', '9', 'A', 'Nonaktif', '', '2025-12-28 20:17:49', 'http://localhost/cbt-eschool/siswa/dashboard.php', 0),
(8, 'Lovina Rahayu Sastrabudi', 'zwb07fO8UJKJ1xHo/KjTjHRSUHlSTjBIRFdkSmx2bk1xaUlnSkE9PQ==', 'siswa8', '9', 'A', 'Nonaktif', '', NULL, '', 0),
(9, 'Ghina Maysa Rajabti', '1ThtkFhitpwbOPbbhUzpWmJXWjVQbU83MnBKSzhBRWVzcWZKU0E9PQ==', 'siswa9', '9', 'A', 'Nonaktif', '', NULL, '', 0),
(10, 'Vevi Diah Rahayu', '1M+2zAHG5rqNJNJxuFzKikVhdlEwaDhGVG5HTHkrbW9PWktvc2c9PQ==', 'siswa10', '9', 'A', 'Nonaktif', '', NULL, '', 0),
(11, 'Rizki Bagas Pratama', 'zw2y7mW6BNsZWofCW5jerXFPV1RXaVNjSWdWdy93cW9FUEUrb2c9PQ==', 'siswa11', '9', 'A', 'Nonaktif', '', NULL, '', 0),
(12, 'Julian Putra Febrian', 'gnI/ZVCkj4N8V16LkQU0zm52c3pvM0RIWXhsUDloeTVxdHR6Tmc9PQ==', 'siswa12', '9', 'A', 'Nonaktif', '', NULL, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `skor_game`
--

CREATE TABLE `skor_game` (
  `id` int(11) NOT NULL,
  `id_siswa` int(11) DEFAULT NULL,
  `nama_game` varchar(50) DEFAULT NULL,
  `skor` int(11) DEFAULT 0,
  `waktu` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skor_game`
--

INSERT INTO `skor_game` (`id`, `id_siswa`, `nama_game`, `skor`, `waktu`) VALUES
(13, 1, 'math_puzzle', 280, '2026-01-02 16:42:02'),
(14, 1, 'scramble', 70, '2026-01-02 16:43:09');

-- --------------------------------------------------------

--
-- Table structure for table `soal`
--

CREATE TABLE `soal` (
  `id_soal` int(11) NOT NULL,
  `kode_soal` varchar(200) NOT NULL,
  `nama_soal` varchar(255) NOT NULL,
  `mapel` varchar(100) NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `waktu_ujian` int(11) DEFAULT 60,
  `tanggal` date DEFAULT curdate(),
  `status` text NOT NULL DEFAULT 'Nonaktif',
  `tampilan_soal` varchar(10) NOT NULL,
  `kunci` text NOT NULL,
  `token` varchar(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `soal`
--

INSERT INTO `soal` (`id_soal`, `kode_soal`, `nama_soal`, `mapel`, `kelas`, `waktu_ujian`, `tanggal`, `status`, `tampilan_soal`, `kunci`, `token`) VALUES
(1, 'MTK01', 'Bangun Datar dan Bangun Ruang', 'Matematika', '9', 30, '2025-12-22', 'Aktif', 'Urut', '[1:pilihan_3],[2:pilihan_1],[3:pilihan_2],[4:pilihan_3],[5:pilihan_3]', 'KNCHFW');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `butir_soal`
--
ALTER TABLE `butir_soal`
  ADD PRIMARY KEY (`id_soal`);

--
-- Indexes for table `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  ADD PRIMARY KEY (`id_jawaban`),
  ADD UNIQUE KEY `id_jawaban` (`id_jawaban`),
  ADD UNIQUE KEY `unik_jawaban` (`id_siswa`,`kode_soal`),
  ADD KEY `kode_soal` (`kode_soal`);

--
-- Indexes for table `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`id_nilai`),
  ADD UNIQUE KEY `unique_siswa_soal` (`id_siswa`,`kode_soal`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profil`
--
ALTER TABLE `profil`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `skor_game`
--
ALTER TABLE `skor_game`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_siswa` (`id_siswa`);

--
-- Indexes for table `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`id_soal`),
  ADD UNIQUE KEY `kode_soal` (`kode_soal`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `butir_soal`
--
ALTER TABLE `butir_soal`
  MODIFY `id_soal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `chat`
--
ALTER TABLE `chat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `jawaban_siswa`
--
ALTER TABLE `jawaban_siswa`
  MODIFY `id_jawaban` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `nilai`
--
ALTER TABLE `nilai`
  MODIFY `id_nilai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `skor_game`
--
ALTER TABLE `skor_game`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `soal`
--
ALTER TABLE `soal`
  MODIFY `id_soal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `skor_game`
--
ALTER TABLE `skor_game`
  ADD CONSTRAINT `skor_game_ibfk_1` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
