<?php
session_start();
include 'koneksi/koneksi.php';
include 'inc/functions.php';

$error = '';

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Redirect jika sudah login
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin/dashboard.php");
    exit;
}
if (isset($_SESSION['siswa_logged_in']) && $_SESSION['siswa_logged_in'] === true) {
    header("Location: siswa/dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $captcha_input = trim($_POST['captcha'] ?? '');

    // Validasi CAPTCHA
    if (!isset($_SESSION['captcha']) || strtolower($captcha_input) !== strtolower($_SESSION['captcha'])) {
        $error = 'Captcha salah!';
    } else {
        // 1. Coba Login sebagai ADMIN
        if (authenticate_user($username, $password, 'admin')) {
            unset($_SESSION['captcha']);
            header("Location: admin/dashboard.php");
            exit;
        } 
        
        // 2. Jika bukan admin, coba Login sebagai SISWA
        // Perlu reset error dari percobaan admin, karena kita coba siswa sekarang
        // Cek dulu apakah username ada di siswa
        $check_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE username = '$username'");
        if(mysqli_num_rows($check_siswa) > 0) {
             if (authenticate_user($username, $password, 'siswa')) {
                unset($_SESSION['captcha']);
                header("Location: siswa/dashboard.php");
                exit;
            } else {
                 // Ambil pesan error spesifik dari status siswa (misal login ganda)
                 // Ini agak tricky karena authenticate_user return bool.
                 // Kita cek manual logic login ganda disini atau modif authenticate_user.
                 // Untuk sekarang, kita gunakan logic umum.
                 
                // Cek Login Ganda Logic (Manual Check untuk Error Message yang akurat)
                $user = mysqli_fetch_assoc($check_siswa);
                $settings = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT login_ganda FROM pengaturan WHERE id = 1"));
                $allow_multiple = ($settings['login_ganda'] == 'izinkan');
                
                if (!$allow_multiple && !empty($user['session_token'])) {
                    $error = 'Akun sedang aktif di perangkat lain.';
                } else {
                    $error = 'Username atau password salah!';
                }
            }
        } else {
            // Tidak ada di admin maupun siswa
            $error = 'Username atau password salah!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - GIBS EDUEXAM</title>
    <!-- CSS Path adjusted for root -->
    <link rel="icon" type="image/png" href="assets/images/icon.png" />
    <link href="assets/bootstrap-5.3.6/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/fontawesome/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
    /* Menggunakan Style Modern dari admin/login.php tetapi disesuaikan pathnya */
    body {
        background: url('assets/images/bglogin.jpg') no-repeat center center fixed;
        background-size: cover;
        margin: 0;
        height: 100vh;
        font-family: 'Poppins', sans-serif;
    }

    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 20px;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        padding: 2.5rem;
        transition: 0.3s ease;
    }

    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.25);
    }

    .glass-card input {
        background-color: rgba(255, 255, 255, 0.9);
        border: 1px solid #ced4da;
        border-radius: 20px;
        padding: 12px 15px;
        width: 100%;
        transition: all 0.3s ease;
    }

    .glass-card input:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        background-color: #fff;
    }

    .btn-login {
        background: linear-gradient(135deg, #0d6efd 0%, #004e92 100%);
        border: none;
        color: #fff;
        padding: 12px;
        border-radius: 20px;
        font-weight: 600;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
        transition: all 0.3s ease;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 20px rgba(13, 110, 253, 0.4);
        background: linear-gradient(135deg, #0056b3 0%, #003d73 100%);
    }

    .role-badge {
        background: linear-gradient(45deg, #fd810d, #ffae00);
        color: white;
        padding: 5px 20px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        box-shadow: 0 4px 15px rgba(253, 129, 13, 0.4);
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
    }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center">
    <div class="overlay">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4">
                    <div class="text-center mb-4">
                         <img src="assets/images/logo_gibs.png" alt="GIBS Logo" class="img-fluid" style="max-height: 100px; filter: drop-shadow(0 0 10px rgba(255,255,255,0.5));">
                    </div>
                    
                    <div class="position-relative">
                        <div class="card glass-card border-0">
                            
                            <?php if (!empty($error)): ?>
                            <div class="alert alert-danger text-center rounded-pill border-0 shadow-sm py-2 mb-4" style="font-size: 0.9rem;">
                                <i class="fa fa-exclamation-circle me-1"></i> <?php echo htmlspecialchars($error); ?>
                            </div>
                            <?php endif; ?>

                            <form action="" method="POST" autocomplete="off">
                                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                
                                <div class="mb-3">
                                    <label class="form-label ms-2 text-muted fw-bold small">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0 rounded-start-4 ps-3 text-primary"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control border-start-0 rounded-end-4" name="username" placeholder="Masukkan Username" required autofocus>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label ms-2 text-muted fw-bold small">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0 rounded-start-4 ps-3 text-primary"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control border-start-0 rounded-end-4" id="password" name="password" placeholder="Masukkan Password" required>
                                        <span class="input-group-text bg-white border-start-0 rounded-end-4" style="cursor:pointer;" onclick="togglePassword()">
                                            <i class="fa fa-eye text-muted" id="toggleIcon"></i>
                                        </span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                     <div class="d-flex align-items-center gap-2 p-1 bg-white rounded-4 border shadow-sm">
                                        <img src="inc/captcha.php?rand=<?= rand() ?>" alt="CAPTCHA" style="border-radius:15px; height: 40px;">
                                        <input type="text" class="form-control border-0 shadow-none" name="captcha" placeholder="Kode Captcha" required style="font-size: 0.9rem;">
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-login w-100 py-3 shadow">
                                    MASUK <i class="fas fa-sign-in-alt ms-2"></i>
                                </button>
                            </form>
                            
                            <div class="text-center mt-4">
                                <small class="text-muted d-block" style="font-size: 0.75rem;">&copy; SMP-SMA GIBS Yayasan Hasnur Centre 2026</small>
                            </div>

                             <div id="enc" style="display:none;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="assets/bootstrap-5.3.6/js/bootstrap.bundle.min.js"></script>
    <script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('toggleIcon');
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
    
    // Encrypted Credit Check (legacy support)
    document.addEventListener("DOMContentLoaded", function() {
        var base64Text = "<?php echo $encryptedText; ?>";
        if(base64Text) {
            document.getElementById("enc").innerHTML = "&copy; SMP-SMA GIBS Yayasan Hasnur Centre 2026";
        }
    });
    </script>
</body>
</html>
