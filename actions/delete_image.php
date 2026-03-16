<?php
require_once '../config/db.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = $_GET['id'];

    // 1. Находим имя файла, чтобы удалить его из папки
    $stmt = $pdo->prepare("SELECT filename FROM images WHERE id = ?");
    $stmt->execute([$id]);
    $img = $stmt->fetch();

    if ($img) {
        $path = '../' . UPLOAD_DIR . $img['filename'];
        if (file_exists($path)) {
            unlink($path); 
        }
        
        // 2. Удаляем из БД 
        $stmt = $pdo->prepare("DELETE FROM images WHERE id = ?");
        $stmt->execute([$id]);
    }
}
header('Location: ../index.php');