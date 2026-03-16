<?php 
// Включаем отображение ошибок для диагностики
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'config/db.php'; 

$message = ""; // Переменная для вывода статуса

// Логика загрузки фото
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo']) && isset($_SESSION['user_id'])) {
    $file = $_FILES['photo'];
    
    // Проверка на ошибки загрузки самого PHP
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $message = "<div class='alert alert-danger'>Ошибка загрузки: Код " . $file['error'] . "</div>";
    } 
    elseif ($file['size'] > MAX_FILE_SIZE) {
        $message = "<div class='alert alert-danger'>Файл слишком большой! Максимум: " . (MAX_FILE_SIZE / 1024 / 1024) . "МБ</div>";
    } 
    elseif (!in_array($file['type'], ALLOWED_TYPES)) {
        $message = "<div class='alert alert-danger'>Неверный формат файла! Разрешены: JPG, PNG, WEBP</div>";
    } 
    else {
        $filename = time() . '_' . basename($file['name']);
        $upload_path = UPLOAD_DIR . $filename;

        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            $stmt = $pdo->prepare("INSERT INTO images (filename, user_id) VALUES (?, ?)");
            $stmt->execute([$filename, $_SESSION['user_id']]);
            
            // Редирект, чтобы фото появилось и форма не отправилась повторно при обновлении
            header("Location: index.php");
            exit;
        } else {
            $message = "<div class='alert alert-danger'>Не удалось сохранить файл. Проверь права папки uploads!</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Моя Галерея</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .img-card { height: 250px; object-fit: cover; }
        .comment-block { background: #f8f9fa; border-radius: 5px; padding: 10px; margin-top: 10px; position: relative; border: 1px solid #dee2e6; }
        .btn-del-comm { position: absolute; top: 5px; right: 8px; text-decoration: none; color: #dc3545; font-weight: bold; font-size: 1.1rem; }
        .btn-del-comm:hover { color: #a71d2a; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">PHP Gallery Project</a>
        <span class="text-white">
            <?= isset($_SESSION['user_id']) ? "Привет, " . htmlspecialchars($_SESSION['user_name']) : "Вы не вошли" ?>
        </span>
    </div>
</nav>

<div class="container">
    <?= $message ?>

    <?php if (isset($_SESSION['user_id'])): ?>
        <section class="upload-section mb-5 p-4 bg-white shadow-sm rounded text-center">
            <form action="index.php" method="POST" enctype="multipart/form-data" class="row g-3 justify-content-center">
                <div class="col-md-6">
                    <input type="file" name="photo" class="form-control" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-success">Загрузить шедевр</button>
                </div>
            </form>
        </section>
    <?php endif; ?>

    <div class="row">
        <?php
        $images = $pdo->query("SELECT * FROM images ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
        if (empty($images)) {
            echo "<div class='col-12 text-center text-muted'><p>Галерея пока пуста. Загрузите первое фото!</p></div>";
        }
        foreach ($images as $img):
        ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <img src="<?= UPLOAD_DIR . $img['filename'] ?>" class="card-img-top img-card" alt="Gallery Image">
                    <div class="card-body d-flex flex-column">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="actions/delete_image.php?id=<?= $img['id'] ?>" class="btn btn-outline-danger btn-sm mb-3" onclick="return confirm('Удалить фото и все комментарии?')">Удалить фото</a>
                        <?php endif; ?>

                        <h6 class="fw-bold">Комментарии:</h6>
                        <div class="comments mb-3 flex-grow-1" style="max-height: 250px; overflow-y: auto;">
                            <?php
                            $c_stmt = $pdo->prepare("SELECT * FROM comments WHERE image_id = ? ORDER BY id DESC");
                            $c_stmt->execute([$img['id']]);
                            while ($c = $c_stmt->fetch(PDO::FETCH_ASSOC)):
                            ?>
                                <div class="comment-block small">
                                    <div class="d-flex justify-content-between">
                                        <strong><?= htmlspecialchars($c['author_name']) ?></strong>
                                        <span class="text-muted" style="font-size: 0.7rem;"><?= $c['created_at'] ?></span>
                                    </div>
                                    <p class="mb-0 mt-1"><?= htmlspecialchars($c['text']) ?></p>
                                    
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <a href="actions/delete_comment.php?id=<?= $c['id'] ?>" class="btn-del-comm" title="Удалить">&times;</a>
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        </div>

                        <?php if (isset($_SESSION['user_id'])): ?>
                            <form action="actions/add_comment.php" method="POST" class="mt-auto">
                                <input type="hidden" name="image_id" value="<?= $img['id'] ?>">
                                <div class="input-group">
                                    <input type="text" name="text" class="form-control form-control-sm" placeholder="Ваш комментарий..." required>
                                    <button class="btn btn-primary btn-sm">OK</button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>