<?php
session_name('reservasi_sesi');
session_start();
require_once 'config/koneksi.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = '';
    if (isset($_POST['username'])) {
        $username = trim($_POST['username']);
    }
    $password = '';
    if (isset($_POST['password'])) {
        $password = $_POST['password'];
    }

    $username_aman = mysqli_real_escape_string($conn, $username);
    $sql = "SELECT u.id, u.nama, u.password_hash, r.nama AS role
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE u.username = '$username_aman' AND u.aktif = 1";
    $hasil = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($hasil);

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        header('Location: index.php');
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="login">
    <section class="info">
      <strong>RESERVASI RUANG</strong>
      <div>
        <h1>Satu tempat untuk setiap agenda.</h1>
        <p class="abu">Kelola pemakaian ruangan, ajukan reservasi, dan pantau seluruh agenda dalam satu sistem.</p>
        <ul>
          <li>Temukan ruangan yang sesuai</li>
          <li>Ajukan jadwal reservasi</li>
          <li>Pantau status dan rekap</li>
        </ul>
      </div>
      <small class="abu">Sistem Informasi Reservasi Ruangan Kampus</small>
    </section>
    <section class="masuk">
      <form method="post" action="login.php">
        <p class="abu">Selamat datang</p>
        <h2>Masuk ke akun Anda</h2>
        <?php if ($error !== ''): ?>
          <p class="galat"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <label>Username
          <input name="username" placeholder="Masukkan username" required>
        </label>
        <label>Password
          <input type="password" name="password" placeholder="Masukkan password" required>
        </label>
        <button type="submit" class="tombol utama">Masuk</button>
      </form>
    </section>
  </div>
</body>
</html>
