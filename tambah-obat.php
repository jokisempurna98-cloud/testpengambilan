<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

// Jika form disubmit
if (isset($_POST['simpan'])) {
    $nama_obat = mysqli_real_escape_string($conn, $_POST['nama_obat']);
    $stok      = intval($_POST['stok']);
    $harga     = intval($_POST['harga']);

    if (!empty($nama_obat) && $stok >= 0 && $harga >= 0) {
        $insert = mysqli_query($conn, "INSERT INTO tbl_obat (nama_obat, stok, harga) VALUES ('$nama_obat', '$stok', '$harga')");
        if ($insert) {
            echo "<script>alert('Obat berhasil ditambahkan!'); window.location='data-obat.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan obat: " . mysqli_error($conn) . "');</script>";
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
    <title>Tambah Obat - Admin</title>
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
            <li><a href="admin.php">Dashboard</a></li>
            <li><a href="data-user.php">Data User</a></li>
            <li class="active"><a href="data-obat.php">Data Obat</a></li>
            <li><a href="laporan.php">Laporan</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1>TAMBAH OBAT</h1>
            <span>Hi, <?= htmlspecialchars($_SESSION['username']); ?> (Admin)</span>
        </div>

        <div class="container">
            <div class="card">
                <h2>TAMBAH OBAT</h2>
                <form method="post" action="">
                    <div class="form-group">
                        <label for="nama_obat">Nama Obat</label>
                        <input type="text" name="nama_obat" id="nama_obat" required>
                    </div>
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" name="stok" id="stok" required>
                    </div>
                    <div class="form-group">
                        <label for="harga">Harga (Rp)</label>
                        <input type="number" name="harga" id="harga" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit" name="simpan" class="btn-add">Simpan</button>
                        <a href="data-obat.php" class="btn-cancel">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
