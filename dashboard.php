<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <style>
        body {font-family:Arial;background:#f3f4f6;padding:30px;}
        h1 {color:#dc2626;}
        a {text-decoration:none;color:#dc2626;}
    </style>
</head>
<body>
<h1>👋 Salom, <?= $_SESSION['user']['name'] ?> (Admin)</h1>
<p>Xodimlar bazasini boshqarishingiz mumkin.</p>
<p><a href="employees.php">📋 Xodimlar bazasiga o‘tish</a></p>
<a href="logout.php">🚪 Chiqish</a>
</body>
</html>