<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'apoteker') {
    header("Location: ../index.php");
    exit;
}

include "../koneksi.php"; // koneksi DB

// Hitung total resep
$q_resep = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_resep");
$total_resep = $q_resep ? mysqli_fetch_assoc($q_resep)['total'] : 0;

// Hitung resep yang sudah diambil
$q_resep_diambil = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_resep WHERE status='Sudah Diambil'");
$total_resep_diambil = $q_resep_diambil ? mysqli_fetch_assoc($q_resep_diambil)['total'] : 0;

// Hitung resep yang belum diambil
$q_resep_belum = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_resep WHERE status='Belum Diambil'");
$total_resep_belum = $q_resep_belum ? mysqli_fetch_assoc($q_resep_belum)['total'] : 0;

// Hitung total stok obat
$q_obat = mysqli_query($conn, "SELECT SUM(stok) AS total FROM tbl_obat");
$total_stok_obat = $q_obat ? mysqli_fetch_assoc($q_obat)['total'] : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard Apoteker</title>
  <link rel="stylesheet" href="apoteker-style.css" />
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="sidebar-header">
      <img src="../img/logo.png" alt="Logo RS" />
      <h3>APOTEKER 2025</h3>
    </div>
    <ul class="sidebar-menu">
      <li class="active"><a href="apoteker.php">📊 Dashboard</a></li>
      <li><a href="data-resep.php">📑 Data Resep</a></li>
      <li><a href="pengambilan-obat.php">💊 Pengambilan Obat</a></li>
      <li><a href="../logout.php">🚪 Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
      <header>
          <h1>
              Selamat Datang, 
              <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Apoteker'; ?> 👋
          </h1>
      </header>

      <!-- Clock -->
      <div class="stats-container">
          <div class="stats-box clock-box">
              <div>Waktu Sekarang</div>
              <div id="clock" class="number"></div>
              <div id="zone">Asia/Jakarta</div>
          </div>
      </div>

      <!-- Stats -->
      <div class="stats-container">
          <div class="stats-box resep-box">
              <div>Total Resep</div>
              <div id="totalResep" class="number"><?= $total_resep; ?></div>
          </div>
          <div class="stats-box diambil-box">
              <div>Resep Diambil</div>
              <div id="resepDiambil" class="number"><?= $total_resep_diambil; ?></div>
          </div>
          <div class="stats-box belum-box">
              <div>Resep Belum Diambil</div>
              <div id="resepBelum" class="number"><?= $total_resep_belum; ?></div>
          </div>
          <div class="stats-box stok-box">
              <div>Total Stok Obat</div>
              <div id="stokObat" class="number"><?= $total_stok_obat; ?></div>
          </div>
      </div>

      <!-- Chart -->
      <div class="chart-container">
          <canvas id="myChart"></canvas>
      </div>
  </div>

  <!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="apoteker.js" defer></script>

</body>
</html>
