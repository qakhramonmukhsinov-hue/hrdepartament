<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = db_connect();
    $stmt = $conn->prepare("INSERT INTO employees (fio, lavozim, yangiliklar, jamoat_ishlari, qoidabuzarliklar) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $_POST['fio'], $_POST['lavozim'], $_POST['yangiliklar'], $_POST['jamoat_ishlari'], $_POST['qoidabuzarliklar']);
    $stmt->execute();
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Yangi xodim qo‘shish</title>
</head>
<body>
<h2>Yangi xodim qo‘shish</h2>
<form method="POST">
    F.I.O: <input type="text" name="fio" required><br><br>
    Lavozim: <input type="text" name="lavozim" required><br><br>
    Yangiliklar:<br><textarea name="yangiliklar" rows="3" cols="40"></textarea><br><br>
    Jamoat ishlari:<br><textarea name="jamoat_ishlari" rows="3" cols="40"></textarea><br><br>
    Qoidabuzarliklar:<br><textarea name="qoidabuzarliklar" rows="3" cols="40"></textarea><br><br>
    <button type="submit">Saqlash</button>
</form>
<a href="dashboard.php">⬅️ Orqaga</a>
</body>
</html>