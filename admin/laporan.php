<?php
session_start();
include '../koneksi/koneksi.php';
include '../inc/functions.php';
check_login('admin');
include '../inc/dataadmin.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan & Hasil Ujian</title>
    <?php include '../inc/css.php'; ?>
    <style>
        .report-card {
            transition: all 0.3s;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .report-card:hover {
            transform: translateY(-5px);
            border-color: var(--gibs-orange);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }

        .report-card.selected {
            border-color: var(--gibs-orange);
            background-color: #fff3e0;
        }

        .report-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-bottom: 15px;
            font-size: 24px;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main">
            <?php include 'navbar.php'; ?>
            <main class="content">
                <div class="container-fluid p-0">
                    <div class="mb-3">
                        <h1 class="h3 d-inline align-middle">Pusat Laporan & Evaluasi</h1>
                        <p class="text-muted">Generate laporan resmi standar SMP-SMA GIBS</p>
                    </div>

                    <form action="cetak_laporan.php" method="GET" target="_blank" id="reportForm">
                        <div class="row">
                            <!-- Filter Section -->
                            <div class="col-12 col-lg-4">
                                <div class="card shadow-sm mb-4">
                                    <div class="card-header bg-white">
                                        <h5 class="card-title mb-0"><i class="fas fa-filter me-2"></i>Filter Data</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Periode Ujian</label>
                                            <div class="input-group">
                                                <input type="date" class="form-control" name="tgl_awal" required value="<?= date('Y-m-01') ?>">
                                                <span class="input-group-text">s/d</span>
                                                <input type="date" class="form-control" name="tgl_akhir" required value="<?= date('Y-m-t') ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Kelas & Rombel</label>
                                            <select class="form-select" name="kelas" required>
                                                <option value="">-- Pilih Kelas --</option>
                                                <?php
                                                $qK = mysqli_query($koneksi, "SELECT DISTINCT CONCAT(kelas, ' - ', rombel) AS val FROM siswa ORDER BY kelas, rombel");
                                                while($k = mysqli_fetch_assoc($qK)){
                                                    echo "<option value='{$k['val']}'>{$k['val']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Mata Pelajaran (Kode Ujian)</label>
                                            <select class="form-select" name="kode_soal">
                                                <option value="">-- Semua Mapel --</option>
                                                <?php
                                                $qS = mysqli_query($koneksi, "SELECT DISTINCT kode_soal, mapel FROM soal ORDER BY mapel");
                                                while($s = mysqli_fetch_assoc($qS)){
                                                    echo "<option value='{$s['kode_soal']}'>{$s['mapel']} ({$s['kode_soal']})</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-lg btn-primary">
                                                <i class="fas fa-print me-2"></i> Cetak Laporan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Report Type Selection -->
                            <div class="col-12 col-lg-8">
                                <div class="row g-3">
                                    <input type="hidden" name="jenis_laporan" id="jenis_laporan" value="1" required>

                                    <!-- Report 1 -->
                                    <div class="col-md-6">
                                        <div class="card shadow-sm h-100 report-card selected" onclick="selectReport(1, this)">
                                            <div class="card-body text-center">
                                                <div class="report-icon bg-primary text-white mx-auto">
                                                    <i class="fas fa-chart-bar"></i>
                                                </div>
                                                <h5 class="fw-bold">Analisis Hasil Ujian</h5>
                                                <p class="small text-muted mb-0">Statistik nilai tertinggi/terendah, rata-rata, standar deviasi, dan ranking siswa.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Report 2 -->
                                    <div class="col-md-6">
                                        <div class="card shadow-sm h-100 report-card" onclick="selectReport(2, this)">
                                            <div class="card-body text-center">
                                                <div class="report-icon bg-success text-white mx-auto">
                                                    <i class="fas fa-users-cog"></i>
                                                </div>
                                                <h5 class="fw-bold">Rekap Keikutsertaan</h5>
                                                <p class="small text-muted mb-0">Tracking kehadiran, status pengerjaan (Selesai/Tidak), dan durasi login.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Report 3 -->
                                    <div class="col-md-6">
                                        <div class="card shadow-sm h-100 report-card" onclick="selectReport(3, this)">
                                            <div class="card-body text-center">
                                                <div class="report-icon bg-warning text-white mx-auto">
                                                    <i class="fas fa-list-ol"></i>
                                                </div>
                                                <h5 class="fw-bold">Analisis Butir Soal</h5>
                                                <p class="small text-muted mb-0">Analisis tingkat kesukaran soal dan distribusi jawaban benar/salah.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Report 4 -->
                                    <div class="col-md-6">
                                        <div class="card shadow-sm h-100 report-card" onclick="selectReport(4, this)">
                                            <div class="card-body text-center">
                                                <div class="report-icon bg-info text-white mx-auto">
                                                    <i class="fas fa-table"></i>
                                                </div>
                                                <h5 class="fw-bold">Leger Nilai Kelas</h5>
                                                <p class="small text-muted mb-0">Rekapitulasi lengkap nilai seluruh siswa dalam satu periode/kelas.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Report 5 -->
                                    <div class="col-md-6">
                                        <div class="card shadow-sm h-100 report-card" onclick="selectReport(5, this)">
                                            <div class="card-body text-center">
                                                <div class="report-icon bg-secondary text-white mx-auto">
                                                    <i class="fas fa-file-signature"></i>
                                                </div>
                                                <h5 class="fw-bold">Berita Acara</h5>
                                                <p class="small text-muted mb-0">Dokumen formal bukti pelaksanaan ujian dengan kolom tanda tangan.</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Report 6 -->
                                    <div class="col-md-6">
                                        <div class="card shadow-sm h-100 report-card" onclick="selectReport(6, this)">
                                            <div class="card-body text-center">
                                                <div class="report-icon bg-danger text-white mx-auto">
                                                    <i class="fas fa-chart-pie"></i>
                                                </div>
                                                <h5 class="fw-bold">Statistik Sebaran</h5>
                                                <p class="small text-muted mb-0">Grafik histogram distribusi nilai dan persentase kelulusan.</p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </main>
        </div>
    </div>

    <?php include '../inc/js.php'; ?>
    <script>
        function selectReport(id, el) {
            // Set Hidden Input
            document.getElementById('jenis_laporan').value = id;
            
            // Visual Update
            document.querySelectorAll('.report-card').forEach(c => c.classList.remove('selected'));
            el.classList.add('selected');
        }
    </script>
</body>
</html>
