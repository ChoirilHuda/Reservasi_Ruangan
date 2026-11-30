<?php
session_name('reservasi_sesi');
session_start();
require_once __DIR__ . '/config/database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
      "SELECT u.id, u.nama, u.password_hash, r.nama AS role
       FROM users u JOIN roles r ON r.id = u.role_id
       WHERE u.username = ? AND u.aktif = 1"
    );
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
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
        <?php if (!empty($error)): ?>
          <p class="galat"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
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
