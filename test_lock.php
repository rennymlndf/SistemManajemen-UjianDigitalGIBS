<?php
date_default_timezone_set('Asia/Jakarta');

// Mock data
$finish_time_str = date('Y-m-d H:i:s', strtotime('-10 minutes')); // Finished 10 minutes ago
$finish_ts = strtotime($finish_time_str);
$remaining_minutes = 20; // 20 minutes left on timer
$global_end_str = ''; // No global end time (Flexible)

echo "--- Simulasi Lock Logic ---\n";
echo "Waktu Selesai Siswa: $finish_time_str\n";
echo "Sisa Waktu Timer: $remaining_minutes menit\n";
echo "Global End Time: " . ($global_end_str ?: 'Tidak ada (Flexible)') . "\n";

$now = time();
echo "Waktu Sekarang: " . date('Y-m-d H:i:s', $now) . "\n";

// 1. Cek Waktu Selesai Global
$global_end_ts = !empty($global_end_str) ? strtotime($global_end_str) : 0;

// 2. Cek Waktu Selesai Relatif
$relative_end_ts = $finish_ts + ($remaining_minutes * 60);

// Tentukan lock
if ($global_end_ts > 0) {
    $lock_until = $global_end_ts;
    $tipe = "Global";
} else {
    $lock_until = $relative_end_ts;
    $tipe = "Relative";
}

echo "Lock Sampai: " . date('Y-m-d H:i:s', $lock_until) . " ($tipe)\n";

if ($now < $lock_until) {
    $wait = ceil(($lock_until - $now) / 60);
    echo "STATUS: TERKUNCI. Tunggu $wait menit lagi.\n";
} else {
    echo "STATUS: TERBUKA. Silakan preview.\n";
}
?>
