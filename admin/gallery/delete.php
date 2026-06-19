<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    adminSetFlash('danger', 'Некорректный запрос на удаление.');
    header('Location: ' . appUrl('admin/gallery/index.php'));
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Фотография не найдена.');
    header('Location: ' . appUrl('admin/gallery/index.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT image_path FROM gallery_images WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$image = $stmt->fetch();

$stmt = $pdo->prepare("DELETE FROM gallery_images WHERE id = :id");
$stmt->execute(['id' => $id]);

if ($image && !empty($image['image_path'])) {
    $imagePath = __DIR__ . '/../../assets/uploads/gallery/' . $image['image_path'];

    if (is_file($imagePath)) {
        unlink($imagePath);
    }
}

adminSetFlash('success', 'Фотография успешно удалена.');

header('Location: ' . appUrl('admin/gallery/index.php'));
exit;