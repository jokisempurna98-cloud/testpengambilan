<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'dokter') {
    header("Location: ../index.php");
    exit;
}

include "../koneksi.php"; // koneksi database

// Ambil data pasien
$q_pasien = mysqli_query($conn, "SELECT * FROM tbl_pasien ORDER BY id_pasien DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pasien</title>
  <link rel="stylesheet" href="dokter-style.css">
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="sidebar-header">
      <img src="../img/logo.png" alt="Logo RS">
      <h3>DOKTER 2025</h3>
    </div>
    <ul class="sidebar-menu">
      <li><a href="index.php">📊 Dashboard</a></li>
      <li class="active"><a href="data_pasien.php">🧑‍🤝‍🧑 Data Pasien</a></li>
      <li><a href="resep_obat.php">💊 Resep Obat</a></li>
      <li><a href="../logout.php">🚪 Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <header>
      <h1>📋 Data Pasien</h1>
      <p>Daftar pasien hemodialisa yang terdaftar di sistem</p>
    </header>

    <div class="table-container">
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama Pasien</th>
            <th>Umur</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>
            <th>No. Telp</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($q_pasien && mysqli_num_rows($q_pasien) > 0): ?>
              <?php while ($row = mysqli_fetch_assoc($q_pasien)): ?>
                  <tr>
                      <td><?= htmlspecialchars($row['id_pasien']) ?></td>
                      <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                      <td><?= htmlspecialchars($row['umur']) ?> th</td>
                      <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
                      <td><?= htmlspecialchars($row['alamat']) ?></td>
                      <td><?= htmlspecialchars($row['no_telp']) ?></td>
                  </tr>
              <?php endwhile; ?>
          <?php else: ?>
              <tr><td colspan="6">Belum ada data pasien</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
