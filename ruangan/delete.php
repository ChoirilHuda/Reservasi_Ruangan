<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
wajibRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}

try {
    hapusRuangan($conn, (int)($_POST['id'] ?? 0));
    header('Location: index.php?pesan=terhapus');
    exit;
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Ruangan belum berhasil dihapus. Ruangan yang masih memiliki reservasi tidak dapat dihapus.');
}
