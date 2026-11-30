<?php
session_name('reservasi_sesi');
session_start();
session_destroy();
header('Location: login.php');
exit;
