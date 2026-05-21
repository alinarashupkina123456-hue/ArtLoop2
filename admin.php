<?php
session_start();

// 1. Функція (вставлена прямо в файл, щоб не шукати functions.php)
function get_subscriptions($filename) {
    if (!file_exists($filename)) {
        return [];
    }
    $content = file_get_contents($filename);
    if (empty($content)) {
        return [];
    }
    $data = @unserialize($content);
    return is_array($data) ? $data : [];
}

// 2. Перевірка авторизації (щоб ніхто чужий не зайшов)
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// 3. Завантаження даних
$file = 'storage/subscriptions.ser';
$orders = get_subscriptions($file);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Адмін-панель</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Список замовлень</h1>
    <!-- Тут далі йде твоя таблиця <table>... -->
<table border="1" style="width:100%; border-collapse: collapse; margin-top: 20px;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>Ім'я</th>
            <th>Email</th>
            <th>Опис іграшки</th>
            <th>Телефон</th> <!-- Нова колонка -->
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($orders)): ?>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= htmlspecialchars($order['name'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($order['email'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($order['message'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($order['tel'] ?? '—') ?></td> 
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" style="text-align: center;">Замовлень поки що немає</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
