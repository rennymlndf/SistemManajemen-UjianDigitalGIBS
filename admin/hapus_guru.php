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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];

    // Prevent self-deletion
    if ($id == $id_saya) {
        $_SESSION['error'] = 'Anda tidak dapat menghapus akun Anda sendiri.';
        header('Location: guru.php');
        exit;
    }

    $query = "DELETE FROM admins WHERE id = '$id'";
    if (mysqli_query($koneksi, $query)) {
        $_SESSION['success'] = 'Berhasil menghapus user.';
    } else {
        $_SESSION['error'] = 'Gagal menghapus user.';
    }
}

header('Location: guru.php');
exit;
?>
