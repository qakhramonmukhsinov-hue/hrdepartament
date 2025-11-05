<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tizimga kirish</title>
    <style>
        body {font-family: Arial, sans-serif; background: #f8fafc; display:flex; justify-content:center; align-items:center; height:100vh;}
        .login-box {background:white; padding:40px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); width:350px;}
        h2 {text-align:center; color:#dc2626;}
        input {width:100%; padding:10px; margin:10px 0; border:1px solid #ddd; border-radius:5px;}
        button {width:100%; padding:10px; background:#dc2626; color:white; border:none; border-radius:5px; cursor:pointer;}
        button:hover {background:#b91c1c;}
        .footer {text-align:center; color:#777; font-size:12px; margin-top:10px;}
    </style>
</head>
<body>
<div class="login-box">
    <h2>Tizimga kirish</h2>
    <form method="POST" action="login.php">
        <input type="email" name="email" placeholder="Email manzil" required>
        <input type="password" name="password" placeholder="Parol" required>
        <button type="submit">Kirish</button>
    </form>
    <div class="footer">© 2025 KUAF REYESTR</div>
</div>
</body>
</html>
