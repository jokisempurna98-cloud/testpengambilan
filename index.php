<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'dokter') {
    header("Location: ../index.php");
    exit;
}

include "../koneksi.php"; // koneksi database

// Hitung total pasien
$q_pasien = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_pasien");
$total_pasien = $q_pasien ? mysqli_fetch_assoc($q_pasien)['total'] : 0;

// Hitung total resep
$q_resep = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_resep");
$total_resep = $q_resep ? mysqli_fetch_assoc($q_resep)['total'] : 0;

// Hitung total obat
$q_obat = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_obat");
$total_obat = $q_obat ? mysqli_fetch_assoc($q_obat)['total'] : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard Dokter</title>
  <link rel="stylesheet" href="dokter-style.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="sidebar-header">
      <img src="../img/logo.png" alt="Logo RS" />
      <h3>DOKTER 2025</h3>
    </div>
    <ul class="sidebar-menu">
      <li class="active"><a href="index.php">📊 Dashboard</a></li>
      <li><a href="data_pasien.php">🧑‍🤝‍🧑 Data Pasien</a></li>
      <li><a href="resep_obat.php">💊 Resep Obat</a></li>
      <li><a href="../logout.php">🚪 Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
      <header>
          <h1>
              Selamat Datang Dokter, 
              <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'User'; ?> 👨‍⚕️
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
          <div class="stats-box pasien-box">
              <div>Total Pasien</div>
              <div class="number"><?php echo $total_pasien; ?></div>
          </div>
          <div class="stats-box resep-box">
              <div>Total Resep</div>
              <div class="number"><?php echo $total_resep; ?></div>
          </div>
          <div class="stats-box obat-box">
              <div>Total Obat</div>
              <div class="number"><?php echo $total_obat; ?></div>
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
        const options = { weekday:'long', year:'numeric', month:'long', day:'numeric', 
                          hour: '2-digit', minute: '2-digit', second: '2-digit' };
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
            labels: ['Pasien','Resep','Obat'],
            datasets: [{
                label: 'Jumlah',
                data: [<?= $total_pasien; ?>, <?= $total_resep; ?>, <?= $total_obat; ?>],
                borderWidth: 1,
                backgroundColor: ['#4e73df','#1cc88a','#36b9cc']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { labels: { color: '#333' } },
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
