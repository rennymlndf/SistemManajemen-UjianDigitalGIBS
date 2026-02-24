<?php
session_start();
include '../koneksi/koneksi.php';
include '../inc/functions.php';
check_login('siswa');
include '../inc/datasiswa.php';

$query = "SELECT * FROM faq";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard Siswa</title>
    <?php include '../inc/css.php'; ?>

    <style>
    /* Tabel responsive sederhana */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    table {
        border-collapse: collapse;
        width: 100%;
        min-width: 320px;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 10px 12px;
        text-align: left;
        vertical-align: middle;
    }

    th {
        background-color: #f4f4f4;
    }

    /* Style status online/offline */
    .status-online {
        color: #28a745;
        padding: 3px 8px;
        border-radius: 4px;
        font-weight: bold;
    }

    .status-offline {
        color: #dc3545;
        padding: 3px 8px;
        border-radius: 4px;
        font-weight: bold;
    }

    .dashboard-header {
        padding: 30px 0;
        text-align: center;
    }

    .dashboard-header h4 {
        font-weight: 600;
    }

    .card-minimal {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        transition: all 0.2s ease-in-out;
        background: #ffffff;
    }

    .card-minimal:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
    }

    .card-minimal .card-body {
        text-align: center;
        padding: 30px 20px;
    }

    .dashboard-icon {
        font-size: 36px;
        color: rgba(3, 3, 3, 0.82);
        margin-bottom: 15px;
    }

    .card-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .kartu-ujian-box {
        text-align: left;
        background: #f1f5f9;
        border-radius: 10px;
        padding: 15px;
        font-size: 14px;
        margin-top: 15px;
        color: #444;
    }

    @media (max-width: 768px) {
        .dashboard-icon {
            font-size: 28px;
        }
    }

    .game-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 16px;
    }

    .game-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
        background: linear-gradient(to bottom right, #e9f5ff, #fdfdfd);
    }

    .icon-wrapper {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background-color: #e0f0ff;
        display: flex;
        justify-content: center;
        align-items: center;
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
                    <div class="row">
                        <div class="col-12 mb-4">
                            <!-- Welcome Banner (Exact Copy of Admin) -->
                            <div class="card border-0 shadow-sm overflow-hidden" 
                                style="background: linear-gradient(135deg, #0d6efd 0%, #004e92 100%); border-radius: 15px;">
                                <div class="card-body p-4 position-relative text-white">
                                    <div class="row align-items-center">
                                        <div class="col-md-8 position-relative z-1">
                                            <h2 class="fw-bold mb-1 text-white">Halo, <span id="namaSiswa"><?php echo htmlspecialchars($nama_siswa); ?>!</span> 👋</h2>
                                            <p class="mb-0 opacity-75">Di Dashboard Siswa <strong>GIBS EDUEXAM</strong>. Semangat belajar dan kerjakan ujian dengan jujur.</p>
                                        </div>
                                        <div class="col-md-4 text-end d-none d-md-block position-relative z-1">
                                             <i class="fas fa-user-graduate fa-4x opacity-25"></i>
                                        </div>
                                    </div>
                                    <!-- Decoration Circle -->
                                    <div style="position: absolute; right: -20px; top: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="row">

                                <!-- SCAN QR (Green - Matches 'Jumlah Siswa') -->
                                <div class="col-md-4">
                                    <div class="card border-0 shadow mb-3 position-relative overflow-hidden" 
                                        style="height: 140px; border-radius: 15px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                                        <div class="card-body p-4 position-relative z-1 text-white">
                                            <h5 class="card-title fw-bold mb-2 text-white">Scan QR Code</h5>
                                            <small class="opacity-75 d-block mb-3">Masuk ujian via QR Code</small>
                                            <button id="btnScanQR" class="btn btn-sm btn-light text-success fw-bold rounded-pill position-absolute bottom-0 mb-3" style="width: fit-content;">
                                                <i class="fas fa-camera me-1"></i> Scan Sekarang
                                            </button>
                                            <div id="qr-reader" style="width: 250px; display: none; position: absolute; z-index: 10; top: 10px; left: 10px;" class="rounded shadow-lg border-2 border-white"></div>
                                        </div>
                                        <i class="fas fa-qrcode position-absolute" 
                                        style="font-size: 100px; bottom: -20px; right: -20px; opacity: 0.15; color: #fff;"></i>
                                    </div>
                                </div>

                                <!-- DAFTAR UJIAN (Orange - Matches 'Bank Soal') -->
                                <div class="col-md-4">
                                    <a href="ujian.php" class="text-decoration-none">
                                        <div class="card border-0 shadow mb-3 position-relative overflow-hidden" 
                                            style="height: 140px; border-radius: 15px; background: linear-gradient(135deg, #FF6000 0%, #FF8000 100%);">
                                            <div class="card-body p-4 position-relative z-1 text-white">
                                                <h5 class="card-title fw-bold mb-2 text-white">Daftar Ujian</h5>
                                                <small class="opacity-75 d-block mb-3">Cek jadwal & kerjakan</small>
                                                <div class="btn btn-sm btn-light text-warning fw-bold rounded-pill position-absolute bottom-0 mb-3" style="width: fit-content;">Lihat Ujian</div>
                                            </div>
                                            <i class="fas fa-pen-alt position-absolute" 
                                            style="font-size: 100px; bottom: -20px; right: -20px; opacity: 0.15; color: #fff;"></i>
                                        </div>
                                    </a>
                                </div>

                                <!-- HASIL UJIAN (Blue - Matches 'Aktivitas Ujian') -->
                                <div class="col-md-4">
                                    <a href="hasil.php" class="text-decoration-none">
                                        <div class="card border-0 shadow mb-3 position-relative overflow-hidden" 
                                            style="height: 140px; border-radius: 15px; background: linear-gradient(135deg, #1A4D80 0%, #0D6EFD 100%);">
                                            <div class="card-body p-4 position-relative z-1 text-white">
                                                <h5 class="card-title fw-bold mb-2 text-white">Hasil Ujian</h5>
                                                <small class="opacity-75 d-block mb-3">Nilai & Evaluasi</small>
                                                <div class="btn btn-sm btn-light text-primary fw-bold rounded-pill position-absolute bottom-0 mb-3" style="width: fit-content;">Lihat Data</div>
                                            </div>
                                            <i class="fas fa-chart-bar position-absolute" 
                                            style="font-size: 100px; bottom: -20px; right: -20px; opacity: 0.15; color: #fff;"></i>
                                        </div>
                                    </a>
                                </div>

                                <!-- PERANGKAT (Purple) -->
                                <div class="col-md-4">
                                    <a href="perangkat.php" class="text-decoration-none">
                                        <div class="card border-0 shadow mb-3 position-relative overflow-hidden" 
                                            style="height: 140px; border-radius: 15px; background: linear-gradient(135deg, #8E2DE2 0%, #4A00E0 100%);">
                                            <div class="card-body p-4 position-relative z-1 text-white">
                                                <h5 class="card-title fw-bold mb-2 text-white">Status Perangkat</h5>
                                                <small class="opacity-75 d-block mb-3">Cek kompatibilitas sistem</small>
                                                <div class="btn btn-sm btn-light text-primary fw-bold rounded-pill position-absolute bottom-0 mb-3" style="width: fit-content;">Cek Status</div>
                                            </div>
                                            <i class="fas fa-laptop-medical position-absolute" 
                                            style="font-size: 100px; bottom: -20px; right: -20px; opacity: 0.15; color: #fff;"></i>
                                        </div>
                                    </a>
                                </div>

                                <!-- GAMES (Pink/Red) -->
                                <div class="col-md-4">
                                    <a href="game.php" class="text-decoration-none">
                                        <div class="card border-0 shadow mb-3 position-relative overflow-hidden" 
                                            style="height: 140px; border-radius: 15px; background: linear-gradient(135deg, #f12711 0%, #f5af19 100%);">
                                            <div class="card-body p-4 position-relative z-1 text-white">
                                                <h5 class="card-title fw-bold mb-2 text-white">Mini Games</h5>
                                                <small class="opacity-75 d-block mb-3">Refreshing sejenak</small>
                                                <div class="btn btn-sm btn-light text-danger fw-bold rounded-pill position-absolute bottom-0 mb-3" style="width: fit-content;">Mainkan</div>
                                            </div>
                                            <i class="fas fa-gamepad position-absolute" 
                                            style="font-size: 100px; bottom: -20px; right: -20px; opacity: 0.15; color: #fff;"></i>
                                        </div>
                                    </a>
                                </div>

                                <!-- CHAT (Cyan/Blue) -->
                                <div class="col-md-4">
                                    <a href="chat.php" class="text-decoration-none">
                                        <div class="card border-0 shadow mb-3 position-relative overflow-hidden" 
                                            style="height: 140px; border-radius: 15px; background: linear-gradient(135deg, #00c6ff 0%, #0072ff 100%);">
                                            <div class="card-body p-4 position-relative z-1 text-white">
                                                <h5 class="card-title fw-bold mb-2 text-white">Forum Diskusi</h5>
                                                <small class="opacity-75 d-block mb-3">Chat dengan teman</small>
                                                <div class="btn btn-sm btn-light text-info fw-bold rounded-pill position-absolute bottom-0 mb-3" style="width: fit-content;">Buka Chat</div>
                                            </div>
                                            <i class="fas fa-comments position-absolute" 
                                            style="font-size: 100px; bottom: -20px; right: -20px; opacity: 0.15; color: #fff;"></i>
                                        </div>
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <?php include '../inc/js.php'; ?>
        </div>
    </div>

    <?php include 'chatbot.php'; ?>
    <?php include '../inc/check_activity.php'; ?>
    <script src="../assets/js/html5-qrcode.min.js"></script>
    <script>
    document.getElementById('btnScanQR').addEventListener('click', function() {
        const qrReader = document.getElementById('qr-reader');
        qrReader.style.display = 'block';

        const html5QrCode = new Html5Qrcode("qr-reader");

        html5QrCode.start({
                facingMode: "environment"
            }, // Kamera belakang
            {
                fps: 10,
                qrbox: 250
            },
            qrCodeMessage => {
                html5QrCode.stop().then(() => {
                    qrReader.style.display = 'none';
                    window.location.href = qrCodeMessage;
                }).catch(err => {
                    alert("Gagal menghentikan kamera: " + err);
                });
            },
            errorMessage => {
                // Scan gagal, abaikan
            }
        ).catch(err => {
            alert("Gagal mengakses kamera: " + err);
        });
    });
    </script>

    <?php if (isset($_SESSION['error'])): ?>
    <script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '<?= $_SESSION['error']; ?>',
        confirmButtonColor: '#dc3545'
    });
    </script>
    <?php unset($_SESSION['error']); endif; ?>
</body>

</html>