<?php
session_start();
include __DIR__ . "/../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];
    $role     = mysqli_real_escape_string($koneksi, $_POST['role']);

    // Ambil user berdasarkan username
    $query  = "SELECT * FROM tbl_user WHERE username='$username' LIMIT 1";
    $result = mysqli_query($koneksi, $query);

    if (!$result) {
        die("Query Error: " . mysqli_error($koneksi));
    }

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Cek password
        if (password_verify($password, $user['password'])) {

            // Cek role
            if ($user['role'] === $role) {
                session_regenerate_id(true); // keamanan tambahan

                $_SESSION['id']       = $user['id_user'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = $user['role'];

                // Arahkan sesuai role
                switch ($user['role']) {
                    case 'admin':
                        header("Location: ../dashboard/admin.php");
                        break;
                    case 'dokter':
                        header("Location: ../dokter/index.php");
                        break;
                    case 'loket':
                        header("Location: ../dashboard/loket.php");
                        break;
                    case 'pasien':
                        header("Location: ../pasien/pasien.php");
                        break;
                    case 'apoteker':
                        header("Location: ../apoteker/apoteker.php");
                        break;
                    default:
                        echo "❌ Role tidak dikenali!";
                }
                exit;
            } else {
                echo "❌ Role tidak sesuai!";
                exit;
            }

        } else {
            echo "❌ Password salah!";
            exit;
        }
    } else {
        echo "❌ Username tidak ditemukan!";
        exit;
    }
} else {
    echo "Akses tidak valid!";
    exit;
}
