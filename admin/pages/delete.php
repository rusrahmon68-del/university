<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    adminSetFlash('danger', 'Некорректный запрос на удаление.');
    header('Location: ' . appUrl('admin/pages/index.php'));
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Страница не найдена.');
    header('Location: ' . appUrl('admin/pages/index.php'));
    exit;
}

$stmt = $pdo->prepare("
    DELETE FROM pages
    WHERE id = :id
");

$stmt->execute([
    'id' => $id,
]);

adminSetFlash('success', 'Страница успешно удалена.');

header('Location: ' . appUrl('admin/pages/index.php'));
exit;