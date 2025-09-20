<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

// Pastikan ada id
if (!isset($_GET['id'])) {
    header("Location: data-user.php?error=User tidak ditemukan");
    exit;
}

$id = intval($_GET['id']);
$q = mysqli_query($conn, "SELECT * FROM tbl_user WHERE id_user = $id");
if (mysqli_num_rows($q) == 0) {
    header("Location: data-user.php?error=User tidak ditemukan");
    exit;
}
$user = mysqli_fetch_assoc($q);

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $role     = $_POST['role'];
    $status   = $_POST['status'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE tbl_user SET username='$username', password='$hashed', role='$role', status='$status' WHERE id_user=$id";
    } else {
        $sql = "UPDATE tbl_user SET username='$username', role='$role', status='$status' WHERE id_user=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: data-user.php?success=User berhasil diupdate");
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit User</title>
  <link rel="stylesheet" href="css/admin-style.css">
  <style>
    body {
      background: linear-gradient(120deg, #4e73df, #1cc88a);
      font-family: "Segoe UI", sans-serif;
      margin: 0;
      padding: 0;
    }
    .container {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .card {
      background: #fff;
      width: 420px;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      animation: fadeIn 0.6s ease-in-out;
    }
    .card h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }
    label {
      display: block;
      font-weight: 600;
      margin: 10px 0 5px;
      color: #444;
    }
    input, select {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ccc;
      border-radius: 12px;
      outline: none;
      transition: 0.3s;
      margin-bottom: 15px;
    }
    input:focus, select:focus {
      border-color: #4e73df;
      box-shadow: 0 0 8px rgba(78,115,223,0.3);
    }
    .btn {
      display: inline-block;
      padding: 10px 18px;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
      text-decoration: none;
      color: white;
    }
    .btn-primary {
      background: #4e73df;
    }
    .btn-primary:hover {
      background: #2e59d9;
      transform: scale(1.05);
    }
    .btn-secondary {
      background: #858796;
    }
    .btn-secondary:hover {
      background: #6c757d;
      transform: scale(1.05);
    }
    .btn-wrapper {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px);}
      to { opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="card">
      <h2>Edit User</h2>
      <form method="POST">
        <label>Username</label>
        <input type="text" name="username" value="<?= htmlspecialchars($user['username']); ?>" required>

        <label>Password (kosongkan jika tidak diganti)</label>
        <input type="password" name="password" placeholder="Isi jika mau ganti password">

        <label>Role</label>
        <select name="role" required>
          <option value="admin" <?= $user['role']=='admin'?'selected':''; ?>>Admin</option>
          <option value="dokter" <?= $user['role']=='dokter'?'selected':''; ?>>Dokter</option>
          <option value="apoteker" <?= $user['role']=='apoteker'?'selected':''; ?>>Apoteker</option>
          <option value="pasien" <?= $user['role']=='pasien'?'selected':''; ?>>Pasien</option>
          <option value="loket" <?= $user['role']=='loket'?'selected':''; ?>>Loket</option>
        </select>

        <label>Status</label>
        <select name="status" required>
          <option value="aktif" <?= $user['status']=='aktif'?'selected':''; ?>>Aktif</option>
          <option value="nonaktif" <?= $user['status']=='nonaktif'?'selected':''; ?>>Nonaktif</option>
        </select>

        <div class="btn-wrapper">
          <button type="submit" class="btn btn-primary">💾 Update</button>
          <a href="data-user.php" class="btn btn-secondary">↩ Batal</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
