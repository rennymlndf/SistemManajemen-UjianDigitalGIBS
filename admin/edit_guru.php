<?php
session_start();
include '../koneksi/koneksi.php';
include '../inc/functions.php';
check_login('admin');
include '../inc/dataadmin.php';

if ($admin_role !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: guru.php');
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM admins WHERE id = '$id'");
$user = mysqli_fetch_assoc($query);

if (!$user) {
    $_SESSION['error'] = 'User tidak ditemukan.';
    header('Location: guru.php');
    exit;
}

if (isset($_POST['submit'])) {
    $nama = htmlspecialchars($_POST['nama_admin']);
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Cek jika username sudah dipakai orang lain
    $cek = mysqli_query($koneksi, "SELECT * FROM admins WHERE username = '$username' AND id != '$id'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['error'] = 'Username sudah digunakan.';
        header("Location: edit_guru.php?id=$id");
        exit;
    }

    if (!empty($password)) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $koneksi->prepare("UPDATE admins SET nama_admin = ?, username = ?, password = ?, role = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nama, $username, $password_hash, $role, $id);
    } else {
        $stmt = $koneksi->prepare("UPDATE admins SET nama_admin = ?, username = ?, role = ? WHERE id = ?");
        $stmt->bind_param("sssi", $nama, $username, $role, $id);
    }
    
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Berhasil mengupdate data user.';
    } else {
        $_SESSION['error'] = 'Gagal mengupdate user.';
    }
    
    header('Location: guru.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <?php include '../inc/css.php'; ?>
</head>
<body>
    <div class="wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="main">
            <?php include 'navbar.php'; ?>
            <main class="content">
                <div class="container-fluid p-0">
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Edit User (Admin/Guru)</h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST">
                                        <div class="mb-3">
                                            <label class="form-label">Nama Lengkap</label>
                                            <input type="text" name="nama_admin" class="form-control" value="<?= htmlspecialchars($user['nama_admin']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Username</label>
                                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Password <small>(Kosongkan jika tidak ingin diubah)</small></label>
                                            <input type="password" name="password" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Role</label>
                                            <select name="role" class="form-select" required>
                                                <option value="guru" <?= ($user['role'] == 'guru') ? 'selected' : '' ?>>Guru</option>
                                                <option value="admin" <?= ($user['role'] == 'admin') ? 'selected' : '' ?>>Administrator</option>
                                            </select>
                                        </div>
                                        <button type="submit" name="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Update
                                        </button>
                                        <a href="guru.php" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </a>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <?php include '../inc/js.php'; ?>
</body>
</html>
