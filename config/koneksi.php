<?php
$servername = "127.0.0.1";
$username   = "root";
$password   = "";
$dbname     = "reservasi_ruangan";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

date_default_timezone_set('Asia/Jakarta');
mysqli_set_charset($conn, 'utf8mb4');
