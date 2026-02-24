<?php
include 'koneksi/koneksi.php';

// Mock student data (matching ID 1 which has kelas 9)
$id_siswa = 1;
$kelas_siswa = '9';

echo "--- Verifikasi Logic get_ujian.php ---\n";
mysqli_query($koneksi, "SET time_zone = '+07:00'");

$query = mysqli_query($koneksi, "SELECT id_soal, kode_soal, status, kelas, waktu_mulai, waktu_selesai FROM soal 
    WHERE status='Aktif' 
    AND kelas='$kelas_siswa' 
    AND (
        (waktu_mulai = '0000-00-00 00:00:00' OR waktu_mulai IS NULL OR waktu_mulai = '') OR 
        (waktu_selesai = '0000-00-00 00:00:00' OR waktu_selesai IS NULL OR waktu_selesai = '') OR 
        (NOW() BETWEEN waktu_mulai AND waktu_selesai)
    ) 
    ORDER BY tanggal DESC");

if ($query) {
    if (mysqli_num_rows($query) > 0) {
        echo "BERHASIL: " . mysqli_num_rows($query) . " ujian ditemukan untuk kelas $kelas_siswa.\n";
        while($row = mysqli_fetch_assoc($query)) {
            echo "- Kode: {$row['kode_soal']} (Status: {$row['status']}, Kls: {$row['kelas']})\n";
        }
    } else {
        echo "GAGAL: Tidak ada ujian ditemukan. Masalah mungkin belum teratasi.\n";
    }
} else {
    echo "ERROR Query: " . mysqli_error($koneksi) . "\n";
}

echo "\n--- Current Server Time (MySQL) ---\n";
$res = mysqli_query($koneksi, "SELECT NOW() as sekarang");
$row = mysqli_fetch_assoc($res);
echo "MySQL NOW(): " . $row['sekarang'] . "\n";
?>
