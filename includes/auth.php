<?php
if (!isset($_SESSION)) {
    session_name('reservasi_sesi');
    session_start();
}

function wajibLogin() {
    if (empty($_SESSION['user_id'])) {
        header('Location: /Tugas_P13/login.php');
        exit;
    }
}

function wajibRole($roles) {
    wajibLogin();
    $role_user = '';
    if (isset($_SESSION['role'])) {
        $role_user = $_SESSION['role'];
    }
    if (!in_array($role_user, $roles, true)) {
        http_response_code(403);
        exit('Anda tidak memiliki hak akses.');
    }
}
