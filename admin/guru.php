<?php
session_start();
include '../koneksi/koneksi.php';
include '../inc/functions.php';
check_login('admin');
include '../inc/dataadmin.php';

// Only allow 'admin' role to access this page
if ($admin_role !== 'admin') {
    $_SESSION['error'] = 'Anda tidak memiliki hak akses ke halaman ini.';
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User</title>
    <?php include '../inc/css.php'; ?>
    <style>
        .table-wrapper {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }
        table th, table td {
            text-align: left !important;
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
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Daftar Pengelola (Admin & Guru)</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <a href="tambah_guru.php" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> Tambah User Baru
                                        </a>
                                    </div>
                                    <div class="table-wrapper">
                                        <table id="guruTable" class="table table-striped nowrap" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama Lengkap</th>
                                                    <th>Username</th>
                                                    <th>Role</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $no = 1;
                                                $query = mysqli_query($koneksi, "SELECT * FROM admins ORDER BY role ASC, nama_admin ASC");
                                                while ($data = mysqli_fetch_assoc($query)) {
                                                    $is_self = ($data['id'] == $id_saya);
                                                    $role_badge = ($data['role'] == 'admin') ? 'bg-danger' : 'bg-primary';
                                                    
                                                    echo "<tr>";
                                                    echo "<td>$no</td>";
                                                    echo "<td>" . htmlspecialchars($data['nama_admin']) . " " . ($is_self ? '<span class="badge bg-secondary">Anda</span>' : '') . "</td>";
                                                    echo "<td>" . htmlspecialchars($data['username']) . "</td>";
                                                    echo "<td><span class=\"badge $role_badge\">" . ucfirst($data['role']) . "</span></td>";
                                                    echo '<td>
                                                            <a href="edit_guru.php?id=' . $data['id'] . '" class="btn btn-sm btn-success">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </a>';
                                                    if (!$is_self) {
                                                        echo ' <form method="POST" action="hapus_guru.php" class="d-inline delete-form" style="display:inline;">
                                                                    <input type="hidden" name="id" value="' . $data['id'] . '">
                                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                                        <i class="fa fa-close"></i> Hapus
                                                                    </button>
                                                                </form>';
                                                    }
                                                    echo '</td>';
                                                    echo "</tr>";
                                                    $no++;
                                                }
                                                ?>
                                            </tbody>
                                        </table>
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
    <script>
        $(document).ready(function() {
            $('#guruTable').DataTable({
                responsive: true
            });

            $('.delete-form').on('submit', function(e) {
                e.preventDefault();
                const form = this;
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "User ini tidak akan bisa login lagi!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
</body>
</html>
