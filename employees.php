<?php
require_once "config.php";
$conn = db_connect();

// Xodim qo‘shish
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fio = $_POST['fio'];
    $bolim = $_POST['bolim'];
    $lavozim = $_POST['lavozim'];

    // Fayl yuklash
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $photoName = null;
    if (!empty($_FILES['photo']['name'])) {
        $photoName = time() . "_" . basename($_FILES['photo']['name']);
        $targetFile = $uploadDir . $photoName;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileType, $allowed)) {
            move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile);
        } else {
            $photoName = null;
        }
    }

    $stmt = $conn->prepare("INSERT INTO employees (fio, bolim, lavozim, photo) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fio, $bolim, $lavozim, $photoName);
    $stmt->execute();
    echo "<p style='color:green;'>✅ Xodim qo‘shildi!</p>";
}

// Ma’lumotlarni olish
$result = $conn->query("SELECT * FROM employees ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Xodimlar Bazasi</title>
<style>
    body {font-family:Arial;background:#f9fafb;padding:30px;}
    h1 {color:#dc2626;}
    table {width:100%;border-collapse:collapse;margin-top:20px;}
    th, td {border:1px solid #ddd;padding:8px;text-align:left;}
    th {background:#dc2626;color:white;}
    tr:nth-child(even){background:#f2f2f2;}
    form {margin-bottom:20px;background:white;padding:15px;border-radius:8px;box-shadow:0 0 5px rgba(0,0,0,0.1);}
    input,button {padding:8px;}
    a {color:#dc2626;text-decoration:none;}
    .btn-del {color:red;}
</style>
</head>
<body>

<h1>📋 Xodimlar Bazasi</h1>
<p><a href="dashboard.php">⬅️ Bosh sahifaga qaytish</a></p>

<form method="POST" enctype="multipart/form-data">
    <h3>🧍‍♂️ Yangi xodim qo‘shish</h3>
    <label>F.I.Sh:</label><br>
    <input type="text" name="fio" required><br><br>
    <label>Lavozimi:</label><br>
    <input type="text" name="lavozim" required><br><br>
    <label>Bo‘lim:</label><br>
    <input type="text" name="bolim" required><br><br>
    <label>Rasm (foto):</label><br>
    <input type="file" name="photo" accept="image/*"><br><br>
    <button type="submit">➕ Qo‘shish</button>
</form>

<table>
<tr>
    <th>ID</th>
    <th>F.I.Sh</th>
    <th>Lavozim</th>
    <th>Bo‘lim</th>
    <th>Amallar</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><a href="profile.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['fio']); ?></a></td>
    <td><?php echo htmlspecialchars($row['lavozim']); ?></td>
    <td><?php echo htmlspecialchars($row['bolim']); ?></td>
    <td>
        <a href="activity.php?id=<?php echo $row['id']; ?>">🧾 Faoliyat</a> |
        <a href="delete_employee.php?id=<?php echo $row['id']; ?>" class="btn-del" onclick="return confirm('Aniq o‘chirasizmi?')">❌ O‘chirish</a>
    </td>
</tr>
<?php endwhile; ?>

</table>
</body>
</html>