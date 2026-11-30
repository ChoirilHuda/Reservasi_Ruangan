<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
wajibRole(['admin', 'petugas']);

$ringkasan = hitungStatus($conn);
$terbaru = ambilReservasi($conn, [], 6);

$judul = 'Dashboard';
$menu = 'dashboard';
$root = '';
require __DIR__ . '/includes/header.php';
?>
<div class="judul">
  <div>
    <h1>Dashboard</h1>
    <p class="abu">Ringkasan penggunaan ruangan dan pengajuan reservasi.</p>
  </div>
  <a href="reservasi/form.php" class="tombol utama">Tambah reservasi</a>
</div>

<section class="statistik">
  <div class="kartu"><span class="abu">Total reservasi</span><strong><?= $ringkasan['total'] ?></strong></div>
  <div class="kartu"><span class="abu">Disetujui</span><strong><?= $ringkasan['disetujui'] ?></strong></div>
  <div class="kartu"><span class="abu">Menunggu</span><strong><?= $ringkasan['menunggu'] ?></strong></div>
  <div class="kartu"><span class="abu">Ditolak</span><strong><?= $ringkasan['ditolak'] ?></strong></div>
</section>

<section class="kartu">
  <h2>Reservasi terbaru</h2>
  <div class="tabel">
    <table>
      <thead>
        <tr><th>No</th><th>Pemohon</th><th>Ruangan</th><th>Tanggal</th><th>Waktu</th><th>Status</th></tr>
      </thead>
      <tbody>
      <?php foreach ($terbaru as $i => $r): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= e($r['nama_pemohon']) ?></td>
          <td><?= e($r['nama_ruangan']) ?></td>
          <td><?= e(tanggalIndo($r['tanggal'])) ?></td>
          <td><?= e(jam($r['jam_mulai'])) ?>-<?= e(jam($r['jam_selesai'])) ?></td>
          <td><?= badge($r['status']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$terbaru): ?>
        <tr><td colspan="6" class="kosong">Belum ada reservasi.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
  <p style="margin-top:16px">
    <a href="reservasi/index.php" class="tombol">Lihat semua reservasi</a>
    <a href="laporan/index.php" class="tombol">Buka laporan</a>
  </p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
