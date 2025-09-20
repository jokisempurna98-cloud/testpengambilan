<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role     = $_POST['role'];
    $status   = $_POST['status'];

    // ✅ Hash password sebelum masuk database
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO tbl_user (username, password, role, status) 
              VALUES ('$username', '$hashedPassword', '$role', '$status')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: data-user.php?success=User berhasil ditambahkan");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah User - Admin</title>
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
            <li class="active"><a href="data-user.php">Data User</a></li>
            <li><a href="data-obat.php">Data Obat</a></li>
            <li><a href="laporan.php">Laporan</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h1>TAMBAH USER</h1>
            <span>Hi, <?= htmlspecialchars($_SESSION['username']); ?> (Admin)</span>
        </div>

        <div class="container">
            <div class="card form-card">
                <h2>Form Tambah User</h2>
                <form method="POST">
                    <label>Username</label>
                    <input type="text" name="username" required>

                    <label>Password</label>
                    <input type="password" name="password" required>

                    <label>Role</label>
                    <select name="role" required>
                        <option value="admin">Admin</option>
                        <option value="dokter">Dokter</option>
                        <option value="apoteker">Apoteker</option>
                        <option value="pasien">Pasien</option>
                        <option value="loket">Loket</option>
                    </select>

                    <label>Status</label>
                    <select name="status" required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>

                    <button type="submit" class="btn-add">Simpan</button>
                    <a href="data-user.php" class="btn-cancel">Batal</a>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
