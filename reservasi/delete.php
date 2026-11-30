<?php
require_once '../config/koneksi.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
wajibRole(['admin', 'petugas']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Metode tidak diizinkan.');
}

$id = 0;
if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
}

if (hapusReservasi($conn, $id)) {
    header('Location: index.php?pesan=terhapus');
    exit;
} else {
    echo 'Data gagal dihapus: ' . mysqli_error($conn);
}
