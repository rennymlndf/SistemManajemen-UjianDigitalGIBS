<?php
include 'koneksi/koneksi.php';
$query = mysqli_query($koneksi, "SELECT username, role FROM admins");
while($row = mysqli_fetch_assoc($query)) {
    echo "User: " . $row['username'] . " | Role: " . $row['role'] . "\n";
}
?>
