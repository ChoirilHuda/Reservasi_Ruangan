<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
wajibRole(['admin', 'petugas']);

$tanggal    = $_GET['tanggal'] ?? date('Y-m-d');
$jam_mulai  = $_GET['jam_mulai'] ?? '08:00';
$jam_selesai = $_GET['jam_selesai'] ?? '10:00';
$ruangan_kosong = [];
$error = '';

if ($tanggal !== '' && $jam_mulai !== '' && $jam_selesai !== '') {
    if ($jam_selesai <= $jam_mulai) {
        $error = 'Jam selesai harus setelah jam mulai.';
    } else {
        $ruangan_kosong = ambilRuanganKosong($conn, $tanggal, $jam_mulai, $jam_selesai);
    }
}

$judul = 'Pilihan Ruangan';
$menu = 'pilihan';
$root = '../';
require __DIR__ . '/../includes/header.php';
?>
<div class="judul">
  <div>
    <h1>Pilihan ruangan</h1>
    <p class="abu">Cari ruangan yang masih kosong pada tanggal dan jam kegiatan.</p>
  </div>
</div>

<form method="get" action="pilihan.php" class="kartu filter">
  <div>
    <label for="tanggal">Tanggal</label>
    <input id="tanggal" type="date" name="tanggal" value="<?= e($tanggal) ?>" required>
  </div>
  <div>
    <label for="jam_mulai">Jam mulai</label>
    <input id="jam_mulai" type="time" name="jam_mulai" value="<?= e($jam_mulai) ?>" required>
  </div>
  <div>
    <label for="jam_selesai">Jam selesai</label>
    <input id="jam_selesai" type="time" name="jam_selesai" value="<?= e($jam_selesai) ?>" required>
  </div>
  <button type="submit" class="tombol utama">Cek ketersediaan</button>
</form>

<?php if (!empty($error)): ?>
  <p class="galat"><?= e($error) ?></p>
<?php endif; ?>

<section class="kartu">
  <h2>Ruangan kosong (<?= e(tanggalIndo($tanggal)) ?>, <?= e($jam_mulai) ?>-<?= e($jam_selesai) ?>)</h2>
  <div class="tabel">
    <table>
      <thead>
        <tr><th>Nama ruangan</th><th>Lokasi</th><th>Kapasitas</th><th>Aksi</th></tr>
      </thead>
      <tbody>
      <?php if (empty($ruangan_kosong)): ?>
        <tr><td colspan="4" class="kosong">Tidak ada ruangan kosong pada waktu tersebut.</td></tr>
      <?php else: ?>
        <?php foreach ($ruangan_kosong as $r): ?>
          <tr>
            <td><?= e($r['nama_ruangan']) ?></td>
            <td><?= e($r['lokasi']) ?></td>
            <td><?= (int)$r['kapasitas'] ?> orang</td>
            <td>
              <a href="../reservasi/form.php?id_ruangan=<?= (int)$r['id_ruangan'] ?>&tanggal=<?= urlencode($tanggal) ?>&jam_mulai=<?= urlencode($jam_mulai) ?>&jam_selesai=<?= urlencode($jam_selesai) ?>" class="tombol kecil">Buat reservasi</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
