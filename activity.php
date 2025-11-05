<?php
session_start();
require 'config.php';

// --- 1. Фойдаланувчи админ эканлигини текшириш ---
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// --- 2. Ходим ID’сини оламиз ---
$conn = db_connect();
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { die("❌ Xodim tanlanmadi."); }

// --- 3. Ходим маълумотини базадан оламиз ---
$res = $conn->query("SELECT * FROM employees WHERE id=$id");
if ($res->num_rows === 0) { die("❌ Xodim topilmadi."); }
$emp = $res->fetch_assoc();

// --- 4. Агар форма юборилган бўлса ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $yangiliklar = $_POST['yangiliklar'];
    $faollik = $_POST['faollik'];
    $qoidabuzarlik = $_POST['qoidabuzarlik'];

    $stmt = $conn->prepare("UPDATE employees SET yangiliklar=?, faollik=?, qoidabuzarlik=? WHERE id=?");
    $stmt->bind_param("sssi", $yangiliklar, $faollik, $qoidabuzarlik, $id);
    $stmt->execute();

    echo "<script>alert('✅ Faoliyat maʼlumotlari saqlandi!'); window.location='employees.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Faoliyat maʼlumotlari — <?= htmlspecialchars($emp['fio']) ?></title>
<style>
    body {
        font-family: Arial;
        background: #f9fafb;
        padding: 30px;
    }
    h2 { color: #dc2626; }
    label { display:block; font-weight:bold; margin-top:15px; }
    textarea {
        width:100%;
        height:100px;
        margin-top:5px;
        padding:10px;
        border:1px solid #ccc;
        border-radius:5px;
        resize: vertical;
    }
    button {
        margin-top:15px;
        padding:10px 15px;
        background:#16a34a;
        color:white;
        border:none;
        border-radius:5px;
        cursor:pointer;
    }
    a {
        display:inline-block;
        margin-top:15px;
        text-decoration:none;
        color:#dc2626;
    }
</style>
</head>
<body>
<h2>🧾 <?= htmlspecialchars($emp['fio']) ?> — faoliyat maʼlumotlari</h2>

<form method="POST">
    <label>🆕 Yil davomida qilgan yangiliklari:</label>
    <textarea name="yangiliklar" placeholder="Masalan: yangi dars metodikasi yaratdi, talabalar bilan loyiha o‘tkazdi..."><?= htmlspecialchars($emp['yangiliklar']) ?></textarea>

    <label>💪 Jamoat ishlarida faolligi:</label>
    <textarea name="faollik" placeholder="Masalan: universitet tadbirlarida faol ishtirok etdi..."><?= htmlspecialchars($emp['faollik']) ?></textarea>

    <label>⚠️ Qoidabuzarliklari:</label>
    <textarea name="qoidabuzarlik" placeholder="Masalan: darsga kech qolgan, hisobotni kech topshirgan..."><?= htmlspecialchars($emp['qoidabuzarlik']) ?></textarea>

    <button type="submit">💾 Saqlash</button>
</form>

<a href="employees.php">← Orqaga</a>
</body>
</html>