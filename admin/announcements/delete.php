<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    adminSetFlash('danger', 'Некорректный запрос на удаление.');
    header('Location: ' . appUrl('admin/announcements/index.php'));
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Объявление не найдено.');
    header('Location: ' . appUrl('admin/announcements/index.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT file_path FROM announcements WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$announcement = $stmt->fetch();

$stmt = $pdo->prepare("DELETE FROM announcements WHERE id = :id");
$stmt->execute(['id' => $id]);

if ($announcement && !empty($announcement['file_path'])) {
    $filePath = __DIR__ . '/../../assets/uploads/announcements/' . $announcement['file_path'];

    if (is_file($filePath)) {
        unlink($filePath);
    }
}

adminSetFlash('success', 'Объявление успешно удалено.');

header('Location: ' . appUrl('admin/announcements/index.php'));
exit;