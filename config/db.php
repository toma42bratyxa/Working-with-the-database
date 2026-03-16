<?php
// 1. Определяем константы (Критерий на 5 баллов)
define('DB_HOST', 'localhost');
define('DB_NAME', 'gallery_db');
define('DB_USER', 'root');
define('DB_PASS', '');

define('UPLOAD_DIR', 'uploads/'); // Папка для фото
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // Ограничение 2 МБ
define('ALLOWED_TYPES', ['image/jpeg', 'image/png', 'image/webp']);

// 2. Настройка подключения к БД
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", 
        DB_USER, 
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

// 3. Работа с сессией и авторизацией
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** * РАСКОММЕНТИРОВАНО ДЛЯ ТЕСТА:
 * Эти строки имитируют, что пользователь вошел в систему.
 * Чтобы "разлогиниться", просто закомментируй их обратно.
 */
$_SESSION['user_id'] = 1; 
$_SESSION['user_name'] = 'Студент-Разработчик';

// Проверка: авторизован ли пользователь сейчас?
$is_authorized = isset($_SESSION['user_id']);
?>