<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

// Ambil data obat berdasarkan ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM tbl_obat WHERE id_obat = $id");
    $obat = mysqli_fetch_assoc($result);

    if (!$obat) {
        echo "<script>alert('Data obat tidak ditemukan!'); window.location='data-obat.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('ID Obat tidak valid!'); window.location='data-obat.php';</script>";
    exit;
}

// Proses update
if (isset($_POST['update'])) {
    $nama_obat = mysqli_real_escape_string($conn, $_POST['nama_obat']);
    $stok      = intval($_POST['stok']);
    $harga     = intval($_POST['harga']);

    if (!empty($nama_obat) && $stok >= 0 && $harga >= 0) {
        $update = mysqli_query($conn, "UPDATE tbl_obat SET 
                        nama_obat='$nama_obat',
                        stok='$stok',
                        harga='$harga'
                    WHERE id_obat=$id");

        if ($update) {
            echo "<script>alert('Obat berhasil diperbarui!'); window.location='data-obat.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui obat: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Semua field wajib diisi dengan benar!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Obat - Admin</title>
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
            <li><a href="data-user.php">👤Data User</a></li>
            <li class="active"><a href="data-obat.php">💊 Data Obat</a></li>
            <li><a href="laporan.php">📑 Laporan</a></li>
            <li><a href="../logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1>EDIT OBAT</h1>
            <span>Hi, <?= htmlspecialchars($_SESSION['username']); ?> (Admin)</span>
        </div>

        <div class="container">
            <div class="card">
                <h2>Form Edit Obat</h2>
                <form method="post" action="">
                    <div class="form-group">
                        <label for="nama_obat">Nama Obat</label>
                        <input type="text" name="nama_obat" id="nama_obat" value="<?= htmlspecialchars($obat['nama_obat']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" name="stok" id="stok" value="<?= htmlspecialchars($obat['stok']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="harga">Harga (Rp)</label>
                        <input type="number" name="harga" id="harga" value="<?= htmlspecialchars($obat['harga']); ?>" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="update" class="btn-add">Update</button>
                        <a href="data-obat.php" class="btn-cancel">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
