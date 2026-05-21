<?php
// 1. Вказуємо шлях до файлу (пам'ятай, ми прибрали .php у назві)
$file = 'storage/subscriptions.ser';

// 2. Перевіряємо, чи прийшли дані через POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 3. Отримуємо дані з полів (name має збігатися з тим, що в HTML)
    $orderData = [
        'name'    => $_POST['name'] ?? 'Анонім',
        'email'   => $_POST['email'] ?? 'Не вказано',
        'message' => $_POST['message'] ?? '',
        'price'   => $_POST['price'] ?? '0',
        'tel'     => $_POST['phone'] ?? 'Не вказано',
        'date'    => date('d.m.Y H:i'), // Додаємо дату замовлення
    ];

    // 4. Завантажуємо існуючі замовлення з файлу
    $allOrders = [];
    if (file_exists($file)) {
        $content = file_get_contents($file);
        // Розпаковуємо дані (unserialize)
        $allOrders = unserialize($content);
        
        // Якщо файл був порожній або пошкоджений, створюємо пустий масив
        if ($allOrders === false) {
            $allOrders = [];
        }
    }

    // 5. Додаємо нове замовлення в масив
    $allOrders[] = $orderData;

    // 6. Запаковуємо все назад і зберігаємо у файл
    file_put_contents($file, serialize($allOrders));

    // 7. Повертаємо відповідь для JavaScript (alert, який ми бачили на скріні)
    echo "Форму успішно відправлено!";
} else {
    // Якщо хтось спробує відкрити файл просто так — перенаправляємо на головну
    header("Location: index.php");
    exit();
}
?>