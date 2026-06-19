<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    adminSetFlash('danger', 'Некорректный запрос на удаление.');
    header('Location: ' . appUrl('admin/faculties/index.php'));
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Факультет не найден.');
    header('Location: ' . appUrl('admin/faculties/index.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT image FROM faculties WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$faculty = $stmt->fetch();

$stmt = $pdo->prepare("DELETE FROM faculties WHERE id = :id");
$stmt->execute(['id' => $id]);

if ($faculty && !empty($faculty['image'])) {
    $imagePath = __DIR__ . '/../../assets/uploads/faculties/' . $faculty['image'];

    if (is_file($imagePath)) {
        unlink($imagePath);
    }
}

adminSetFlash('success', 'Факультет успешно удалён.');

header('Location: ' . appUrl('admin/faculties/index.php'));
exit;