<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

include "../koneksi.php"; // file koneksi

// Hitung total user
$q_user = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_user");
$total_user = $q_user ? mysqli_fetch_assoc($q_user)['total'] : 0;

// Hitung total obat
$q_obat = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_obat");
$total_obat = $q_obat ? mysqli_fetch_assoc($q_obat)['total'] : 0;

// Hitung total pasien
$q_pasien = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_pasien");
$total_pasien = $q_pasien ? mysqli_fetch_assoc($q_pasien)['total'] : 0;

// Hitung total resep
$q_resep = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_resep");
$total_resep = $q_resep ? mysqli_fetch_assoc($q_resep)['total'] : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="css/admin-style.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background: #f8f9fc;
      margin: 0;
      padding: 0;
    }
    .main-content {
      margin-left: 250px;
      padding: 20px;
    }
    header h1 {
      color: #333;
      margin-bottom: 20px;
    }
    .stats-container {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-bottom: 30px;
    }
    .stats-box {
      background: #fff;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      text-align: center;
      color: #333;
    }
    .stats-box .number {
      font-size: 28px;
      font-weight: bold;
      margin-top: 10px;
      color: #000; /* angka jadi jelas hitam */
    }
    .clock-box {
      grid-column: span 4;
      background: linear-gradient(120deg, #4e73df, #1cc88a);
      color: #fff;
    }
    .clock-box .number {
      font-size: 36px;
      color: #fff;
    }
    .chart-container {
      background: #fff;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="sidebar-header">
      <img src="../img/logo.png" alt="Logo RS" />
      <h3>ADMIN 2025</h3>
    </div>
    <ul class="sidebar-menu">
      <li class="active"><a href="admin.php">📊 Dashboard</a></li>
      <li><a href="data-user.php">👤 Data User</a></li>
      <li><a href="data-obat.php">💊 Data Obat</a></li>
      <li><a href="laporan.php">📑 Laporan</a></li>
      <li><a href="../logout.php">🚪 Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
      <header>
          <h1>
              Selamat Datang, 
              <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'; ?> 👋
          </h1>
      </header>

      <!-- Clock -->
      <div class="stats-container">
          <div class="stats-box clock-box">
              <div>Waktu Sekarang</div>
              <div id="clock" class="number"></div>
              <div id="zone"></div>
          </div>
      </div>

      <!-- Stats -->
      <div class="stats-container">
          <div class="stats-box user-box">
              <div>Total User</div>
              <div class="number"><?php echo $total_user; ?></div>
          </div>
          <div class="stats-box pasien-box">
              <div>Total Pasien</div>
              <div class="number"><?php echo $total_pasien; ?></div>
          </div>
          <div class="stats-box obat-box">
              <div>Total Obat</div>
              <div class="number"><?php echo $total_obat; ?></div>
          </div>
          <div class="stats-box resep-box">
              <div>Total Resep</div>
              <div class="number"><?php echo $total_resep; ?></div>
          </div>
      </div>

      <!-- Chart -->
      <div class="chart-container">
          <canvas id="myChart"></canvas>
      </div>
  </div>

  <script>
    // Jam Digital
    function updateClock() {
        const now = new Date();
        const options = { hour: '2-digit', minute: '2-digit', second: '2-digit' };
        document.getElementById("clock").textContent = now.toLocaleTimeString('id-ID', options);
        document.getElementById("zone").textContent = Intl.DateTimeFormat().resolvedOptions().timeZone;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // ChartJS
    const ctx = document.getElementById('myChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['User','Pasien','Obat','Resep'],
            datasets: [{
                label: 'Jumlah',
                data: [<?= $total_user; ?>, <?= $total_pasien; ?>, <?= $total_obat; ?>, <?= $total_resep; ?>],
                borderWidth: 1,
                backgroundColor: ['#f6c23e','#4e73df','#1cc88a','#36b9cc']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { labels: { color: '#333' } }, // teks legenda jadi hitam
            },
            scales: {
                x: { ticks: { color: '#333' } },
                y: { ticks: { color: '#333' } }
            }
        }
    });
  </script>
</body>
</html>
