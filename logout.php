<?php
session_start();

$_SESSION = [];

if (ini_get("session.use_cookies")) {           // cek apakah session menggunakan cookie
    $p = session_get_cookie_params();           // ambil parameter cookie session
    setcookie(
        session_name(),                         // nama cookie session
        '',
        time() - 42000,
        $p["path"],
        $p["domain"],
        $p["secure"],
        $p["httponly"]
    );
}

session_destroy();
header("Location: login.php");
exit;