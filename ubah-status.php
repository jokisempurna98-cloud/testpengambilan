<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'apoteker') {
    header("Location: ../index.php");
    exit;
}

include "../koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: data-resep.php");
    exit;
}

$id_resep = (int) $_GET['id'];

// Ambil data resep join pasien & obat
$sql = "SELECT r.*, p.nama_pasien, o.nama_obat, o.stok 
        FROM tbl_resep r
        JOIN tbl_pasien p ON r.id_pasien = p.id_pasien
        JOIN tbl_obat o ON r.id_obat = o.id_obat
        WHERE r.id_resep = $id_resep";
$q = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "Data resep tidak ditemukan.";
    exit;
}

// Jika tombol konfirmasi ditekan
if (isset($_POST['konfirmasi'])) {
    $id_obat  = $data['id_obat'];
    $jumlah   = $data['jumlah'];

    // Kurangi stok obat
    $update_stok = mysqli_query($conn, 
        "UPDATE tbl_obat SET stok = stok - $jumlah WHERE id_obat = $id_obat AND stok >= $jumlah"
    );

    if ($update_stok) {
        // Update status resep jadi Sudah Diambil
        $update_resep = mysqli_query($conn, 
            "UPDATE tbl_resep SET keterangan = '0' WHERE id_resep = $id_resep"
        );

        if ($update_resep) {
            header("Location: data-resep.php?msg=sukses");
            exit;
        } else {
            $error = "Gagal update status resep!";
        }
    } else {
        $error = "Stok obat tidak mencukupi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ubah Status Resep</title>
  <link rel="stylesheet" href="apoteker-style.css">
</head>
<body>
  <div class="main-content">
    <h1>Ubah Status Resep</h1>

    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <div class="table-container">
      <table>
        <tr><th>Pasien</th><td><?= htmlspecialchars($data['nama_pasien']); ?></td></tr>
        <tr><th>Obat</th><td><?= htmlspecialchars($data['nama_obat']); ?></td></tr>
        <tr><th>Jumlah</th><td><?= $data['jumlah']; ?></td></tr>
        <tr><th>Stok Tersedia</th><td><?= $data['stok']; ?></td></tr>
        <tr><th>Status</th><td><?= ($data['keterangan'] == '1') ? "Belum Diambil" : "Sudah Diambil"; ?></td></tr>
        <tr><th>Tanggal</th><td><?= $data['tanggal']; ?></td></tr>
      </table>
    </div>

    <?php if ($data['keterangan'] == '1') : ?>
      <form method="post">
        <button type="submit" name="konfirmasi" class="btn btn-primary">
          ✅ Konfirmasi Obat Sudah Diambil
        </button>
      </form>
    <?php else : ?>
      <p><strong>✔️ Obat sudah diambil pasien.</strong></p>
    <?php endif; ?>

    <br>
    <a href="data-resep.php" class="btn">⬅️ Kembali</a>
  </div>
</body>
</html>
