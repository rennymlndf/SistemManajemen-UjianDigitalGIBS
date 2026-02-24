<?php
session_start();
include '../koneksi/koneksi.php';
include '../inc/functions.php';

// Helper Function: Tanggal Indo
function tgl_indo($tanggal){
	$bulan = array (
		1 =>   'Januari',
		'Februari',
		'Maret',
		'April',
		'Mei',
		'Juni',
		'Juli',
		'Agustus',
		'September',
		'Oktober',
		'November',
		'Desember'
	);
	$pecahkan = explode('-', $tanggal);
	return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
}

// 1. Filter Data
$jenis_laporan = $_GET['jenis_laporan'] ?? 1;
$tgl_awal      = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir     = $_GET['tgl_akhir'] ?? date('Y-m-t');
$kelas_raw     = $_GET['kelas'] ?? '';
$kode_soal     = $_GET['kode_soal'] ?? '';

// Parse Kelas & Rombel
$kelas = ''; $rombel = '';
if(!empty($kelas_raw)){
    $parts = explode(' - ', $kelas_raw);
    $kelas = $parts[0] ?? '';
    $rombel = $parts[1] ?? '';
}

// Prepare Title Based on Type
$titles = [
    1 => 'Laporan Analisis Hasil Ujian',
    2 => 'Laporan Rekap Keikutsertaan Ujian',
    3 => 'Laporan Analisis Butir Soal',
    4 => 'Leger Nilai Kelas',
    5 => 'Berita Acara Pelaksanaan Ujian',
    6 => 'Statistik Sebaran Nilai'
];
$title = $titles[$jenis_laporan] ?? 'Laporan Ujian';

// Fetch Exam Info if Code Selected
$exam_info = [];
if(!empty($kode_soal)){
    $exam_q = mysqli_query($koneksi, "SELECT * FROM soal WHERE kode_soal='$kode_soal' LIMIT 1");
    $exam_info = mysqli_fetch_assoc($exam_q);
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px double #000; padding-bottom: 15px; }
        .header img { width: 80px; position: absolute; left: 30px; top: 20px; }
        .header h2, .header h3, .header p { margin: 0; }
        .header h2 { font-size: 16pt; font-weight: bold; }
        .header span { font-size: 10pt; }
        
        .meta-table { width: 100%; margin-bottom: 15px; font-size: 11pt; }
        .meta-table td { padding: 3px; vertical-align: top; }
        
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.data th, table.data td { border: 1px solid #000; padding: 5px 8px; font-size: 10pt; }
        table.data th { background-color: #f0f0f0; text-align: center; }
        
        .footer { margin-top: 40px; width: 100%; }
        .signature { text-align: center; width: 250px; float: right; margin-right: 20px; }
        .signature-left { text-align: center; width: 250px; float: left; margin-left: 20px; }
        
        .chart-bar { background: #4a90e2; height: 20px; display: inline-block; }
        .page-break { page-break-before: always; }
        
        @media print {
            @page { size: A4; margin: 1cm; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <!-- HEADER / KOP SURAT -->
    <div class="header">
        <img src="../assets/images/logo_GIBS.png" alt="Logo">
        <h3>YAYASAN HASNUR CENTRE</h3>
        <h2>SMA GIBS (GLOBAL ISLAMIC BOARDING SCHOOL)</h2>
        <p>Jl. Trans Kalimantan, Sungai Lumbah, Kec. Alalak, Kabupaten Barito Kuala, Kalimantan Selatan 70582</p>
        <span>Website: gibs.sch.id | Email: info@gibs.sch.id | Telp: (0511) 1234567</span>
    </div>

    <!-- REPORT CONTENT -->
    <h3 style="text-align: center; text-transform: uppercase; margin-bottom: 20px; text-decoration: underline;">
        <?= $title ?>
    </h3>

    <!-- Filter Meta Info -->
    <table class="meta-table">
        <tr>
            <td width="150"><strong>Mata Pelajaran</strong></td>
            <td width="10">:</td>
            <td><?= $exam_info['mapel'] ?? 'Semua Mata Pelajaran' ?></td>
            <td width="150"><strong>Kelas / Rombel</strong></td>
            <td width="10">:</td>
            <td><?= $kelas_raw ?: 'Semua Kelas' ?></td>
        </tr>
        <tr>
            <td><strong>Kode Ujian</strong></td>
            <td>:</td>
            <td><?= $kode_soal ?: '-' ?></td>
            <td><strong>Periode</strong></td>
            <td>:</td>
            <td><?= tgl_indo($tgl_awal) ?> s/d <?= tgl_indo($tgl_akhir) ?></td>
        </tr>
    </table>

    <hr style="margin-bottom: 20px;">

    <?php
    // --- QUERY FILTER HELPER ---
    $where_nilai = "WHERE n.tanggal_ujian BETWEEN '$tgl_awal 00:00:00' AND '$tgl_akhir 23:59:59'";
    if($kelas) $where_nilai .= " AND s.kelas = '$kelas' AND s.rombel = '$rombel'";
    if($kode_soal) $where_nilai .= " AND n.kode_soal = '$kode_soal'";

    switch($jenis_laporan) {
        
        // ============================================
        // 1. ANALISIS HASIL UJIAN
        // ============================================
        case 1:
            $query = "SELECT n.*, s.nama_siswa, s.kelas, s.rombel 
                      FROM nilai n 
                      JOIN siswa s ON n.id_siswa = s.id_siswa 
                      $where_nilai 
                      ORDER BY (n.nilai + n.nilai_uraian) DESC";
            $res = mysqli_query($koneksi, $query);
            
            // Statistics Vars
            $total_nilai = 0; $max = 0; $min = 100; $count = 0; $passed = 0; $kkm = 75; // Default KKM
            
            echo '<table class="data">
                    <thead>
                        <tr>
                            <th width="5%">Rank</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Benar</th>
                            <th>Salah</th>
                            <th>Nilai Akhir</th>
                            <th>Predikat</th>
                            <th>Ket.</th>
                        </tr>
                    </thead>
                    <tbody>';
            
            if(mysqli_num_rows($res) > 0) {
                while($row = mysqli_fetch_assoc($res)) {
                    $final_score = $row['nilai'] + $row['nilai_uraian'];
                    $total_nilai += $final_score;
                    if($final_score > $max) $max = $final_score;
                    if($final_score < $min) $min = $final_score;
                    $count++;
                    if($final_score >= $kkm) $passed++;
                    
                    $predikat = ($final_score >= 90) ? 'A' : (($final_score >= 80) ? 'B' : (($final_score >= 70) ? 'C' : 'D'));
                    $ket = ($final_score >= $kkm) ? 'Lulus' : 'Remedial';
                    $style = ($ket == 'Remedial') ? 'color: red;' : '';

                    echo "<tr>
                            <td align='center'>{$count}</td>
                            <td>{$row['nama_siswa']}</td>
                            <td align='center'>{$row['kelas']} - {$row['rombel']}</td>
                            <td align='center'>{$row['jawaban_benar']}</td>
                            <td align='center'>{$row['jawaban_salah']}</td>
                            <td align='center'><b>".number_format($final_score, 2)."</b></td>
                            <td align='center'>{$predikat}</td>
                            <td align='center' style='{$style}'>{$ket}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='8' align='center'>Data tidak ditemukan</td></tr>";
            }
            echo '</tbody></table>';

            // STATS SUMMARY
            $avg = ($count > 0) ? ($total_nilai / $count) : 0;
            $pass_percent = ($count > 0) ? ($passed / $count) * 100 : 0;
            
            echo "<div style='width: 50%; float: right; border: 1px solid #000; padding: 10px;'>
                    <strong>Statistik Ringkas:</strong><br>
                    <table>
                        <tr><td>Nilai Tertinggi</td><td>: ".number_format($max, 2)."</td></tr>
                        <tr><td>Nilai Terendah</td><td>: ".number_format($min, 2)."</td></tr>
                        <tr><td>Rata-rata</td><td>: ".number_format($avg, 2)."</td></tr>
                        <tr><td>Persentase Kelulusan</td><td>: ".number_format($pass_percent, 2)."%</td></tr>
                    </table>
                  </div>";
            break;

        // ============================================
        // 2. REKAP KEIKUTSERTAAN
        // ============================================
        case 2:
            if(empty($kelas_raw)) die("<h4 style='color:red;'>Mohon Filter Kelas untuk Laporan Keikutsertaan</h4>");

            // Get All Students in Class
            $q_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE kelas='$kelas' AND rombel='$rombel' ORDER BY nama_siswa");
            
            echo '<table class="data">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Siswa</th>
                            <th>Status Ujian</th>
                            <th>Waktu Pengerjaan</th>
                            <th>Durasi</th>
                            <th>Status Hadir</th>
                        </tr>
                    </thead>
                    <tbody>';
            
            $no = 1;
            while($s = mysqli_fetch_assoc($q_siswa)) {
                // Check Nilai for this student & code
                date_default_timezone_set('Asia/Makassar');
                $q_n = mysqli_query($koneksi, "SELECT * FROM nilai WHERE id_siswa='{$s['id_siswa']}' AND kode_soal='$kode_soal'");
                $n = mysqli_fetch_assoc($q_n);

                $status_ujian = $n ? '<span style="color:green">Selesai</span>' : '<span style="color:red">Belum Mengerjakan</span>';
                $hadir = $n ? 'Hadir' : 'Absen';
                $waktu = $n ? date('d-m-Y H:i', strtotime($n['tanggal_ujian'])) : '-';
                
                // Estimate Duration if available or default
                $durasi = '-';

                echo "<tr>
                        <td align='center'>{$no}</td>
                        <td>{$s['nama_siswa']}</td>
                        <td align='center'>{$status_ujian}</td>
                        <td align='center'>{$waktu}</td>
                        <td align='center'>{$durasi}</td>
                        <td align='center'>{$hadir}</td>
                      </tr>";
                $no++;
            }
            echo '</tbody></table>';
            break;

        // ============================================
        // 3. ANALISIS BUTIR SOAL
        // ============================================
        case 3:
            if(empty($kode_soal)) die("<h4 style='color:red;'>Mohon Pilih Kode Soal untuk Analisis Butir</h4>");
            
            // Helper function to convert pilihan_x to letter (A, B, C, D, E)
            function pilihanToLetter($pilihan) {
                $map = [
                    'pilihan_1' => 'A',
                    'pilihan_2' => 'B',
                    'pilihan_3' => 'C',
                    'pilihan_4' => 'D',
                    'pilihan_5' => 'E',
                    'A' => 'A', 'B' => 'B', 'C' => 'C', 'D' => 'D', 'E' => 'E' // Also support direct letter format
                ];
                return $map[$pilihan] ?? '-';
            }
            
            // 1. Get Questions
            $q_butir = mysqli_query($koneksi, "SELECT * FROM butir_soal WHERE kode_soal='$kode_soal' ORDER BY nomer_soal");
            
            // 2. Get All Answers
            $q_ans = mysqli_query($koneksi, "SELECT jawaban_siswa FROM nilai WHERE kode_soal='$kode_soal'");
            $all_answers = [];
            while($row = mysqli_fetch_assoc($q_ans)) {
                // Parse [1:pilihan_3][2:pilihan_1] format
                preg_match_all('/\[(\d+):([^\]]+)\]/', $row['jawaban_siswa'], $matches);
                foreach ($matches[1] as $key => $nomer) {
                    // Convert pilihan_x to letter format
                    $letter = pilihanToLetter($matches[2][$key]);
                    $all_answers[] = ['no' => $nomer, 'ans' => $letter];
                }
            }

            echo '<table class="data">
                    <thead>
                        <tr>
                            <th rowspan="2">No Soal</th>
                            <th rowspan="2">Kunci</th>
                            <th colspan="5">Distribusi Jawaban Siswa</th>
                            <th rowspan="2">Tingkat Kesukaran</th>
                        </tr>
                        <tr>
                            <th>A</th><th>B</th><th>C</th><th>D</th><th>E</th>
                        </tr>
                    </thead>
                    <tbody>';
            
            while($b = mysqli_fetch_assoc($q_butir)) {
                $no = $b['nomer_soal'];
                // Use jawaban_benar column and convert to letter
                $kunci_raw = $b['jawaban_benar'] ?? '-';
                $kunci = pilihanToLetter($kunci_raw);
                
                // Count Stats
                $counts = ['A'=>0, 'B'=>0, 'C'=>0, 'D'=>0, 'E'=>0];
                $correct = 0; $total_respondents = 0;
                
                foreach($all_answers as $ans) {
                    if($ans['no'] == $no) {
                        // Only count if the answer is a valid choice (A, B, C, D, E)
                        if(isset($counts[$ans['ans']])) {
                            $counts[$ans['ans']]++;
                        }
                        if($ans['ans'] == $kunci) $correct++;
                        $total_respondents++;
                    }
                }
                
                $difficulty = ($total_respondents > 0) ? ($correct / $total_respondents) : 0;
                $diff_text = ($difficulty > 0.7) ? 'Mudah' : (($difficulty > 0.3) ? 'Sedang' : 'Sukar');

                echo "<tr>
                        <td align='center'>{$no}</td>
                        <td align='center'><b>{$kunci}</b></td>
                        <td align='center'>{$counts['A']}</td>
                        <td align='center'>{$counts['B']}</td>
                        <td align='center'>{$counts['C']}</td>
                        <td align='center'>{$counts['D']}</td>
                        <td align='center'>{$counts['E']}</td>
                        <td align='center'>".number_format($difficulty, 2)." ({$diff_text})</td>
                      </tr>";
            }
            echo '</tbody></table>';
            break;

        // ============================================
        // 4. LEGER NILAI KELAS
        // ============================================
        case 4:
            // List all students
            $q_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE kelas='$kelas' AND rombel='$rombel' ORDER BY nama_siswa");
            
            echo '<table class="data">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Username</th>
                            <th>Nama Siswa</th>
                            <th>Nilai Ujian</th>
                            <th>Predikat</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>';
                    
            $no=1;
            while($s = mysqli_fetch_assoc($q_siswa)){
                 $q_n = mysqli_query($koneksi, "SELECT * FROM nilai WHERE id_siswa='{$s['id_siswa']}' AND kode_soal='$kode_soal'");
                 $n = mysqli_fetch_assoc($q_n);
                 
                 $val = $n ? ($n['nilai'] + $n['nilai_uraian']) : 0;
                 $predikat = ($val >= 90) ? 'A' : (($val >= 80) ? 'B' : (($val >= 70) ? 'C' : 'D'));
                 
                 echo "<tr>
                        <td align='center'>{$no}</td>
                        <td align='center'>{$s['username']}</td>
                        <td>{$s['nama_siswa']}</td>
                        <td align='center'>".($n ? number_format($val, 2) : '-')."</td>
                        <td align='center'>{$predikat}</td>
                        <td>".($n ? 'Tuntas' : 'Belum')."</td>
                      </tr>";
                 $no++;
            }
            echo '</tbody></table>';
            break;

        // ============================================
        // 5. BERITA ACARA
        // ============================================
        case 5:
             // Calc Stats
             $q_hadir = mysqli_query($koneksi, "SELECT count(*) as c FROM nilai n JOIN siswa s ON n.id_siswa = s.id_siswa $where_nilai");
             $hadir = mysqli_fetch_assoc($q_hadir)['c'];
             
             // Total Siswa
             $q_tot = mysqli_query($koneksi, "SELECT count(*) as c FROM siswa WHERE kelas='$kelas' AND rombel='$rombel'");
             $total = mysqli_fetch_assoc($q_tot)['c'];
             $absen = $total - $hadir;

             echo "<div style='text-align: justify; line-height: 1.6;'>
                    <p>Pada hari ini <b>" . tgl_indo(date('Y-m-d')) . "</b>, telah dilaksanakan ujian sekolah berbasis komputer (CBT) dengan rincian sebagai berikut:</p>
                    <table style='width:100%; margin: 20px 0;'>
                        <tr><td width='200'>Mata Pelajaran</td><td>: {$exam_info['mapel']}</td></tr>
                        <tr><td>Kode Ujian</td><td>: {$kode_soal}</td></tr>
                        <tr><td>Kelas / Rombel</td><td>: {$kelas} - {$rombel}</td></tr>
                        <tr><td>Jumlah Peserta Terdaftar</td><td>: {$total} Siswa</td></tr>
                        <tr><td>Jumlah Peserta Hadir</td><td>: {$hadir} Siswa</td></tr>
                        <tr><td>Jumlah Peserta Tidak Hadir</td><td>: {$absen} Siswa</td></tr>
                    </table>
                    <p>Demikian berita acara ini dibuat sesungguhnya untuk dapat dipergunakan sebagaimana mestinya.</p>
                   </div>
                   
                   <br><br>
                   <table style='width:100%'>
                        <tr>
                            <td align='center'>
                                Pengawas Ujian 1<br><br><br><br>
                                (....................................)
                            </td>
                            <td align='center'>
                                Pengawas Ujian 2<br><br><br><br>
                                (....................................)
                            </td>
                        </tr>
                   </table>";
            break;

        // ============================================
        // 6. STATISTIK SEBARAN
        // ============================================
        case 6:
            // Get all scores
            $q_score = mysqli_query($koneksi, "SELECT (n.nilai + n.nilai_uraian) as final FROM nilai n JOIN siswa s ON n.id_siswa = s.id_siswa $where_nilai");
            $ranges = ['0-50'=>0, '51-70'=>0, '71-85'=>0, '86-100'=>0];
            $total_data = 0;
            
            while($r = mysqli_fetch_assoc($q_score)){
                $v = $r['final'];
                if($v <= 50) $ranges['0-50']++;
                elseif($v <= 70) $ranges['51-70']++;
                elseif($v <= 85) $ranges['71-85']++;
                else $ranges['86-100']++;
                $total_data++;
            }
            
            echo "<h4>Distribusi Nilai Siswa</h4>";
            echo "<table class='data'>";
            echo "<tr><th>Rentang Nilai</th><th>Jumlah Siswa</th><th>Grafik</th></tr>";
            
            foreach($ranges as $range => $count){
                $pct = ($total_data > 0) ? ($count/$total_data)*100 : 0;
                echo "<tr>
                        <td align='center'>{$range}</td>
                        <td align='center'>{$count}</td>
                        <td width='50%'><div class='chart-bar' style='width: {$pct}%'>&nbsp;</div> {$pct}%</td>
                      </tr>";
            }
            echo "</table>";
            break;
    }
    ?>

    <!-- FOOTER SIGNATURE -->
    <div class="footer no-print" style="margin-top: 50px;">
        <table style="width:100%">
            <tr>
                <td align="center" width="30%">
                    Mengetahui,<br>Kepala Sekolah<br><br><br><br>
                    <u>Dr. H. Zulfikar Alimuddin, B.Eng., M.M.</u><br>
                    NIP. 19750101 200001 1 001
                </td>
                <td align="center" width="40%"></td>
                <td align="center" width="30%">
                    Banjarmasin, <?= tgl_indo(date('Y-m-d')) ?><br>
                    Proktor/Operator<br><br><br><br>
                    <u><?= $_SESSION['nama_admin'] ?? 'Administrator' ?></u>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
