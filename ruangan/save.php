<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

wajibRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

$id        = (int)($_POST['id'] ?? 0);
$nama      = trim($_POST['nama_ruangan'] ?? '');
$lokasi    = trim($_POST['lokasi'] ?? '');
$kapasitas = trim($_POST['kapasitas'] ?? '');
$status    = $_POST['status'] ?? '';

if ($nama === '' || mb_strlen($nama) > 100) {
    exit('Nama ruangan wajib diisi dan maksimal 100 karakter.');
}
if ($lokasi === '' || mb_strlen($lokasi) > 100) {
    exit('Lokasi wajib diisi dan maksimal 100 karakter.');
}
if (!ctype_digit($kapasitas) || (int)$kapasitas < 1) {
    exit('Kapasitas harus berupa angka lebih dari 0.');
}
if (!in_array($status, ['aktif', 'nonaktif'], true)) {
    exit('Status tidak valid.');
}

$data = [
    'nama_ruangan' => $nama,
    'lokasi'       => $lokasi,
    'kapasitas'    => $kapasitas,
    'status'       => $status,
];

try {
    if ($id > 0) {
        ubahRuangan($conn, $id, $data);
    } else {
        simpanRuangan($conn, $data);
    }
    header('Location: index.php?pesan=tersimpan');
    exit;
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Data belum berhasil disimpan.');
}
