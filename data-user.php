<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data User - Admin</title>
    <link rel="stylesheet" href="css/admin-style.css" />
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <img src="../img/logo.png" alt="Logo">
            <h2>Admin Panel</h2>
        </div>
        <ul>
            <li><a href="admin.php">📊 Dashboard</a></li>
            <li class="active"><a href="data-user.php">👤Data User</a></li>
            <li><a href="data-obat.php">💊 Data Obat</a></li>
            <li><a href="laporan.php">📑 Laporan</a></li>
            <li><a href="../logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1>DATA USER</h1>
            <span>Hi, <?= htmlspecialchars($_SESSION['username']); ?> (Admin)</span>
        </div>

        <div class="container">
            <div class="card">
                <h2>Daftar User</h2>
                
                <!-- Tombol Tambah User -->
                <a href="tambah-user.php" class="btn-add">+ Tambah User</a>

                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM tbl_user ORDER BY id_user ASC");
                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_assoc($query)) {
                                echo "<tr>
                                    <td>" . htmlspecialchars($row['id_user']) . "</td>
                                    <td>" . htmlspecialchars($row['username']) . "</td>
                                    <td>" . htmlspecialchars($row['role']) . "</td>
                                    <td>" . htmlspecialchars($row['status']) . "</td>
                                    <td>
                                        <a href='edit-user.php?id=" . $row['id_user'] . "' class='btn-edit'>Edit</a>
                                        <a href='hapus-user.php?id=" . $row['id_user'] . "' class='btn-delete' onclick=\"return confirm('Yakin ingin menghapus user ini?')\">Hapus</a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>Belum ada data user</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
