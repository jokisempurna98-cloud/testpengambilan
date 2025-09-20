<?php
// setelah include "../koneksi.php" dan session check
$username = $_SESSION['username'] ?? null;
$id_pasien = $_SESSION['id_pasien'] ?? null;

// helper cek kolom
function col_exists($conn, $table, $col) {
  $r = mysqli_query($conn, "SHOW COLUMNS FROM `{$table}` LIKE '".mysqli_real_escape_string($conn,$col)."'");
  return ($r && mysqli_num_rows($r) > 0);
}

// cari id_pasien kalau belum ada di session
if (!$id_pasien && $username) {
  // 1) langsung cari di tbl_pasien.username
  $q = mysqli_query($conn, "SELECT id_pasien FROM tbl_pasien WHERE username='".mysqli_real_escape_string($conn,$username)."' LIMIT 1");
  if ($q && mysqli_num_rows($q) > 0) {
    $id_pasien = mysqli_fetch_assoc($q)['id_pasien'];
  } else {
    // 2) coba via tbl_user -> id_user -> tbl_pasien.id_user
    $q2 = mysqli_query($conn, "SELECT id_user FROM tbl_user WHERE username='".mysqli_real_escape_string($conn,$username)."' LIMIT 1");
    if ($q2 && mysqli_num_rows($q2) > 0) {
      $id_user = mysqli_fetch_assoc($q2)['id_user'];
      $q3 = mysqli_query($conn, "SELECT id_pasien FROM tbl_pasien WHERE id_user=".(int)$id_user." LIMIT 1");
      if ($q3 && mysqli_num_rows($q3) > 0) {
        $id_pasien = mysqli_fetch_assoc($q3)['id_pasien'];
      }
    }
  }
}

// jika masih nggak ketemu, tampil angka 0 dan pesan peringatan ringan
if (!$id_pasien) {
  $jmlResep = $jmlObat = $jmlSelesai = 0;
  $warning = "ID pasien tidak ditemukan. Cek relasi user↔pasien atau isi \$_SESSION['id_pasien'].";
} else {
  // deteksi kolom status di tbl_resep
  $status_col = col_exists($conn, 'tbl_resep', 'keterangan') ? 'keterangan' :
                (col_exists($conn, 'tbl_resep', 'status') ? 'status' : null);

  // ambil statistik aman (cek hasil query)
  $r1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_resep WHERE id_pasien=".(int)$id_pasien);
  $jmlResep = $r1 ? (int)mysqli_fetch_assoc($r1)['total'] : 0;

  $r2 = mysqli_query($conn, "SELECT COALESCE(SUM(jumlah),0) AS total FROM tbl_resep WHERE id_pasien=".(int)$id_pasien);
  $jmlObat = $r2 ? (int)mysqli_fetch_assoc($r2)['total'] : 0;

  if ($status_col === 'keterangan') {
    // asumsi: 1 = Belum, selain itu = Selesai
    $r3 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_resep WHERE id_pasien=".(int)$id_pasien." AND keterangan!='1'");
    $jmlSelesai = $r3 ? (int)mysqli_fetch_assoc($r3)['total'] : 0;
  } elseif ($status_col === 'status') {
    $r3 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_resep WHERE id_pasien=".(int)$id_pasien." AND status IN ('Diambil','Sudah Diambil','selesai')");
    $jmlSelesai = $r3 ? (int)mysqli_fetch_assoc($r3)['total'] : 0;
  } else {
    $jmlSelesai = 0;
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Pasien</title>
  <link rel="stylesheet" href="pasien-style.css">
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="sidebar-header">
      <img src="../img/logo.png" alt="Logo RS">
      <h3>Pasien 2025</h3>
    </div>
    <ul class="sidebar-menu">
      <li class="active"><a href="pasien.php">🏠 Dashboard</a></li>
      <li><a href="data-resep.php">📑 Data Resep</a></li>
      <li><a href="profil.php">👤 Profil</a></li>
      <li><a href="../logout.php">🚪 Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <header>
      <h1>Selamat Datang, <?= htmlspecialchars($username); ?> 👋</h1>
    </header>
<!-- Jam digital -->
<div class="clock-box">
  <div id="clock">--:--:--</div>
  <div id="zone">Asia/Jakarta</div>
</div>

<!-- Counters (opsional) -->
<div class="stats">
  <div class="stat">
    <div id="totalResep" class="counter" data-target="0">0</div>
    <div>Total Resep</div>
  </div>
  <div class="stat">
    <div id="totalObat" class="counter" data-target="0">0</div>
    <div>Total Obat</div>
  </div>
  <div class="stat">
    <div id="resepSelesai" class="counter" data-target="0">0</div>
    <div>Resep Selesai</div>
  </div>
</div>

<!-- Chart -->
<div class="chart-container">
  <canvas id="resepChart"
          data-labels='["Jan","Feb","Mar","Apr","Mei","Jun"]'
          data-values='[3,2,5,4,6,3]'></canvas>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Chart.js Zoom Plugin -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom@2.0.1/dist/chartjs-plugin-zoom.min.js"></script>
<!-- JS dashboard pasien -->
<script src="pasien.js"></script>

</body>
</html>

