<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    adminSetFlash('danger', 'Некорректный запрос на удаление.');
    header('Location: ' . appUrl('admin/departments/index.php'));
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Кафедра не найдена.');
    header('Location: ' . appUrl('admin/departments/index.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT image FROM departments WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$department = $stmt->fetch();

$stmt = $pdo->prepare("DELETE FROM departments WHERE id = :id");
$stmt->execute(['id' => $id]);

if ($department && !empty($department['image'])) {
    $imagePath = __DIR__ . '/../../assets/uploads/departments/' . $department['image'];

    if (is_file($imagePath)) {
        unlink($imagePath);
    }
}

adminSetFlash('success', 'Кафедра успешно удалена.');

header('Location: ' . appUrl('admin/departments/index.php'));
exit;