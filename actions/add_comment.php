<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $img_id = $_POST['image_id'];
    $text = trim($_POST['text']);
    $author = $_SESSION['user_name'] ?? 'Аноним';

    if (!empty($text)) {
        $stmt = $pdo->prepare("INSERT INTO comments (image_id, author_name, text) VALUES (?, ?, ?)");
        $stmt->execute([$img_id, $author, $text]);
    }
}
header('Location: ../index.php');