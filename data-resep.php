<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'apoteker') {
    header("Location: ../index.php");
    exit;
}

include "../koneksi.php";

// Ambil data resep, pakai LEFT JOIN supaya baris tetap muncul meski pasien/obat NULL
$query = "
    SELECT
        r.id_resep,
        COALESCE(p.nama_pasien, '-') AS nama_pasien,
        COALESCE(o.nama_obat, r.nama_obat, '-') AS nama_obat,
        r.jumlah,
        r.tanggal,
        r.keterangan
    FROM tbl_resep r
    LEFT JOIN tbl_pasien p ON r.id_pasien = p.id_pasien
    LEFT JOIN tbl_obat o ON r.id_obat = o.id_obat
    ORDER BY r.tanggal DESC
";

$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Resep - Apoteker</title>
  <link rel="stylesheet" href="apoteker-style.css">
  <style>
    /* sedikit styling tabel sementara (hapus jika sudah ada di CSS) */
    .table-container { background:#fff;padding:20px;border-radius:12px;box-shadow:0 4px 10px rgba(0,0,0,0.06); }
    table { width:100%; border-collapse:collapse; }
    th, td { padding:12px 10px; text-align:center; border-bottom:1px solid #eee; }
    thead th { background:#1cc88a; color:#fff; border-radius:8px; }
    .btn { background:#4e73df; color:#fff; padding:8px 12px; border-radius:8px; text-decoration:none; display:inline-block; }
  </style>
</head>
<body>
  <!-- Sidebar (sama seperti sebelumnya) -->
  <div class="sidebar">
    <div class="sidebar-header">
      <img src="../img/logo.png" alt="Logo RS" />
      <h3>APOTEKER 2025</h3>
    </div>
    <ul class="sidebar-menu">
      <li><a href="apoteker.php">📊 Dashboard</a></li>
      <li class="active"><a href="data-resep.php">📑 Data Resep</a></li>
      <li><a href="pengambilan-obat.php">💊 Pengambilan Obat</a></li>
      <li><a href="../logout.php">🚪 Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
    <header><h1>📑 Data Resep</h1></header>

    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Pasien</th>
            <th>Obat</th>
            <th>Jumlah</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) {
                  // safety: gunakan htmlspecialchars untuk output user-driven
                  $nama_pasien = htmlspecialchars($row['nama_pasien'] ?? '-');
                  $nama_obat   = htmlspecialchars($row['nama_obat'] ?? '-');
                  $jumlah      = (int)$row['jumlah'];
                  $tanggal     = htmlspecialchars($row['tanggal'] ?? '-');

                  // keterangan -> status (asumsi: 1 = Belum Diambil, selain itu = Sudah Diambil)
                  $status = ($row['keterangan'] == '1' || $row['keterangan'] === 1) ? "Belum Diambil" : "Sudah Diambil";

                  echo "<tr>
                          <td>{$no}</td>
                          <td>{$nama_pasien}</td>
                          <td>{$nama_obat}</td>
                          <td>{$jumlah}</td>
                          <td>{$status}</td>
                          <td>{$tanggal}</td>
                          <td><a class='btn' href='ubah-status.php?id={$row['id_resep']}'>Ubah Status</a></td>
                        </tr>";
                  $no++;
              }
          } else {
              echo "<tr><td colspan='7'>Belum ada data resep</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
