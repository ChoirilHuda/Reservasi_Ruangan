<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
wajibRole(['admin', 'petugas']);

$ruangan = ambilRuangan($conn);
$admin = $_SESSION['role'] === 'admin';

$judul = 'Data Ruangan';
$menu = 'ruangan';
$root = '../';
require __DIR__ . '/../includes/header.php';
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

<section class="kartu">
  <input id="cari" type="search" placeholder="Cari nama ruangan atau lokasi">
  <div class="tabel">
    <table id="tabelRuangan">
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
            <form method="post" action="delete.php" class="inline formHapus">
              <input type="hidden" name="id" value="<?= (int)$r['id_ruangan'] ?>">
              <button type="submit" class="tombol kecil">Hapus</button>
            </form>
          </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<script>
  $('#cari').on('input', function () {
    const q = $(this).val().toLowerCase();
    $('#tabelRuangan tbody tr').each(function () {
      $(this).toggle($(this).text().toLowerCase().includes(q));
    });
  });
  $('.formHapus').on('submit', function () {
    return confirm('Yakin hapus ruangan ini?');
  });
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
