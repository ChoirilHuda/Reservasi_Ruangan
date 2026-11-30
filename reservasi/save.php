<?php
require_once '../config/koneksi.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

wajibRole(['admin', 'petugas']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Metode tidak diizinkan.');
}

$id          = 0;
$id_ruangan  = 0;
$pemohon     = '';
$instansi    = '';
$kegiatan    = '';
$tanggal     = '';
$jam_mulai   = '';
$jam_selesai = '';

if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
}
if (isset($_POST['id_ruangan'])) {
    $id_ruangan = (int)$_POST['id_ruangan'];
}
if (isset($_POST['nama_pemohon'])) {
    $pemohon = trim($_POST['nama_pemohon']);
}
if (isset($_POST['instansi'])) {
    $instansi = trim($_POST['instansi']);
}
if (isset($_POST['kegiatan'])) {
    $kegiatan = trim($_POST['kegiatan']);
}
if (isset($_POST['tanggal'])) {
    $tanggal = $_POST['tanggal'];
}
if (isset($_POST['jam_mulai'])) {
    $jam_mulai = substr($_POST['jam_mulai'], 0, 5);
}
if (isset($_POST['jam_selesai'])) {
    $jam_selesai = substr($_POST['jam_selesai'], 0, 5);
}

if ($pemohon === '' || strlen($pemohon) > 100) {
    exit('Nama pemohon wajib diisi dan maksimal 100 karakter.');
}
if ($instansi === '' || strlen($instansi) > 100) {
    exit('Instansi wajib diisi dan maksimal 100 karakter.');
}
if ($kegiatan === '' || strlen($kegiatan) > 200) {
    exit('Kegiatan wajib diisi dan maksimal 200 karakter.');
}

$ruangan = null;
if ($id_ruangan > 0) {
    $ruangan = ambilRuanganById($conn, $id_ruangan);
}
if (!$ruangan || $ruangan['status'] !== 'aktif') {
    exit('Ruangan wajib dipilih dan harus aktif.');
}

if ($tanggal === '' || strtotime($tanggal) === false) {
    exit('Tanggal tidak valid.');
}

if ($jam_mulai === '' || $jam_selesai === '' || $jam_selesai <= $jam_mulai) {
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

if ($id > 0) {
    $berhasil = ubahReservasi($conn, $id, $data);
} else {
    $berhasil = simpanReservasi($conn, $data);
}

if ($berhasil) {
    header('Location: index.php?pesan=tersimpan');
    exit;
} else {
    echo 'Data gagal disimpan: ' . mysqli_error($conn);
}
