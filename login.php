<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistem Pengambilan Obat HD</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="logo">
            <img src="img/logo.png" alt="Logo" />
            <h1>PENGAMBILAN OBAT HD</h1>
        </div>

        <h2>Login</h2>
        <form method="POST" action="proses/login_proses.php">
            <div class="form-group">
                <input type="text" name="username" placeholder=" " required>
                <label>Username</label>
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder=" " required>
                <label>Password</label>
            </div>

            <div class="form-group">
                <select name="role" required>
                    <option value="">Pilih Role</option>
                    <option value="admin">Admin</option>
                    <option value="dokter">Dokter</option>
                    <option value="apoteker">Apoteker</option>
                    <option value="loket">Loket</option>
                    <option value="pasien">Pasien</option>
                </select>
                <label>Login Sebagai</label>
            </div>

            <button type="submit">Login</button>
        </form>
    </div>
    <script src="js/script.js"></script>
</body>
</html>
