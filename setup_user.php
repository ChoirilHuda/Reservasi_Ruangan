<?php
require_once 'config/koneksi.php';
require_once 'includes/auth.php';
wajibRole(['admin']);

$users = [
    ['nama' => 'Satria', 'username' => 'satria', 'password' => 'admin',   'role' => 'admin'],
    ['nama' => 'Bima',   'username' => 'bima',   'password' => 'petugas', 'role' => 'petugas'],
];

foreach ($users as $u) {
    $nama     = mysqli_real_escape_string($conn, $u['nama']);
    $username = mysqli_real_escape_string($conn, $u['username']);
    $hash     = password_hash($u['password'], PASSWORD_DEFAULT);
    $hash     = mysqli_real_escape_string($conn, $hash);
    $role     = mysqli_real_escape_string($conn, $u['role']);

    $sql = "INSERT INTO users (role_id, nama, username, password_hash)
            VALUES (
                (SELECT id FROM roles WHERE nama = '$role'),
                '$nama',
                '$username',
                '$hash'
            )
            ON DUPLICATE KEY UPDATE password_hash = '$hash'";

    if (mysqli_query($conn, $sql)) {
        echo 'Akun ' . $u['username'] . ' berhasil dibuat<br>';
    } else {
        echo 'Akun ' . $u['username'] . ' gagal dibuat: ' . mysqli_error($conn) . '<br>';
    }
}
