<?php
require_once '../config/db.php';

// Проверяем, залогинен ли юзер и передан ли ID
if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = (int)$_GET['id'];

    // Удаляем комментарий из базы
    $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
    $stmt->execute([$id]);
}

// Возвращаемся обратно в галерею
header('Location: ../index.php');
exit;