<?php
include 'koneksi/koneksi.php';

echo "--- Schema soal ---\n";
$res = mysqli_query($koneksi, "DESCRIBE soal");
if ($res) {
    while($row = mysqli_fetch_assoc($res)) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Error DESCRIBE soal: " . mysqli_error($koneksi) . "\n";
}

echo "\n--- Data soal ---\n";
$res = mysqli_query($koneksi, "SELECT id_soal, kode_soal, status, kelas, waktu_mulai, waktu_selesai FROM soal");
if ($res) {
    while($row = mysqli_fetch_assoc($res)) {
        echo "ID: {$row['id_soal']}, Kode: {$row['kode_soal']}, Status: {$row['status']}, Kelas: {$row['kelas']}, Mulai: {$row['waktu_mulai']}, Selesai: {$row['waktu_selesai']}\n";
    }
} else {
    echo "Error SELECT soal: " . mysqli_error($koneksi) . "\n";
}

echo "\n--- Current Server Time ---\n";
$res = mysqli_query($koneksi, "SELECT NOW() as sekarang");
$row = mysqli_fetch_assoc($res);
echo "MySQL NOW(): " . $row['sekarang'] . "\n";
echo "PHP date(): " . date('Y-m-d H:i:s') . "\n";
?>
