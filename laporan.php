<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

// Default ambil semua
$query = mysqli_query($conn, "SELECT * FROM tbl_obat ORDER BY nama_obat ASC");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Obat - Admin</title>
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
            <li><a href="data-obat.php">💊 Data Obat</a></li>
            <li class="active"><a href="laporan.php">📑 Laporan</a></li>
            <li><a href="../logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1>LAPORAN DATA OBAT</h1>
            <span>Hi, <?= htmlspecialchars($_SESSION['username']); ?> (Admin)</span>
        </div>

        <div class="container">
            <div class="card">
                <h2>Daftar Laporan Obat</h2>
                <!-- Tabel -->
                <table class="table-admin">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Obat</th>
                            <th>Stok</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_assoc($query)) {
                                echo "<tr>
                                    <td>{$row['id_obat']}</td>
                                    <td>{$row['nama_obat']}</td>
                                    <td>{$row['stok']}</td>
                                    <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>Belum ada data obat</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
