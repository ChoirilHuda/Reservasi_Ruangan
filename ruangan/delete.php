<?php
require_once '../config/koneksi.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
wajibRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Metode tidak diizinkan.');
}

$id = 0;
if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
}

$cek = mysqli_query($conn, "SELECT COUNT(*) AS jumlah FROM reservasi WHERE id_ruangan = $id");
$baris = mysqli_fetch_assoc($cek);
if ((int)$baris['jumlah'] > 0) {
    exit('Ruangan belum berhasil dihapus. Ruangan yang masih memiliki reservasi tidak dapat dihapus.');
}

if (hapusRuangan($conn, $id)) {
    header('Location: index.php?pesan=terhapus');
    exit;
} else {
    echo 'Data gagal dihapus: ' . mysqli_error($conn);
}
