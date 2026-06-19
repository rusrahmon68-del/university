<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    adminSetFlash('danger', 'Некорректный запрос на удаление.');
    header('Location: ' . appUrl('admin/news/index.php'));
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Новость не найдена.');
    header('Location: ' . appUrl('admin/news/index.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT image FROM news WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$news = $stmt->fetch();

$stmt = $pdo->prepare("DELETE FROM news WHERE id = :id");
$stmt->execute(['id' => $id]);

if ($news && !empty($news['image'])) {
    $imagePath = __DIR__ . '/../../assets/uploads/news/' . $news['image'];

    if (is_file($imagePath)) {
        unlink($imagePath);
    }
}

adminSetFlash('success', 'Новость успешно удалена.');

header('Location: ' . appUrl('admin/news/index.php'));
exit;