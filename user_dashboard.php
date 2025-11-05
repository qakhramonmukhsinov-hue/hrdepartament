<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Foydalanuvchi paneli</title>
    <style>
        body {font-family:Arial;background:#f3f4f6;padding:30px;}
        h1 {color:#16a34a;}
        a {text-decoration:none;color:#dc2626;}
    </style>
</head>
<body>
<h1>👋 Salom, <?= $_SESSION['user']['name'] ?>!</h1>
<p>Bu joyda sizning yangiliklaringiz, faoliyatingiz va ogohlantirishlaringiz ko‘rinadi.</p>
<a href="logout.php">Chiqish</a>
</body>
</html>