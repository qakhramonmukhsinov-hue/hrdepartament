<?php
require_once "config.php";
$conn = db_connect();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["csv_file"])) {
    $file = $_FILES["csv_file"]["tmp_name"];

    if (($handle = fopen($file, "r")) !== false) {
        fgetcsv($handle); // Биринчи қатор — сарлавҳаларни ўтказиб ютамиз

        $count = 0;
        while (($data = fgetcsv($handle, 1000, ",")) !== false) {
            // CSV устунлари: fio, lavozim, bolim, photo
            $fio = $data[0] ?? '';
            $lavozim = $data[1] ?? '';
            $bolim = $data[2] ?? '';
            $photo = $data[3] ?? null;

            if (!empty($fio)) {
                $stmt = $conn->prepare("INSERT INTO employees (fio, lavozim, bolim, photo) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $fio, $lavozim, $bolim, $photo);
                $stmt->execute();
                $count++;
            }
        }
        fclose($handle);
        echo "<p style='color:green;'>✅ $count та ходим импорт қилинди!</p>";
    } else {
        echo "<p style='color:red;'>❌ Файл очиб бўлмади.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="uz">
<head>
<meta charset="UTF-8">
<title>Xodimlarni Import qilish</title>
<style>
body {font-family:Arial;background:#f3f4f6;padding:40px;}
.container {background:white;padding:25px;border-radius:8px;max-width:500px;margin:auto;box-shadow:0 0 8px rgba(0,0,0,0.1);}
h2 {color:#dc2626;}
input[type=file],button {margin-top:10px;padding:10px;width:100%;}
button {background:#dc2626;color:white;border:none;border-radius:5px;cursor:pointer;}
button:hover {background:#b91c1c;}
</style>
</head>
<body>
<div class="container">
    <h2>📤 Xodimlarni Import qilish</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>CSV файлни танланг:</label><br>
        <input type="file" name="csv_file" accept=".csv" required><br><br>
        <button type="submit">Импорт қилиш</button>
    </form>
    <p><a href="employees.php">⬅️ Ходимлар рўйхатига қайтиш</a></p>
</div>
</body>
</html>