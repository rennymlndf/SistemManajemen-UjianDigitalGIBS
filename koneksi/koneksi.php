<?php
date_default_timezone_set('Asia/Makassar');

$koneksi = mysqli_connect('localhost', 'root', '', 'cbt_eschool');
$key = 'cbteschool@#12345';

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
