<?php
//TARUH DI ATAS SEMUA HALAMAN YANG HARUS LOGIN AGAR TIDAK BISA DI AKSES TANPA LOGIN
// <?php require_once "auth.php";
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}