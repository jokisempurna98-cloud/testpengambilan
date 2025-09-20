<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pengambilan_obat";

// Buat koneksi utama
$conn = mysqli_connect($host, $user, $pass, $db);

// Alias koneksi, jadi bisa pakai $koneksi juga
$koneksi = $conn;

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
