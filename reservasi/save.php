<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

wajibRole(['admin', 'petugas']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

$id          = (int)($_POST['id'] ?? 0);
$id_ruangan  = (int)($_POST['id_ruangan'] ?? 0);
$pemohon     = trim($_POST['nama_pemohon'] ?? '');
$instansi    = trim($_POST['instansi'] ?? '');
$kegiatan    = trim($_POST['kegiatan'] ?? '');
$tanggal     = $_POST['tanggal'] ?? '';
$jam_mulai   = substr($_POST['jam_mulai'] ?? '', 0, 5);
$jam_selesai = substr($_POST['jam_selesai'] ?? '', 0, 5);

if ($pemohon === '' || mb_strlen($pemohon) > 100) {
    exit('Nama pemohon wajib diisi dan maksimal 100 karakter.');
}
if ($instansi === '' || mb_strlen($instansi) > 100) {
    exit('Instansi wajib diisi dan maksimal 100 karakter.');
}
if ($kegiatan === '' || mb_strlen($kegiatan) > 200) {
    exit('Kegiatan wajib diisi dan maksimal 200 karakter.');
}

$ruangan = $id_ruangan > 0 ? ambilRuanganById($conn, $id_ruangan) : null;
if (!$ruangan || $ruangan['status'] !== 'aktif') {
    exit('Ruangan wajib dipilih dan harus aktif.');
}

$cek_tanggal = DateTime::createFromFormat('Y-m-d', $tanggal);
if (!$cek_tanggal || $cek_tanggal->format('Y-m-d') !== $tanggal) {
    exit('Tanggal tidak valid.');
}

if (!preg_match('/^\d{2}:\d{2}$/', $jam_mulai) || !preg_match('/^\d{2}:\d{2}$/', $jam_selesai) || $jam_selesai <= $jam_mulai) {
    exit('Jam selesai harus setelah jam mulai.');
}

if (cekJadwalBentrok($conn, $id_ruangan, $tanggal, $jam_mulai, $jam_selesai, $id)) {
    exit('Ruangan tidak tersedia/sudah dipesan pada tanggal dan jam tersebut.');
}

$data = [
    'id_ruangan'   => $id_ruangan,
    'nama_pemohon' => $pemohon,
    'instansi'     => $instansi,
    'kegiatan'     => $kegiatan,
    'tanggal'      => $tanggal,
    'jam_mulai'    => $jam_mulai,
    'jam_selesai'  => $jam_selesai,
];

try {
    if ($id > 0) {
        ubahReservasi($conn, $id, $data);
    } else {
        simpanReservasi($conn, $data);
    }
    header('Location: index.php?pesan=tersimpan');
    exit;
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Data belum berhasil disimpan.');
}
