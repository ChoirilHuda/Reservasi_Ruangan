<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
wajibRole(['admin']);

$id = (int)($_GET['id'] ?? 0);
$ruangan = ['nama_ruangan' => '', 'lokasi' => '', 'kapasitas' => '', 'status' => 'aktif'];
if ($id > 0) {
    $ruangan = ambilRuanganById($conn, $id);
    if (!$ruangan) {
        exit('Data ruangan tidak ditemukan.');
    }
}

$judul = $id > 0 ? 'Edit Ruangan' : 'Tambah Ruangan';
$menu = 'ruangan';
$root = '../';
require __DIR__ . '/../includes/header.php';
?>
<div class="judul">
  <div>
    <h1><?= $id > 0 ? 'Edit ruangan' : 'Tambah ruangan' ?></h1>
    <p class="abu">Lengkapi data ruangan yang dapat dipesan.</p>
  </div>
  <a href="index.php" class="tombol">Kembali ke data</a>
</div>

<form method="post" action="save.php" class="kartu form-kecil">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="baris">
    <label>Nama ruangan
      <input name="nama_ruangan" maxlength="100" value="<?= e($ruangan['nama_ruangan']) ?>" required>
    </label>
    <label>Lokasi
      <input name="lokasi" maxlength="100" value="<?= e($ruangan['lokasi']) ?>" placeholder="Contoh: Gedung A Lantai 1" required>
    </label>
  </div>
  <div class="baris">
    <label>Kapasitas
      <input type="number" name="kapasitas" min="1" value="<?= e($ruangan['kapasitas']) ?>" required>
    </label>
    <label>Status
      <select name="status">
        <option value="aktif" <?= $ruangan['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="nonaktif" <?= $ruangan['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
      </select>
    </label>
  </div>
  <div class="aksi-form">
    <a href="index.php" class="tombol">Batal</a>
    <button type="submit" class="tombol utama">Simpan</button>
  </div>
</form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
