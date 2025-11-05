<?php
require_once "config.php";
$conn = db_connect();

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$emp = $stmt->get_result()->fetch_assoc();

if (!$emp) {
    echo "<h2 style='color:red;text-align:center;margin-top:100px;'>Xodim topilmadi ❌</h2>";
    exit;
}

// Agar fayl mavjud emas yoki topilmasa, no-image ko‘rsatamiz
$photoPath = "uploads/" . htmlspecialchars($emp['photo']);
if (!file_exists($photoPath) || empty($emp['photo'])) {
    $photoPath = "https://via.placeholder.com/120x120.png?text=No+Image";
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($emp['fio']); ?></title>
<style>
body {font-family:Arial;background:#f3f4f6;margin:0;padding:0;}
.container {max-width:700px;margin:60px auto;background:white;padding:30px;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
.header {display:flex;align-items:center;gap:20px;border-bottom:1px solid #eee;padding-bottom:15px;}
.header img {width:120px;height:120px;object-fit:cover;border-radius:50%;border:3px solid #dc2626;}
.header h2 {margin:0;color:#dc2626;}
.section h3 {color:#dc2626;}
.good {background:#dcfce7;color:#166534;padding:10px;border-radius:5px;}
.bad {background:#fee2e2;color:#991b1b;padding:10px;border-radius:5px;}
a.back {display:inline-block;margin-top:15px;color:#dc2626;text-decoration:none;}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <img src="<?php echo $photoPath; ?>" alt="Rasm">
        <div>
            <h2><?php echo htmlspecialchars($emp['fio']); ?></h2>
            <p><b>Lavozimi:</b> <?php echo htmlspecialchars($emp['lavozim']); ?></p>
            <p><b>Bo‘lim:</b> <?php echo htmlspecialchars($emp['bolim']); ?></p>
        </div>
    </div>

    <div class="section">
        <h3>🟢 Yaxshi ishlar</h3>
        <div class="good"><?php echo nl2br(htmlspecialchars($emp['yangiliklar'] ?? 'Ma’lumot yo‘q')); ?></div>
    </div>

    <div class="section">
        <h3>🔴 Qoidabuzarliklar</h3>
        <div class="bad"><?php echo nl2br(htmlspecialchars($emp['qoidabuzarlik'] ?? 'Ma’lumot yo‘q')); ?></div>
    </div>

    <a href="employees.php" class="back">⬅️ Xodimlar ro‘yxatiga qaytish</a>
</div>
</body>
</html>