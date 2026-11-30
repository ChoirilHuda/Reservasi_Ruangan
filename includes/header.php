<?php
$daftar_pesan = [
    'tersimpan' => 'Data berhasil disimpan.',
    'terhapus'  => 'Data berhasil dihapus.',
    'status'    => 'Status reservasi berhasil diubah.',
];
$menu_list = [
    'dashboard' => ['index.php', 'Dashboard'],
    'pilihan'   => ['ruangan/pilihan.php', 'Pilihan ruangan'],
    'ruangan'   => ['ruangan/index.php', 'Data ruangan'],
    'reservasi' => ['reservasi/index.php', 'Data reservasi'],
    'laporan'   => ['laporan/index.php', 'Laporan rekap'],
];

$kunci_pesan = '';
if (isset($_GET['pesan'])) {
    $kunci_pesan = $_GET['pesan'];
}

$role_label = [
    'admin'   => 'Admin',
    'petugas' => 'Petugas',
];
$nama_role = $_SESSION['role'];
if (isset($role_label[$nama_role])) {
    $nama_role = $role_label[$nama_role];
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul) ?></title>
  <link rel="stylesheet" href="<?= $root ?>css/style.css">
</head>
<body>
  <header class="topbar">
    <div class="brand">RESERVASI RUANG</div>
    <div class="user"><strong><?= e($_SESSION['nama']) ?></strong><span><?= e($nama_role) ?></span></div>
  </header>
  <div class="app">
    <aside class="sidebar">
      <nav>
        <p class="label">Menu utama</p>
        <?php foreach ($menu_list as $kunci => $item): ?>
          <?php
          $kelas = 'menu';
          if ($kunci === $menu) {
              $kelas = 'menu aktif';
          }
          ?>
          <a href="<?= $root . $item[0] ?>" class="<?= $kelas ?>"><?= e($item[1]) ?></a>
        <?php endforeach; ?>
        <p class="label">Aksi cepat</p>
        <a href="<?= $root ?>reservasi/form.php" class="menu">Tambah reservasi</a>
      </nav>
      <a href="<?= $root ?>logout.php" class="tombol keluar">Keluar</a>
    </aside>
    <main class="konten">
      <?php if (isset($daftar_pesan[$kunci_pesan])): ?>
        <div class="pesan"><?= e($daftar_pesan[$kunci_pesan]) ?></div>
      <?php endif; ?>
