<?php
session_start(); // Створює сесію для авторизації

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    if ($user === 'admin' && $pass === 'admin') {
        $_SESSION['admin_logged_in'] = true; // Помітка, що ти зайшла
        header("Location: admin.php"); // Перехід в адмінку
        exit();
    } else {
        echo "Невірний логін або пароль";
    }
}
?>