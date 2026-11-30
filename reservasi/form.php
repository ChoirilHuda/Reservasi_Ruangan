<?php
require_once '../config/koneksi.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
wajibRole(['admin', 'petugas']);

$ruangan = ambilRuangan($conn);

$id = 0;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}
$data = [
    'id_ruangan'   => 0,
    'nama_pemohon' => '',
    'instansi'     => '',
    'kegiatan'     => '',
    'tanggal'      => '',
    'jam_mulai'    => '',
    'jam_selesai'  => '',
];
if (isset($_GET['id_ruangan'])) {
    $data['id_ruangan'] = (int)$_GET['id_ruangan'];
}
if (isset($_GET['tanggal'])) {
    $data['tanggal'] = $_GET['tanggal'];
}
if (isset($_GET['jam_mulai'])) {
    $data['jam_mulai'] = $_GET['jam_mulai'];
}
if (isset($_GET['jam_selesai'])) {
    $data['jam_selesai'] = $_GET['jam_selesai'];
}
if ($id > 0) {
    $data = ambilReservasiById($conn, $id);
    if (!$data) {
        exit('Data reservasi tidak ditemukan.');
    }
    $data['jam_mulai'] = jam($data['jam_mulai']);
    $data['jam_selesai'] = jam($data['jam_selesai']);
}

$judul = 'Tambah Reservasi';
$judul_halaman = 'Tambah reservasi';
if ($id > 0) {
    $judul = 'Edit Reservasi';
    $judul_halaman = 'Edit reservasi';
}
$menu = 'reservasi';
$root = '../';
require '../includes/header.php';
?>
<div class="judul">
  <div>
    <h1><?= $judul_halaman ?></h1>
    <p class="abu">Lengkapi detail kegiatan dan jadwal penggunaan ruangan.</p>
  </div>
  <a href="index.php" class="tombol">Kembali ke data</a>
</div>

<table style="width:auto">
<tr>
<td style="border:0;padding:0;vertical-align:top;width:720px">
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
          <?php
          $terpilih = '';
          if ((int)$data['id_ruangan'] === (int)$r['id_ruangan']) {
              $terpilih = 'selected';
          }
          ?>
          <option value="<?= (int)$r['id_ruangan'] ?>" <?= $terpilih ?>>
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
</td>
<td style="border:0;padding:0;vertical-align:top;width:320px;padding-left:20px">
<?php if ($id > 0): ?>
  <div class="kartu" style="background:#ebebeb">
    <h2>Pengajuan RSV-<?= str_pad((string)$id, 3, '0', STR_PAD_LEFT) ?></h2>
    <h3>Status saat ini: <?= e(ucfirst($data['status'])) ?></h3>
    <p class="abu">
      Pemohon: <?= e($data['nama_pemohon']) ?><br>
      <?php
      $nama_ruang = '';
      foreach ($ruangan as $r) {
          if ((int)$r['id_ruangan'] === (int)$data['id_ruangan']) {
              $nama_ruang = $r['nama_ruangan'];
          }
      }
      ?>
      Ruangan: <?= e($nama_ruang) ?><br>
      Tanggal: <?= e(tanggalIndo($data['tanggal'])) ?><br>
      Waktu: <?= e(str_replace(':', '.', $data['jam_mulai'])) ?>–<?= e(str_replace(':', '.', $data['jam_selesai'])) ?>
    </p>
    <p class="abu" style="margin-top:36px">Pastikan perubahan jadwal sudah dikoordinasikan dengan pengelola.</p>
  </div>
  <div class="kartu" style="background:#ebebeb">
    <h2>Persetujuan pengajuan</h2>
    <h3>Tindakan admin</h3>
    <p class="abu">Setujui atau tolak pengajuan yang masih menunggu peninjauan.</p>
    <div class="aksi-form">
      <?php foreach (['disetujui' => ['Setujui', 'utama'], 'ditolak' => ['Tolak', '']] as $nilai => $info): ?>
        <form method="post" action="status.php">
          <input type="hidden" name="id" value="<?= $id ?>">
          <input type="hidden" name="status" value="<?= $nilai ?>">
          <button type="submit" class="tombol <?= $info[1] ?>"><?= $info[0] ?></button>
        </form>
      <?php endforeach; ?>
    </div>
  </div>
<?php else: ?>
  <div class="kartu" style="background:#ebebeb">
    <h2>Catatan pengisian</h2>
    <h3>Langkah</h3>
    <ol style="margin:0;padding-left:18px">
      <li>Isi nama pemohon dan instansi.</li>
      <li>Pilih ruangan, tanggal, dan jam penggunaan.</li>
      <li>Tulis keperluan kegiatan lalu simpan.</li>
    </ol>
    <p class="abu" style="margin-top:36px">Pengajuan baru berstatus Menunggu sampai disetujui atau ditolak.</p>
  </div>
<?php endif; ?>
</td>
</tr>
</table>
<?php require '../includes/footer.php'; ?>
