<?php
include '../koneksi/koneksi.php';

// Menghapus data sampah (orphaned data) sebelum menambah constraint agar tidak error
echo "<h3>Cleaning up orphaned data...</h3>";

$cleanups = [
    // Hapus butir_soal yang kode_soal nya tidak ada di tabel soal
    "DELETE FROM butir_soal WHERE kode_soal NOT IN (SELECT kode_soal FROM soal)",
    // Hapus jawaban_siswa yang id_siswa atau kode_soal nya tidak valid
    "DELETE FROM jawaban_siswa WHERE id_siswa NOT IN (SELECT id_siswa FROM siswa)",
    "DELETE FROM jawaban_siswa WHERE kode_soal NOT IN (SELECT kode_soal FROM soal)",
    // Hapus nilai yang id_siswa atau kode_soal nya tidak valid
    "DELETE FROM nilai WHERE id_siswa NOT IN (SELECT id_siswa FROM siswa)",
    "DELETE FROM nilai WHERE kode_soal NOT IN (SELECT kode_soal FROM soal)"
];

foreach ($cleanups as $sql) {
    if (mysqli_query($koneksi, $sql)) {
        echo "Cleanup Success: $sql (" . mysqli_affected_rows($koneksi) . " rows affected)<br>";
    } else {
        echo "Cleanup Error: " . mysqli_error($koneksi) . "<br>";
    }
}

echo "<h3>Adding Foreign Key Constraints...</h3>";

$queries = [
    // 1. Linking butir_soal to soal (ON DELETE CASCADE)
    "ALTER TABLE butir_soal ADD CONSTRAINT fk_butir_soal_kode FOREIGN KEY (kode_soal) REFERENCES soal(kode_soal) ON DELETE CASCADE ON UPDATE CASCADE",
    
    // 2. Linking jawaban_siswa
    "ALTER TABLE jawaban_siswa ADD CONSTRAINT fk_jawaban_siswa_id FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE",
    "ALTER TABLE jawaban_siswa ADD CONSTRAINT fk_jawaban_siswa_kode FOREIGN KEY (kode_soal) REFERENCES soal(kode_soal) ON DELETE CASCADE ON UPDATE CASCADE",
    
    // 3. Linking nilai
    "ALTER TABLE nilai ADD CONSTRAINT fk_nilai_id FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE",
    "ALTER TABLE nilai ADD CONSTRAINT fk_nilai_kode FOREIGN KEY (kode_soal) REFERENCES soal(kode_soal) ON DELETE CASCADE ON UPDATE CASCADE"
];

foreach ($queries as $sql) {
    try {
        if (mysqli_query($koneksi, $sql)) {
            echo "Success: $sql<br>";
        } else {
            echo "Error: " . mysqli_error($koneksi) . "<br>";
        }
    } catch (Exception $e) {
        echo "Exception: " . $e->getMessage() . "<br>";
    }
}

echo "<br><a href='../admin/dashboard.php'>Kembali ke Dashboard</a>";
?>
