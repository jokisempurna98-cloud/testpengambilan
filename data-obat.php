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
    <title>Data Obat - Admin</title>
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
            <li><a href="data-user.php">👤 Data User</a></li>
            <li class="active"><a href="data-obat.php">💊 Data Obat</a></li>
            <li><a href="laporan.php">📑 Laporan</a></li>
            <li><a href="../logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1>DATA OBAT</h1>
            <span>Hi, <?= htmlspecialchars($_SESSION['username']); ?> (Admin)</span>
        </div>

        <div class="container">
            <div class="card">
                <h2>Daftar Obat</h2>
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Obat</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM tbl_obat ORDER BY id_obat ASC");
                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_assoc($query)) {
                                echo "<tr>
                                    <td>{$row['id_obat']}</td>
                                    <td>{$row['nama_obat']}</td>
                                    <td>{$row['stok']}</td>
                                    <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                                    <td>
                                        <a href='tambah-obat.php' class='btn-add'>Tambah</a>
                                        <a href='edit-obat.php?id={$row['id_obat']}' class='btn-edit'>Edit</a>
                                        <a href='hapus-obat.php?id={$row['id_obat']}' class='btn-delete' onclick=\"return confirm('Yakin ingin menghapus obat ini?')\">Hapus</a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>Belum ada data obat</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
