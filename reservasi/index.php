<?php
require_once '../config/koneksi.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
wajibRole(['admin', 'petugas']);

$filter = [
    'cari'       => '',
    'id_ruangan' => 0,
    'status'     => '',
    'tanggal'    => '',
];
if (isset($_GET['cari'])) {
    $filter['cari'] = trim($_GET['cari']);
}
if (isset($_GET['id_ruangan'])) {
    $filter['id_ruangan'] = (int)$_GET['id_ruangan'];
}
if (isset($_GET['status'])) {
    $filter['status'] = $_GET['status'];
}
if (isset($_GET['tanggal'])) {
    $filter['tanggal'] = $_GET['tanggal'];
}
$reservasi = ambilReservasi($conn, $filter);
$ruangan = ambilRuangan($conn);
$daftar_status = [
    'menunggu'  => 'Menunggu',
    'disetujui' => 'Disetujui',
    'ditolak'   => 'Ditolak',
];

$judul = 'Data Reservasi';
$menu = 'reservasi';
$root = '../';
require '../includes/header.php';
?>
<div class="judul">
  <div>
    <h1>Data reservasi</h1>
    <p class="abu">Cari pengajuan, ubah status, ubah data, dan hapus data reservasi.</p>
  </div>
  <a href="form.php" class="tombol utama">Tambah reservasi</a>
</div>

<form method="get" class="kartu filter">
  <div>
    <label for="cari">Nama pemohon</label>
    <input id="cari" name="cari" value="<?= e($filter['cari']) ?>" placeholder="Cari nama pemohon">
  </div>
  <div>
    <label for="id_ruangan">Ruangan</label>
    <select id="id_ruangan" name="id_ruangan">
      <option value="0">Semua ruangan</option>
      <?php foreach ($ruangan as $r): ?>
        <?php
        $terpilih = '';
        if ($filter['id_ruangan'] === (int)$r['id_ruangan']) {
            $terpilih = 'selected';
        }
        ?>
        <option value="<?= (int)$r['id_ruangan'] ?>" <?= $terpilih ?>><?= e($r['nama_ruangan']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label for="status">Status</label>
    <select id="status" name="status">
      <option value="">Semua status</option>
      <?php foreach ($daftar_status as $nilai_status => $teks_status): ?>
        <?php
        $terpilih = '';
        if ($filter['status'] === $nilai_status) {
            $terpilih = 'selected';
        }
        ?>
        <option value="<?= $nilai_status ?>" <?= $terpilih ?>><?= $teks_status ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label for="tanggal">Tanggal</label>
    <input id="tanggal" type="date" name="tanggal" value="<?= e($filter['tanggal']) ?>">
  </div>
  <button type="submit" class="tombol utama">Cari</button>
</form>

<section class="kartu">
  <h2>Daftar reservasi</h2>
  <div class="tabel">
    <table>
      <thead>
        <tr><th>No</th><th>Pemohon</th><th>Kegiatan</th><th>Ruangan</th><th>Tanggal</th><th>Waktu</th><th>Status</th><th>Aksi</th></tr>
      </thead>
      <tbody>
      <?php foreach ($reservasi as $i => $r): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?= e($r['nama_pemohon']) ?><br><small class="abu"><?= e($r['instansi']) ?></small></td>
          <td><?= e($r['kegiatan']) ?></td>
          <td><?= e($r['nama_ruangan']) ?></td>
          <td><?= e(tanggalIndo($r['tanggal'])) ?></td>
          <td><?= e(jam($r['jam_mulai'])) ?>-<?= e(jam($r['jam_selesai'])) ?></td>
          <td><?= badge($r['status']) ?></td>
          <td class="aksi">
            <?php if ($r['status'] === 'menunggu'): ?>
              <?php foreach (['disetujui' => 'Setujui', 'ditolak' => 'Tolak'] as $nilai => $teks): ?>
                <form method="post" action="status.php" class="inline">
                  <input type="hidden" name="id" value="<?= (int)$r['id_reservasi'] ?>">
                  <input type="hidden" name="status" value="<?= $nilai ?>">
                  <button type="submit" class="tombol kecil"><?= $teks ?></button>
                </form>
              <?php endforeach; ?>
            <?php endif; ?>
            <a href="form.php?id=<?= (int)$r['id_reservasi'] ?>" class="tombol kecil">Edit</a>
            <form method="post" action="delete.php" class="inline" onsubmit="return confirm('Yakin hapus reservasi ini?');">
              <input type="hidden" name="id" value="<?= (int)$r['id_reservasi'] ?>">
              <button type="submit" class="tombol kecil">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$reservasi): ?>
        <tr><td colspan="8" class="kosong">Data reservasi tidak ditemukan.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require '../includes/footer.php'; ?>
