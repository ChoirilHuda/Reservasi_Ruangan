<?php
require_once '../config/koneksi.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
wajibRole(['admin', 'petugas']);

$cari = '';
if (isset($_GET['cari'])) {
    $cari = trim($_GET['cari']);
}
$ruangan = ambilRuangan($conn, $cari);
$admin = $_SESSION['role'] === 'admin';
$jumlah_kolom = 5;
if ($admin) {
    $jumlah_kolom = 6;
}

$judul = 'Data Ruangan';
$menu = 'ruangan';
$root = '../';
require '../includes/header.php';
?>
<div class="judul">
  <div>
    <h1>Data ruangan</h1>
    <p class="abu">Daftar ruangan yang dapat dipesan.</p>
  </div>
  <?php if ($admin): ?>
    <a href="form.php" class="tombol utama">Tambah ruangan</a>
  <?php endif; ?>
</div>

<form method="get" class="kartu filter">
  <div>
    <label for="cari">Nama ruangan atau lokasi</label>
    <input id="cari" name="cari" value="<?= e($cari) ?>" placeholder="Cari nama ruangan atau lokasi">
  </div>
  <button type="submit" class="tombol utama">Cari</button>
</form>

<section class="kartu">
  <h2>Daftar ruangan</h2>
  <div class="tabel">
    <table>
      <thead>
        <tr><th>No</th><th>Nama ruangan</th><th>Lokasi</th><th>Kapasitas</th><th>Status</th><?php if ($admin): ?><th>Aksi</th><?php endif; ?></tr>
      </thead>
      <tbody>
      <?php foreach ($ruangan as $i => $r): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= e($r['nama_ruangan']) ?></td>
          <td><?= e($r['lokasi']) ?></td>
          <td><?= (int)$r['kapasitas'] ?> orang</td>
          <td><?= badge($r['status']) ?></td>
          <?php if ($admin): ?>
          <td class="aksi">
            <a href="form.php?id=<?= (int)$r['id_ruangan'] ?>" class="tombol kecil">Edit</a>
            <form method="post" action="delete.php" class="inline" onsubmit="return confirm('Yakin hapus ruangan ini?');">
              <input type="hidden" name="id" value="<?= (int)$r['id_ruangan'] ?>">
              <button type="submit" class="tombol kecil">Hapus</button>
            </form>
          </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      <?php if (!$ruangan): ?>
        <tr><td colspan="<?= $jumlah_kolom ?>" class="kosong">Data ruangan tidak ditemukan.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require '../includes/footer.php'; ?>
