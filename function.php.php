<?php
// Функція для отримання всіх підписок/заявок з файлу
function get_subscriptions($filename) {
    if (!file_exists($filename)) {
        return [];
    }
    $content = file_get_contents($filename);
    if (empty($content)) {
        return [];
    }
    // Використовуємо @, щоб приховати помилки, якщо файл пошкоджений
    $data = @unserialize($content);
    return is_array($data) ? $data : [];
}
?>