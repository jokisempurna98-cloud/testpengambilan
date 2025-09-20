<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'apoteker') {
    header("Location: ../index.php");
    exit;
}

include "../koneksi.php";

// Ambil resep yang statusnya "Disetujui" (atau sesuai kebutuhan)
$q_pengambilan = mysqli_query($conn, "
    SELECT r.id_resep, r.jumlah, r.tanggal, r.keterangan,
           p.nama_pasien, o.nama_obat
    FROM tbl_resep r
    LEFT JOIN tbl_pasien p ON r.id_pasien = p.id_pasien
    LEFT JOIN tbl_obat o ON r.id_obat = o.id_obat
    WHERE r.status = 'Disetujui'
    ORDER BY r.tanggal DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pengambilan Obat - Apoteker</title>
  <link rel="stylesheet" href="apoteker-style.css">
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="sidebar-header">
      <img src="../img/logo.png" alt="Logo RS" />
      <h3>APOTEKER 2025</h3>
    </div>
    <ul class="sidebar-menu">
      <li><a href="apoteker.php">📊 Dashboard</a></li>
      <li><a href="data-resep.php">📑 Data Resep</a></li>
      <li class="active"><a href="pengambilan-obat.php">💊 Pengambilan Obat</a></li>
      <li><a href="../logout.php">🚪 Logout</a></li>
    </ul>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <header>
      <h1>💊 Pengambilan Obat</h1>
    </header>

    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Pasien</th>
            <th>Obat</th>
            <th>Jumlah</th>
            <th>Tanggal Resep</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no = 1;
          if ($q_pengambilan && mysqli_num_rows($q_pengambilan) > 0) {
            while ($row = mysqli_fetch_assoc($q_pengambilan)) {
              echo "<tr>
                      <td>".$no++."</td>
                      <td>".htmlspecialchars($row['nama_pasien'])."</td>
                      <td>".htmlspecialchars($row['nama_obat'])."</td>
                      <td>".$row['jumlah']."</td>
                      <td>".$row['tanggal']."</td>
                      <td>
                        <a href='konfirmasi-pengambilan.php?id=".$row['id_resep']."' 
                           class='btn btn-success'>Konfirmasi</a>
                      </td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='6'>Belum ada resep siap diambil</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
