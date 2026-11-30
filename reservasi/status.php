<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
wajibRole(['admin', 'petugas']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

$id     = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
$r      = ambilReservasiById($conn, $id);

if (!$r || !in_array($status, ['disetujui', 'ditolak'], true)) {
    exit('Data reservasi tidak valid.');
}

if ($status === 'disetujui' && cekJadwalBentrok($conn, (int)$r['id_ruangan'], $r['tanggal'], $r['jam_mulai'], $r['jam_selesai'], $id, true)) {
    exit('Tidak dapat disetujui karena bentrok dengan reservasi lain yang sudah disetujui.');
}

try {
    ubahStatusReservasi($conn, $id, $status);
    header('Location: index.php?pesan=status');
    exit;
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Status belum berhasil diubah.');
}
