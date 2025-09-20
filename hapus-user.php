<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include "../koneksi.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // amankan input angka

    $query = "DELETE FROM tbl_user WHERE id_user = $id";
    if (mysqli_query($conn, $query)) {
        header("Location: data-user.php?success=User berhasil dihapus");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: data-user.php?error=ID tidak ditemukan");
    exit;
}
?>
