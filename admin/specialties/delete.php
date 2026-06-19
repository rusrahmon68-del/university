<?php
// SPECIALTIES_STANDALONE_DELETE_V1

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    adminSetFlash('danger', 'Некорректный запрос на удаление.');
    header('Location: ' . appUrl('admin/specialties/index.php'));
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Специальность не найдена.');
    header('Location: ' . appUrl('admin/specialties/index.php'));
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, title FROM specialties WHERE id = :id LIMIT 1");
    $stmt->execute([
        'id' => $id,
    ]);

    $specialty = $stmt->fetch();

    if (!$specialty) {
        adminSetFlash('danger', 'Специальность не найдена.');
        header('Location: ' . appUrl('admin/specialties/index.php'));
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM specialties WHERE id = :id");
    $stmt->execute([
        'id' => $id,
    ]);

    adminSetFlash('success', 'Специальность успешно удалена.');
} catch (Throwable $e) {
    adminSetFlash('danger', 'Ошибка удаления специальности: ' . $e->getMessage());
}

header('Location: ' . appUrl('admin/specialties/index.php'));
exit;