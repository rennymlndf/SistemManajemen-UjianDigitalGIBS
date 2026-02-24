<?php
include 'koneksi/koneksi.php';

echo "--- Timezone Verification ---\n";
echo "PHP Timezone: " . date_default_timezone_get() . "\n";
echo "PHP Current Time: " . date('Y-m-d H:i:s') . "\n";

mysqli_query($koneksi, "SET time_zone = '+08:00'");
$r = mysqli_query($koneksi, "SELECT NOW() as db_time, @@global.time_zone as global_tz, @@session.time_zone as session_tz");
$row = mysqli_fetch_assoc($r);

echo "MySQL Session Timezone: " . $row['session_tz'] . "\n";
echo "MySQL Current Time: " . $row['db_time'] . "\n";

$diff = strtotime($row['db_time']) - time();
echo "Time Difference (MySQL - PHP): " . $diff . " seconds\n";
?>
