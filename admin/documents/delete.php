<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    adminSetFlash('danger', 'Некорректный запрос на удаление.');
    header('Location: ' . appUrl('admin/documents/index.php'));
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Документ не найден.');
    header('Location: ' . appUrl('admin/documents/index.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT file_path FROM documents WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$document = $stmt->fetch();

$stmt = $pdo->prepare("DELETE FROM documents WHERE id = :id");
$stmt->execute(['id' => $id]);

if ($document && !empty($document['file_path'])) {
    $filePath = __DIR__ . '/../../assets/uploads/documents/' . $document['file_path'];

    if (is_file($filePath)) {
        unlink($filePath);
    }
}

adminSetFlash('success', 'Документ успешно удалён.');

header('Location: ' . appUrl('admin/documents/index.php'));
exit;