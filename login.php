<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вхід - ArtLoop Studio</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>Вхід в адмін-панель</h2>
        <!-- Додаємо ID для перехоплення через JS -->
        <form action="login_process.php" method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" class="btn">LOGIN</button>
</form>
        <div id="message"></div> <!-- Місце для повідомлень про помилки -->
    </div>

    <!-- Підключаємо JS, який робить fetch() -->
    <script src="login.js"></script>
</body>
</html>