<?php
require_once '../config/koneksi.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

wajibRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Metode tidak diizinkan.');
}

$id        = 0;
$nama      = '';
$lokasi    = '';
$kapasitas = 0;
$status    = '';

if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
}
if (isset($_POST['nama_ruangan'])) {
    $nama = trim($_POST['nama_ruangan']);
}
if (isset($_POST['lokasi'])) {
    $lokasi = trim($_POST['lokasi']);
}
if (isset($_POST['kapasitas'])) {
    $kapasitas = (int)$_POST['kapasitas'];
}
if (isset($_POST['status'])) {
    $status = $_POST['status'];
}

if ($nama === '' || strlen($nama) > 100) {
    exit('Nama ruangan wajib diisi dan maksimal 100 karakter.');
}
if ($lokasi === '' || strlen($lokasi) > 100) {
    exit('Lokasi wajib diisi dan maksimal 100 karakter.');
}
if ($kapasitas < 1) {
    exit('Kapasitas harus berupa angka lebih dari 0.');
}
if ($status !== 'aktif' && $status !== 'nonaktif') {
    exit('Status tidak valid.');
}

$data = [
    'nama_ruangan' => $nama,
    'lokasi'       => $lokasi,
    'kapasitas'    => $kapasitas,
    'status'       => $status,
];

if ($id > 0) {
    $berhasil = ubahRuangan($conn, $id, $data);
} else {
    $berhasil = simpanRuangan($conn, $data);
}

if ($berhasil) {
    header('Location: index.php?pesan=tersimpan');
    exit;
} else {
    echo 'Data gagal disimpan: ' . mysqli_error($conn);
}
