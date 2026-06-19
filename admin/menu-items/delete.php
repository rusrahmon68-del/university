<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    adminSetFlash('danger', 'Некорректный запрос на удаление.');
    header('Location: ' . appUrl('admin/menu-items/index.php'));
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$menuId = (int)($_POST['menu_id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Пункт меню не найден.');
    header('Location: ' . appUrl('admin/menu-items/index.php'));
    exit;
}

$stmt = $pdo->prepare("
    DELETE FROM menu_items
    WHERE id = :id
");

$stmt->execute([
    'id' => $id,
]);

adminSetFlash('success', 'Пункт меню успешно удалён.');

header('Location: ' . appUrl('admin/menu-items/index.php?menu_id=' . $menuId));
exit;