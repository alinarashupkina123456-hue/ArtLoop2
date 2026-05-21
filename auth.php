<?php
// Обов'язково починаємо сесію, щоб дані зберігалися між сторінками
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Функція для авторизації адміністратора
 */
function login($login, $password) {
    // Використовуємо admin / admin, як зазначено у твоїх вимогах
    if ($login === 'admin' && $password === 'admin') {
        
        // Встановлюємо прапорець адміна в сесію
        // Саме цю зміну ми перевіряємо в admin.php: if ($_SESSION['admin'] !== true)
        $_SESSION['admin'] = true; 
        
        // Додатково можна зберегти час входу
        $_SESSION['last_login'] = time();
        
        return true;
    }
    
    // Якщо дані невірні
    return false;
}