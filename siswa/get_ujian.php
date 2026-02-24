<?php
session_start();
include '../koneksi/koneksi.php';
include '../inc/functions.php';
check_login('siswa');
include '../inc/datasiswa.php'; // diasumsikan variabel $id_siswa dan $kelas_siswa tersedia di sini

// Sinkronisasi timezone PHP ke MySQL
mysqli_query($koneksi, "SET time_zone = '+08:00'");

$query = mysqli_query($koneksi, "SELECT * FROM soal 
    WHERE status='Aktif' 
    AND kelas='$kelas_siswa' 
    AND (
        (waktu_mulai = '0000-00-00 00:00:00' OR waktu_mulai IS NULL OR waktu_mulai = '') OR 
        (waktu_selesai = '0000-00-00 00:00:00' OR waktu_selesai IS NULL OR waktu_selesai = '') OR 
        (NOW() BETWEEN waktu_mulai AND waktu_selesai)
    ) 
    ORDER BY tanggal DESC");

$data = [];
while ($row = mysqli_fetch_assoc($query)) {
    $kode_soal = $row['kode_soal'];

    // Cek apakah siswa sudah punya nilai untuk soal ini
    $cek_nilai = mysqli_query($koneksi, "SELECT 1 FROM nilai WHERE id_siswa='$id_siswa' AND kode_soal='$kode_soal' LIMIT 1");

    if (mysqli_num_rows($cek_nilai) == 0) {
        // Belum mengerjakan, tambahkan ke data
        $data[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($data);
?>