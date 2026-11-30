<?php
require_once '../config/koneksi.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
wajibRole(['admin', 'petugas']);

$awal = date('Y') . '-01-01';
if (isset($_GET['awal'])) {
    $awal = $_GET['awal'];
}
$akhir = date('Y') . '-12-31';
if (isset($_GET['akhir'])) {
    $akhir = $_GET['akhir'];
}
$error = '';

if ($akhir < $awal) {
    $error = 'Tanggal akhir harus setelah tanggal mulai.';
    $per_ruangan = [];
    $per_bulan = [];
} else {
    $per_ruangan = rekapPerRuangan($conn, $awal, $akhir);
    $per_bulan = rekapPerBulan($conn, $awal, $akhir);
}

$jumlah = ['total' => 0, 'disetujui' => 0, 'menunggu' => 0, 'ditolak' => 0, 'jam' => 0];
foreach ($per_ruangan as $b) {
    foreach ($jumlah as $k => $v) {
        $jumlah[$k] += $b[$k];
    }
}
$nama_bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
               'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

$judul = 'Laporan Rekap';
$menu = 'laporan';
$root = '../';
require '../includes/header.php';
?>
<div class="judul">
  <div>
    <h1>Laporan rekap</h1>
    <p class="abu">Ringkasan reservasi ruangan berdasarkan periode dan status.</p>
  </div>
  <button type="button" class="tombol" onclick="window.print()">Cetak laporan</button>
</div>

<form method="get" action="index.php" class="kartu filter">
  <div>
    <label for="awal">Tanggal mulai</label>
    <input id="awal" type="date" name="awal" value="<?= e($awal) ?>" required>
  </div>
  <div>
    <label for="akhir">Tanggal akhir</label>
    <input id="akhir" type="date" name="akhir" value="<?= e($akhir) ?>" required>
  </div>
  <button type="submit" class="tombol utama">Tampilkan rekap</button>
</form>

<?php if (!empty($error)): ?>
  <p class="galat"><?= e($error) ?></p>
<?php endif; ?>

<section class="statistik">
  <div class="kartu"><span class="abu">Total reservasi</span><strong><?= (int)$jumlah['total'] ?></strong></div>
  <div class="kartu"><span class="abu">Disetujui</span><strong><?= (int)$jumlah['disetujui'] ?></strong></div>
  <div class="kartu"><span class="abu">Menunggu</span><strong><?= (int)$jumlah['menunggu'] ?></strong></div>
  <div class="kartu"><span class="abu">Ditolak</span><strong><?= (int)$jumlah['ditolak'] ?></strong></div>
</section>

<section class="kartu">
  <h2>Rekap per ruangan</h2>
  <div class="tabel">
    <table>
      <thead>
        <tr><th>Ruangan</th><th>Total</th><th>Disetujui</th><th>Menunggu</th><th>Ditolak</th><th>Jam disetujui</th></tr>
      </thead>
      <tbody>
      <?php foreach ($per_ruangan as $b): ?>
        <tr>
          <td><?= e($b['nama_ruangan']) ?></td>
          <td><?= (int)$b['total'] ?></td>
          <td><?= (int)$b['disetujui'] ?></td>
          <td><?= (int)$b['menunggu'] ?></td>
          <td><?= (int)$b['ditolak'] ?></td>
          <td><?= e(round($b['jam'], 1)) ?> jam</td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$per_ruangan): ?>
        <tr><td colspan="6" class="kosong">Tidak ada data pada periode ini.</td></tr>
      <?php endif; ?>
      </tbody>
      <?php if ($per_ruangan): ?>
      <tfoot>
        <tr>
          <td>Total</td>
          <td><?= (int)$jumlah['total'] ?></td>
          <td><?= (int)$jumlah['disetujui'] ?></td>
          <td><?= (int)$jumlah['menunggu'] ?></td>
          <td><?= (int)$jumlah['ditolak'] ?></td>
          <td><?= e(round($jumlah['jam'], 1)) ?> jam</td>
        </tr>
      </tfoot>
      <?php endif; ?>
    </table>
  </div>
</section>

<section class="kartu">
  <h2>Rekap per bulan</h2>
  <div class="tabel">
    <table>
      <thead>
        <tr><th>Bulan</th><th>Total</th><th>Disetujui</th><th>Menunggu</th><th>Ditolak</th></tr>
      </thead>
      <tbody>
      <?php foreach ($per_bulan as $b): ?>
        <?php [$tahun, $bulan] = explode('-', $b['bulan']); ?>
        <tr>
          <td><?= e($nama_bulan[(int)$bulan] . ' ' . $tahun) ?></td>
          <td><?= (int)$b['total'] ?></td>
          <td><?= (int)$b['disetujui'] ?></td>
          <td><?= (int)$b['menunggu'] ?></td>
          <td><?= (int)$b['ditolak'] ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$per_bulan): ?>
        <tr><td colspan="5" class="kosong">Tidak ada reservasi pada periode ini.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require '../includes/footer.php'; ?>
