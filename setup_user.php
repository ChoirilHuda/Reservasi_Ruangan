<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
wajibRole(['admin']);

$users = [
    ['Satria', 'satria', 'admin', 'admin'],
    ['Bima', 'bima', 'petugas', 'petugas'],
];

$stmt = $conn->prepare(
    "INSERT INTO users (role_id, nama, username, password_hash)
     VALUES ((SELECT id FROM roles WHERE nama = ?), ?, ?, ?)
     ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)"
);

foreach ($users as $u) {
    try {
        $hash = password_hash($u[2], PASSWORD_DEFAULT);
        $stmt->bind_param('ssss', $u[3], $u[0], $u[1], $hash);
        $stmt->execute();
        echo 'Akun ' . $u[1] . ' berhasil dibuat<br>';
    } catch (mysqli_sql_exception $e) {
        echo 'Akun ' . $u[1] . ' gagal dibuat<br>';
    }
}
