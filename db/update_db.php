<?php
include __DIR__ . '/../koneksi/koneksi.php';

$query = "CREATE TABLE IF NOT EXISTS `laporan_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_admin` int(11) NOT NULL,
  `jenis_laporan` varchar(50) NOT NULL,
  `filter_info` text NOT NULL,
  `tgl_cetak` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (mysqli_query($koneksi, $query)) {
    echo "Database updated successfully! Table 'laporan_logs' created.";
} else {
    echo "Error updating database: " . mysqli_error($koneksi);
}
?>
