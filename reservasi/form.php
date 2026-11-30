<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
wajibRole(['admin', 'petugas']);

$ruangan = ambilRuangan($conn);

$id = (int)($_GET['id'] ?? 0);
$data = [
    'id_ruangan'   => (int)($_GET['id_ruangan'] ?? 0),
    'nama_pemohon' => '',
    'instansi'     => '',
    'kegiatan'     => '',
    'tanggal'      => $_GET['tanggal'] ?? '',
    'jam_mulai'    => $_GET['jam_mulai'] ?? '',
    'jam_selesai'  => $_GET['jam_selesai'] ?? '',
];
if ($id > 0) {
    $data = ambilReservasiById($conn, $id);
    if (!$data) {
        exit('Data reservasi tidak ditemukan.');
    }
    $data['jam_mulai'] = jam($data['jam_mulai']);
    $data['jam_selesai'] = jam($data['jam_selesai']);
}

$judul = $id > 0 ? 'Edit Reservasi' : 'Tambah Reservasi';
$menu = 'reservasi';
$root = '../';
require __DIR__ . '/../includes/header.php';
?>
<div class="judul">
  <div>
    <h1><?= $id > 0 ? 'Edit reservasi' : 'Tambah reservasi' ?></h1>
    <p class="abu">Lengkapi detail kegiatan dan jadwal penggunaan ruangan.</p>
  </div>
  <a href="index.php" class="tombol">Kembali ke data</a>
</div>

<form method="post" action="save.php" class="kartu form-kecil">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="baris">
    <label>Nama pemohon
      <input name="nama_pemohon" maxlength="100" value="<?= e($data['nama_pemohon']) ?>" required>
    </label>
    <label>Instansi / unit
      <input name="instansi" maxlength="100" value="<?= e($data['instansi']) ?>" required>
    </label>
  </div>
  <label>Ruangan
    <select name="id_ruangan" required>
      <option value="">-- Pilih Ruangan --</option>
      <?php foreach ($ruangan as $r): ?>
        <?php if ($r['status'] === 'aktif'): ?>
          <option value="<?= (int)$r['id_ruangan'] ?>" <?= (int)$data['id_ruangan'] === (int)$r['id_ruangan'] ? 'selected' : '' ?>>
            <?= e($r['nama_ruangan']) ?> (<?= (int)$r['kapasitas'] ?> orang)
          </option>
        <?php endif; ?>
      <?php endforeach; ?>
    </select>
  </label>
  <label>Tanggal penggunaan
    <input type="date" name="tanggal" value="<?= e($data['tanggal']) ?>" required>
  </label>
  <div class="baris">
    <label>Jam mulai
      <input type="time" name="jam_mulai" value="<?= e($data['jam_mulai']) ?>" required>
    </label>
    <label>Jam selesai
      <input type="time" name="jam_selesai" value="<?= e($data['jam_selesai']) ?>" required>
    </label>
  </div>
  <label>Keperluan kegiatan
    <textarea name="kegiatan" rows="4" maxlength="200" required><?= e($data['kegiatan']) ?></textarea>
  </label>
  <div class="aksi-form">
    <a href="index.php" class="tombol">Batal</a>
    <button type="submit" class="tombol utama">Simpan</button>
  </div>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
