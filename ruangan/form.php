<?php
require_once '../config/koneksi.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
wajibRole(['admin']);

$id = 0;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}
$ruangan = ['nama_ruangan' => '', 'lokasi' => '', 'kapasitas' => '', 'status' => 'aktif'];
if ($id > 0) {
    $ruangan = ambilRuanganById($conn, $id);
    if (!$ruangan) {
        exit('Data ruangan tidak ditemukan.');
    }
}

$judul = 'Tambah Ruangan';
$judul_halaman = 'Tambah ruangan';
if ($id > 0) {
    $judul = 'Edit Ruangan';
    $judul_halaman = 'Edit ruangan';
}
$menu = 'ruangan';
$root = '../';
require '../includes/header.php';
?>
<div class="judul">
  <div>
    <h1><?= $judul_halaman ?></h1>
    <p class="abu">Lengkapi data ruangan yang dapat dipesan.</p>
  </div>
  <a href="index.php" class="tombol">Kembali ke data</a>
</div>

<table style="width:auto">
<tr>
<td style="border:0;padding:0;vertical-align:top;width:720px">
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
      <?php
      $pilih_aktif = '';
      $pilih_nonaktif = '';
      if ($ruangan['status'] === 'aktif') {
          $pilih_aktif = 'selected';
      } else {
          $pilih_nonaktif = 'selected';
      }
      ?>
      <select name="status">
        <option value="aktif" <?= $pilih_aktif ?>>Aktif</option>
        <option value="nonaktif" <?= $pilih_nonaktif ?>>Nonaktif</option>
      </select>
    </label>
  </div>
  <div class="aksi-form">
    <a href="index.php" class="tombol">Batal</a>
    <button type="submit" class="tombol utama">Simpan</button>
  </div>
</form>
</td>
<td style="border:0;padding:0;vertical-align:top;width:320px;padding-left:20px">
  <div class="kartu" style="background:#ebebeb">
    <h2>Catatan pengisian</h2>
    <h3>Langkah</h3>
    <ol style="margin:0;padding-left:18px">
      <li>Isi nama dan lokasi ruangan.</li>
      <li>Tentukan kapasitas maksimum.</li>
      <li>Pilih status Aktif agar ruangan dapat dipilih.</li>
    </ol>
    <p class="abu" style="margin-top:36px">Ruangan berstatus Nonaktif tidak tampil di Pilihan ruangan.</p>
  </div>
</td>
</tr>
</table>
<?php require '../includes/footer.php'; ?>
