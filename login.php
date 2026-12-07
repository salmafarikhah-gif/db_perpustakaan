<?php
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: data.php");
    exit;
}

$error = $_SESSION["login_error"] ?? "";
unset($_SESSION["login_error"]);

$status = $_GET["status"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login PHP</title>
</head>
<body>
    <h1>Login Akun Anda</h1>
    <form action="proses_login.php" method="POST";>
    <label for="username">Username :</label><br>
    <input type="text" id="username" name="username"><br><br>
    <label for="password">Password :</label><br>
    <input type="password" id="password" name="password"><br><br>

    <button type="submit">Login</button>
</body>
</html>