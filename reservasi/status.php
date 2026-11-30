<?php
require_once '../config/koneksi.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
wajibRole(['admin', 'petugas']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Metode tidak diizinkan.');
}

$id     = 0;
$status = '';
if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
}
if (isset($_POST['status'])) {
    $status = $_POST['status'];
}
$r      = ambilReservasiById($conn, $id);

if (!$r || ($status !== 'disetujui' && $status !== 'ditolak')) {
    exit('Data reservasi tidak valid.');
}

if ($status === 'disetujui' && cekJadwalBentrok($conn, (int)$r['id_ruangan'], $r['tanggal'], $r['jam_mulai'], $r['jam_selesai'], $id, true)) {
    exit('Tidak dapat disetujui karena bentrok dengan reservasi lain yang sudah disetujui.');
}

if (ubahStatusReservasi($conn, $id, $status)) {
    header('Location: index.php?pesan=status');
    exit;
} else {
    echo 'Status gagal diubah: ' . mysqli_error($conn);
}
