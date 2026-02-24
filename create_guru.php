<?php
include 'koneksi/koneksi.php';

$username = 'guru';
$password = password_hash('guru123', PASSWORD_DEFAULT);
$role = 'guru';
$nama = 'Guru Pengajar';

$stmt = $koneksi->prepare("INSERT INTO admins (username, password, role, nama_admin) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $username, $password, $role, $nama);

if ($stmt->execute()) {
    echo "User GURU berhasil dibuat!\n";
    echo "Username: guru\n";
    echo "Password: guru123\n";
} else {
    echo "Gagal membuat user: " . $koneksi->error . "\n";
}
?>
