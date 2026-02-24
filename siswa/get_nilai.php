<?php
session_start();
include '../koneksi/koneksi.php';
include '../inc/functions.php';
check_login('siswa');
include '../inc/datasiswa.php'; // Mengandung $id_siswa

// Cek status sembunyikan_nilai dari tabel pengaturan
$cek = mysqli_query($koneksi, "SELECT sembunyikan_nilai FROM pengaturan LIMIT 1");
$row_cek = mysqli_fetch_assoc($cek);
$sembunyikan_nilai = (int) $row_cek['sembunyikan_nilai'];

// Ambil hasil ujian siswa
$query = mysqli_query($koneksi, "
    SELECT 
        n.kode_soal,
        s.mapel,
        s.waktu_selesai AS global_selesai,
        n.nilai, n.nilai_uraian,
        n.tanggal_ujian,
        m.nama_siswa,
        j.waktu_sisa
    FROM nilai n
    JOIN soal s ON n.kode_soal = s.kode_soal
    JOIN siswa m ON n.id_siswa = m.id_siswa
    LEFT JOIN jawaban_siswa j ON n.id_siswa = j.id_siswa AND n.kode_soal = j.kode_soal
    WHERE n.id_siswa = '$id_siswa'
    ORDER BY n.tanggal_ujian DESC
");

$data = [];
$now = time(); // Gunakan timestamp untuk perbandingan lebih mudah

while ($row = mysqli_fetch_assoc($query)) {
    $nilai_otomatis = $row['nilai'];
    $nilai_uraian = $row['nilai_uraian'];
    $nilai_akhir = $nilai_otomatis + $nilai_uraian;
    $nilai_display = $sembunyikan_nilai ? '-' : number_format($nilai_akhir, 2);
    
    // Logika Kunci Preview
    $is_locked = false;
    $lock_reason = '';

    // 1. Cek Waktu Selesai Global (Jika ada)
    $global_end_ts = !empty($row['global_selesai']) && $row['global_selesai'] !== '0000-00-00 00:00:00' 
                     ? strtotime($row['global_selesai']) : 0;
    
    // 2. Cek Waktu Selesai Relatif (Selesai + Sisa Waktu)
    $finish_ts = strtotime($row['tanggal_ujian']);
    $sisa_menit = (int)($row['waktu_sisa'] ?? 0);
    $relative_end_ts = $finish_ts + ($sisa_menit * 60);

    // Tentukan waktu kunci
    if ($global_end_ts > 0) {
        $lock_until = $global_end_ts;
        $tipe_lock = "Jadwal Ujian";
    } else {
        $lock_until = $relative_end_ts;
        $tipe_lock = "Durasi Ujian";
    }

    if ($now < $lock_until) {
        $is_locked = true;
        // Hitung sisa waktu lock untuk display (opsional)
        $wait_seconds = $lock_until - $now;
        $wait_min = ceil($wait_seconds / 60);
        $lock_reason = "$wait_min menit lagi";
    }

    if ($sembunyikan_nilai) {
        $aksi = '<button class="btn btn-outline-secondary" disabled><i class="fa fa-eye-slash"></i> Disembunyikan</button>';
    } elseif ($is_locked) {
        $aksi = '<button class="btn btn-outline-danger" disabled title="Menunggu ' . $tipe_lock . ' Berakhir">
                    <i class="fa fa-clock"></i> ' . $lock_reason . '
                 </button>';
    } else {
        $aksi = '<a class="btn btn-outline-primary" href="preview_hasil.php?id_siswa=' . $id_siswa . '&kode_soal=' . $row['kode_soal'] . '">
                    <i class="fa fa-eye"></i> Preview
                 </a>';
    }

    $data[] = [
        'nama_siswa' => $row['nama_siswa'],
        'kode_soal' => $row['kode_soal'],
        'mapel' => $row['mapel'],
        'nilai' => $nilai_display,
        'tanggal_ujian' => date('d M Y, H:i', strtotime($row['tanggal_ujian'])),
        'aksi' => $aksi
    ];
}

header('Content-Type: application/json');
echo json_encode([
    'data' => $data,
    'sembunyikan_nilai' => $sembunyikan_nilai
]);
