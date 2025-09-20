<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

// Cek apakah ada ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Pastikan data ada
    $cek = mysqli_query($conn, "SELECT * FROM tbl_obat WHERE id_obat = $id");
    if (mysqli_num_rows($cek) > 0) {
        // Hapus data
        $delete = mysqli_query($conn, "DELETE FROM tbl_obat WHERE id_obat = $id");

        if ($delete) {
            echo "<script>alert('Data obat berhasil dihapus!'); window.location='data-obat.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data obat: " . mysqli_error($conn) . "'); window.location='data-obat.php';</script>";
        }
    } else {
        echo "<script>alert('Data obat tidak ditemukan!'); window.location='data-obat.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak valid!'); window.location='data-obat.php';</script>";
}
?>
