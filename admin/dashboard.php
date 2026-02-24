<?php
session_start();
include '../koneksi/koneksi.php';
include '../inc/functions.php';
// Cek jika sudah login
check_login('admin');
include '../inc/dataadmin.php';

// Ambil data statistik dari database
$total_siswa = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM siswa"))['total'];
$total_soal = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM soal"))['total'];
$total_ujian = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM nilai"))['total'];

// Ambil data jumlah siswa ikut ujian per bulan
$rekap_query = mysqli_query($koneksi, "
    SELECT DATE_FORMAT(tanggal_ujian, '%Y-%m') AS bulan, COUNT(*) AS jumlah 
    FROM nilai 
    GROUP BY bulan 
    ORDER BY bulan ASC
");

$rekap_data = [];
while ($row = mysqli_fetch_assoc($rekap_query)) {
    $rekap_data['labels'][] = date('M Y', strtotime($row['bulan'] . '-01'));
    $rekap_data['jumlah'][] = $row['jumlah'];
}
// Ambil 10 kode soal dengan rata-rata tertinggi
$kode_soal_query = mysqli_query($koneksi, "
    SELECT kode_soal, ROUND(AVG(nilai + IFNULL(nilai_uraian, 0)), 2) AS rata_rata 
    FROM nilai 
    GROUP BY kode_soal 
    ORDER BY rata_rata DESC 
    LIMIT 10
");

$kode_soal_data = ['labels' => [], 'rata' => []];
while ($row = mysqli_fetch_assoc($kode_soal_query)) {
    $kode_soal_data['labels'][] = $row['kode_soal'];
    $kode_soal_data['rata'][] = $row['rata_rata'];
}

// Ambil 10 siswa dengan rata-rata nilai akhir tertinggi
$top_siswa_query = mysqli_query($koneksi, "
    SELECT siswa.nama_siswa AS nama, 
           COUNT(*) AS jumlah_ujian,
           ROUND(AVG(nilai + IFNULL(nilai_uraian, 0)), 2) AS rata 
    FROM nilai 
    JOIN siswa ON nilai.id_siswa = siswa.id_siswa 
    GROUP BY nilai.id_siswa 
    ORDER BY rata DESC 
    LIMIT 10
") or die("Query error: " . mysqli_error($koneksi));

$top_siswa_data = ['labels' => [], 'rata' => [], 'ujian' => []];
while ($row = mysqli_fetch_assoc($top_siswa_query)) {
    $top_siswa_data['labels'][] = $row['nama'];
    $top_siswa_data['rata'][] = $row['rata'];
    $top_siswa_data['ujian'][] = $row['jumlah_ujian'];
}

// Data Sebaran Predikat (A, B, C, D)
$grade_query = mysqli_query($koneksi, "
    SELECT 
    SUM(CASE WHEN (nilai + IFNULL(nilai_uraian,0)) >= 90 THEN 1 ELSE 0 END) as GradeA,
    SUM(CASE WHEN (nilai + IFNULL(nilai_uraian,0)) BETWEEN 80 AND 89 THEN 1 ELSE 0 END) as GradeB,
    SUM(CASE WHEN (nilai + IFNULL(nilai_uraian,0)) BETWEEN 70 AND 79 THEN 1 ELSE 0 END) as GradeC,
    SUM(CASE WHEN (nilai + IFNULL(nilai_uraian,0)) < 70 THEN 1 ELSE 0 END) as GradeD
    FROM nilai
");
$grade_data = mysqli_fetch_assoc($grade_query);

// Data Rata-rata Per Kelas
$kelas_query = mysqli_query($koneksi, "
    SELECT CONCAT(s.kelas, ' ', s.rombel) as nama_kelas, 
    ROUND(AVG(n.nilai + IFNULL(n.nilai_uraian,0)), 2) as rata
    FROM nilai n
    JOIN siswa s ON n.id_siswa = s.id_siswa
    GROUP BY nama_kelas
    ORDER BY rata DESC
    LIMIT 10
");
$kelas_data = ['labels' => [], 'rata' => []];
while($row = mysqli_fetch_assoc($kelas_query)){
    $kelas_data['labels'][] = $row['nama_kelas'];
    $kelas_data['rata'][] = $row['rata'];
}

$game = $_GET['game'] ?? 'math_puzzle';
$game2 = $_GET['game'] ?? 'scramble';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= ucfirst($admin_role) ?> Dashboard</title>
    <?php include '../inc/css.php'; ?>
</head>

<body>
    <div class="wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main">
            <?php include 'navbar.php'; ?>
            <!-- Content -->
            <main class="content">
                <div class="container-fluid p-0">
                    <div class="row">
                        <div class="col-12 mb-4">
                            <div class="card border-0 shadow-sm overflow-hidden" 
                                style="background: linear-gradient(135deg, #0d6efd 0%, #004e92 100%); border-radius: 15px;">
                                <div class="card-body p-4 position-relative text-white">
                                    <div class="row align-items-center">
                                        <div class="col-md-8 position-relative z-1">
                                            <h2 class="fw-bold mb-1 text-white">Selamat Datang, <?= $admin['nama_admin'] ?? 'User'; ?>! 👋</h2>
                                            <p class="mb-0 opacity-75">Di Dashboard <?= ucfirst($admin_role) ?> <strong>GIBS EDUEXAM</strong>. Kelola ujian dan pantau perkembangan siswa di sini.</p>
                                        </div>
                                        <div class="col-md-4 text-end d-none d-md-block position-relative z-1">
                                            <span class="badge bg-white text-primary px-3 py-2 rounded-pill shadow-sm">
                                                <i class="fas fa-calendar-alt me-1"></i> Today: <?= date('d M Y') ?>
                                            </span>
                                        </div>
                                    </div>
                                    <!-- Decoration Circle -->
                                    <div style="position: absolute; right: -20px; top: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="row">

                                        <!-- Statistik Siswa -->
                                         <div class="col-md-4">
                                            <div class="card border-0 shadow mb-3 position-relative overflow-hidden" 
                                                style="height: 140px; border-radius: 15px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                                                <div class="card-body p-4 position-relative z-1 text-white">
                                                    <h5 class="card-title fw-bold mb-2 text-white">Jumlah Siswa</h5>
                                                    <h2 class="fw-bold mb-0 text-white" style="text-shadow: 0 2px 4px rgba(0,0,0,0.1);"><?php echo $total_siswa; ?></h2>
                                                    <small class="opacity-75">Siswa Terdaftar</small>
                                                    <a href="siswa.php" class="btn btn-sm btn-light text-success fw-bold rounded-pill position-absolute bottom-0 mb-3" style="width: fit-content;">Lihat Data</a>
                                                </div>
                                                <i class="fa fa-users position-absolute" 
                                                style="font-size: 100px; bottom: -20px; right: -20px; opacity: 0.15; color: #fff;"></i>
                                            </div>
                                        </div>


                                        <!-- Statistik Soal -->
                                         <div class="col-md-4">
                                            <div class="card border-0 shadow mb-3 position-relative overflow-hidden" 
                                                style="height: 140px; border-radius: 15px; background: linear-gradient(135deg, #FF6000 0%, #FF8000 100%);">
                                                <div class="card-body p-4 position-relative z-1 text-white">
                                                    <h5 class="card-title fw-bold mb-2 text-white">Bank Soal</h5>
                                                    <h2 class="fw-bold mb-0 text-white" style="text-shadow: 0 2px 4px rgba(0,0,0,0.1);"><?php echo $total_soal; ?></h2>
                                                    <small class="opacity-75">Paket Soal</small>
                                                    <a href="soal.php" class="btn btn-sm btn-light text-warning fw-bold rounded-pill position-absolute bottom-0 mb-3" style="width: fit-content;">Kelola Soal</a>
                                                </div>
                                                <i class="fa fa-book-open position-absolute" 
                                                style="font-size: 100px; bottom: -20px; right: -20px; opacity: 0.15; color: #fff;"></i>
                                            </div>
                                        </div>

                                        <!-- Statistik Ujian -->
                                         <div class="col-md-4">
                                            <div class="card border-0 shadow mb-3 position-relative overflow-hidden" 
                                                style="height: 140px; border-radius: 15px; background: linear-gradient(135deg, #1A4D80 0%, #0D6EFD 100%);">
                                                <div class="card-body p-4 position-relative z-1 text-white">
                                                    <h5 class="card-title fw-bold mb-2 text-white">Aktivitas Ujian</h5>
                                                    <h2 class="fw-bold mb-0 text-white" style="text-shadow: 0 2px 4px rgba(0,0,0,0.1);"><?php echo $total_ujian; ?></h2>
                                                    <small class="opacity-75">Siswa Selesai</small>
                                                    <a href="hasil.php" class="btn btn-sm btn-light text-primary fw-bold rounded-pill position-absolute bottom-0 mb-3" style="width: fit-content;">Lihat Hasil</a>
                                                </div>
                                                <i class="fa fa-clipboard-check position-absolute" 
                                                style="font-size: 100px; bottom: -20px; right: -20px; opacity: 0.15; color: #fff;"></i>
                                            </div>
                                        </div>
                                        
                                        <!-- Chart Statistik -->
                                        <div class="col-lg-4 md-4">
                                            <div class="card mb-3 border-0 shadow-sm border-start border-4 border-warning">
                                                <div class="card-header bg-white">
                                                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="fas fa-trophy text-warning me-2"></i> Top 10 Siswa</h5>
                                                </div>
                                                <div class="card-body">
                                                    <canvas id="chartTopSiswa"
                                                        style="height: 400px; width: 100%;"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 md-4">
                                            <div class="card mb-3 border-0 shadow-sm border-start border-4 border-info">
                                                <div class="card-header bg-white">
                                                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="fas fa-users text-info me-2"></i> Rekap Peserta</h5>
                                                </div>
                                                <div class="card-body">
                                                    <canvas id="chartRekapUjian"
                                                        style="height: 400px; width: 100%;"></canvas>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-4 md-4">
                                            <div class="card mb-3 border-0 shadow-sm border-start border-4 border-primary">
                                                <div class="card-header bg-white">
                                                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="fas fa-chart-bar text-primary me-2"></i> Statistik Nilai</h5>
                                                </div>
                                                <div class="card-body">
                                                    <canvas id="chartKodeSoal"
                                                        style="height: 400px; width: 100%;"></canvas>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                    
                                     <!-- Additional Charts Row -->
                                     <div class="row">
                                        <!-- Chart Sebaran Predikat -->
                                        <div class="col-md-5">
                                            <div class="card mb-3 border-0 shadow-sm border-start border-4 border-success">
                                                <div class="card-header bg-white">
                                                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="fas fa-chart-pie text-success me-2"></i> Sebaran Predikat</h5>
                                                </div>
                                                <div class="card-body">
                                                    <canvas id="chartGrade" style="height: 300px; width: 100%;"></canvas>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Chart Performa Kelas -->
                                        <div class="col-md-7">
                                            <div class="card mb-3 border-0 shadow-sm border-start border-4 border-primary">
                                                <div class="card-header bg-white">
                                                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="fas fa-chart-line text-primary me-2"></i> Performa Rata-rata Kelas</h5>
                                                </div>
                                                <div class="card-body">
                                                    <canvas id="chartKelas" style="height: 300px; width: 100%;"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                     </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </main>
        </div>
    </div>
    <?php include '../inc/js.php'; ?>
    <script src="../assets/js/chart.js"></script>
    <script>
    const ctx = document.getElementById('chartRekapUjian').getContext('2d');
    const chartRekapUjian = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($rekap_data['labels']); ?>,
            datasets: [{
                label: 'Jumlah Siswa',
                data: <?php echo json_encode($rekap_data['jumlah']); ?>,
                fill: false,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.4, // Semakin tinggi nilainya (0–1), semakin bergelombang
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            animation: {
                duration: 2000,
                easing: 'easeInOutQuart' // efek animasi gelombang halus
            },
            scales: {
                y: {
                    beginAtZero: true,
                    precision: 0
                }
            }
        }
    });
    // Grafik Statistik Nilai per Kode Soal
    const ctxKode = document.getElementById('chartKodeSoal').getContext('2d');

    // Buat gradient linear (dari kiri ke kanan)
    const gradientBlue = ctxKode.createLinearGradient(0, 0, 400, 0);
    gradientBlue.addColorStop(0, 'rgba(255, 0, 200, 0.6)');
    gradientBlue.addColorStop(1, 'rgba(0, 200, 255, 0.9)');
    const chartKodeSoal = new Chart(ctxKode, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($kode_soal_data['labels']); ?>,
            datasets: [{
                label: 'Rata-rata Nilai',
                data: <?php echo json_encode($kode_soal_data['rata']); ?>,
                backgroundColor: gradientBlue,
                borderWidth: 0,
                borderRadius: 0, // lebih bulat ujung bar
                barThickness: 5 // bar tipis
            }]
        },
        options: {
            indexAxis: 'y', // horizontal
            responsive: true,
            animation: {
                duration: 1200,
                easing: 'easeOutCubic' // animasi smooth modern
            },
            scales: {
                x: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        stepSize: 10
                    },
                    grid: {
                        drawBorder: false,
                        color: 'rgba(0,0,0,0.05)' // grid halus
                    }
                },
                y: {
                    ticks: {
                        autoSkip: false
                    },
                    grid: {
                        display: false // hilangkan garis grid Y
                    }
                }
            },
            plugins: {
                legend: {
                    display: false // buang legend supaya clean
                }
            }
        }
    });

    // Grafik 10 Siswa dengan Rata-rata Nilai Tertinggi
    // Grafik 10 Siswa dengan Rata-rata Nilai Tertinggi (Doughnut Chart)
    const ctxTop = document.getElementById('chartTopSiswa').getContext('2d');
    const chartTopSiswa = new Chart(ctxTop, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($top_siswa_data['labels']); ?>,
            datasets: [{
                label: 'Rata-rata Nilai',
                data: <?php echo json_encode($top_siswa_data['rata']); ?>,
                backgroundColor: [
                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0',
                    '#9966FF', '#FF9F40', '#00C49F', '#FF6666',
                    '#6699FF', '#FFCC99'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const index = context.dataIndex;
                            const nama = context.label;
                            const nilai = context.dataset.data[index];
                            const jumlahUjian = <?php echo json_encode($top_siswa_data['ujian']); ?>[index];
                            return `${nama}: ${nilai} (Ujian: ${jumlahUjian}x)`;
                        }
                    }
                },
                legend: {
                    position: 'bottom'
                },
                title: {
                    display: true,
                    text: 'Top 10 Siswa (Rata-rata Nilai)'
                }
            },
            animation: {
                animateRotate: true,
                duration: 1500
            }
        }
    });

    // Grafik Sebaran Predikat (Doughnut)
    const ctxGrade = document.getElementById('chartGrade').getContext('2d');
    new Chart(ctxGrade, {
        type: 'doughnut',
        data: {
            labels: ['Grade A (>=90)', 'Grade B (80-89)', 'Grade C (70-79)', 'Grade D (<70)'],
            datasets: [{
                data: [
                    <?php echo $grade_data['GradeA'] ?? 0; ?>,
                    <?php echo $grade_data['GradeB'] ?? 0; ?>,
                    <?php echo $grade_data['GradeC'] ?? 0; ?>,
                    <?php echo $grade_data['GradeD'] ?? 0; ?>
                ],
                backgroundColor: ['#28a745', '#17a2b8', '#ffc107', '#dc3545'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'right' },
                title: { display: false }
            },
            cutout: '60%'
        }
    });

    // Grafik Rata-rata Per Kelas (Bar)
    const ctxKelas = document.getElementById('chartKelas').getContext('2d');
    const gradientPurple = ctxKelas.createLinearGradient(0, 0, 0, 400);
    gradientPurple.addColorStop(0, '#667eea');
    gradientPurple.addColorStop(1, '#764ba2');
    
    new Chart(ctxKelas, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($kelas_data['labels']); ?>,
            datasets: [{
                label: 'Rata-rata Kelas',
                data: <?php echo json_encode($kelas_data['rata']); ?>,
                backgroundColor: gradientPurple,
                borderRadius: 5,
                barPercentage: 0.6
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    grid: { color: '#f3f3f3' }
                },
                x: {
                    grid: { display: false }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
    </script>
</body>

</html>