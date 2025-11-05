<?php
require 'config.php';
$conn = db_connect();
$id = $_GET['id'];
$emp = $conn->query("SELECT * FROM employees WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE employees SET fio=?, lavozim=?, yangiliklar=?, jamoat_ishlari=?, qoidabuzarliklar=? WHERE id=?");
    $stmt->bind_param("sssssi", $_POST['fio'], $_POST['lavozim'], $_POST['yangiliklar'], $_POST['jamoat_ishlari'], $_POST['qoidabuzarliklar'], $id);
    $stmt->execute();
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="uz">
<head><meta charset="UTF-8"><title>Xodimni tahrirlash</title></head>
<body>
<h2>Xodimni tahrirlash</h2>
<form method="POST">
    F.I.O: <input type="text" name="fio" value="<?= $emp['fio'] ?>" required><br><br>
    Lavozim: <input type="text" name="lavozim" value="<?= $emp['lavozim'] ?>" required><br><br>
    Yangiliklar:<br><textarea name="yangiliklar" rows="3" cols="40"><?= $emp['yangiliklar'] ?></textarea><br><br>
    Jamoat ishlari:<br><textarea name="jamoat_ishlari" rows="3" cols="40"><?= $emp['jamoat_ishlari'] ?></textarea><br><br>
    Qoidabuzarliklar:<br><textarea name="qoidabuzarliklar" rows="3" cols="40"><?= $emp['qoidabuzarliklar'] ?></textarea><br><br>
    <button type="submit">Yangilash</button>
</form>
<a href="dashboard.php">⬅️ Orqaga</a>
</body>
</html>