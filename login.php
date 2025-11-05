<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $conn = db_connect();
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;

            // Adminni dashboard.php ga, foydalanuvchini user_dashboard.php ga yuboramiz
            if ($user['role'] === 'admin') {
                header("Location: dashboard.php");
            } else {
                header("Location: user_dashboard.php");
            }
            exit;
        } else {
            echo "<script>alert('Parol noto‘g‘ri!'); window.location='index.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Bunday foydalanuvchi topilmadi!'); window.location='index.php';</script>";
        exit;
    }
}
?>