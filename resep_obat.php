<?php
session_start();
include '../koneksi.php';

// Cek role dokter
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'dokter') {
    header("Location: ../index.php");
    exit;
}

// Ambil id_dokter dari session bila tersedia (sesuaikan dengan session-mu)
$id_dokter = $_SESSION['id_user'] ?? ($_SESSION['id_dokter'] ?? null);

// Proses tambah resep
if (isset($_POST['tambah'])) {
    $id_pasien  = (int)$_POST['id_pasien'];
    $id_obat    = (int)$_POST['id_obat'];
    $jumlah     = (int)$_POST['jumlah'];
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $tanggal    = date("Y-m-d");

    if ($id_dokter === null) {
        // Jika kolom id_dokter boleh NULL / default, pakai query tanpa kolom itu
        $sql = "INSERT INTO tbl_resep (id_pasien, id_obat, jumlah, tanggal, keterangan)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "iiiss", $id_pasien, $id_obat, $jumlah, $tanggal, $keterangan);
    } else {
        $sql = "INSERT INTO tbl_resep (id_dokter, id_pasien, id_obat, jumlah, tanggal, keterangan)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "iiiiss", $id_dokter, $id_pasien, $id_obat, $jumlah, $tanggal, $keterangan);
    }

    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal simpan resep: " . mysqli_error($conn));
    }
    header("Location: resep_obat.php?ok=1");
    exit;
}

// Data untuk dropdown
$pasien = mysqli_query($conn, "SELECT id_pasien, nama_pasien FROM tbl_pasien ORDER BY nama_pasien");
$obat   = mysqli_query($conn, "SELECT id_obat, nama_obat FROM tbl_obat ORDER BY nama_obat");

// Ambil data resep (join ke pasien & obat)
$sql_list = "
SELECT r.id_resep, p.nama_pasien, o.nama_obat, r.jumlah, r.keterangan, r.tanggal
FROM tbl_resep r
JOIN tbl_pasien p ON r.id_pasien = p.id_pasien
LEFT JOIN tbl_obat o ON r.id_obat = o.id_obat
ORDER BY r.tanggal DESC
";
$result = mysqli_query($conn, $sql_list);
if ($result === false) {
    // Tampilkan pesan error SQL agar gampang debug
    $list_error = mysqli_error($conn);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Obat</title>
    <link rel="stylesheet" href="dokter-style.css">
</head>
<body>
<div class="container">
    <h1 class="title">Manajemen Resep Obat 💊</h1>

    <!-- Form Tambah Resep -->
    <div class="card">
        <h2>Tambah Resep Baru</h2>
        <form method="POST" class="form">
            <label>Pasien</label>
            <select name="id_pasien" required>
                <option value="">-- Pilih Pasien --</option>
                <?php if ($pasien && mysqli_num_rows($pasien)): while ($row = mysqli_fetch_assoc($pasien)) { ?>
                    <option value="<?= $row['id_pasien']; ?>"><?= htmlspecialchars($row['nama_pasien']); ?></option>
                <?php } endif; ?>
            </select>

            <label>Obat</label>
            <select name="id_obat" required>
                <option value="">-- Pilih Obat --</option>
                <?php if ($obat && mysqli_num_rows($obat)): while ($o = mysqli_fetch_assoc($obat)) { ?>
                    <option value="<?= $o['id_obat']; ?>"><?= htmlspecialchars($o['nama_obat']); ?></option>
                <?php } endif; ?>
            </select>

            <label>Jumlah</label>
            <input type="number" name="jumlah" min="1" placeholder="Contoh: 10" required>

            <label>Keterangan</label>
            <textarea name="keterangan" placeholder="Aturan pakai/dosis, catatan lain..."></textarea>

            <button type="submit" name="tambah" class="btn">Tambah Resep</button>
        </form>
    </div>

    <!-- Tabel Resep -->
    <div class="card">
        <h2>Data Resep</h2>

        <?php if (isset($list_error)) { ?>
            <div style="background:#ffeaea;color:#b10000;padding:8px;border-radius:8px;margin-bottom:10px">
                Error SQL: <?= htmlspecialchars($list_error); ?>
            </div>
        <?php } ?>

        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Pasien</th>
                <th>Nama Obat</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Tanggal</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($result && mysqli_num_rows($result) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $row['id_resep']; ?></td>
                        <td><?= htmlspecialchars($row['nama_pasien']); ?></td>
                        <td><?= htmlspecialchars($row['nama_obat'] ?? '-'); ?></td>
                        <td><?= (int)$row['jumlah']; ?></td>
                        <td><?= htmlspecialchars($row['keterangan']); ?></td>
                        <td><?= htmlspecialchars($row['tanggal']); ?></td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr><td colspan="6" style="text-align:center">Belum ada data.</td></tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="dokter.js"></script>
</body>
</html>
