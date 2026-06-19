<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

function getCurrentAdminIdSafe(): int
{
    if (function_exists('currentAdmin')) {
        $admin = currentAdmin();

        if (is_array($admin) && isset($admin['id'])) {
            return (int)$admin['id'];
        }
    }

    return (int)($_SESSION['admin_id'] ?? 0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    adminSetFlash('danger', 'Некорректный запрос на удаление.');
    header('Location: ' . appUrl('admin/users/index.php'));
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Пользователь не найден.');
    header('Location: ' . appUrl('admin/users/index.php'));
    exit;
}

$currentAdminId = getCurrentAdminIdSafe();

if ($currentAdminId === $id) {
    adminSetFlash('danger', 'Нельзя удалить свою собственную учётную запись.');
    header('Location: ' . appUrl('admin/users/index.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT role FROM users WHERE id = :id LIMIT 1");
$stmt->execute([
    'id' => $id,
]);

$user = $stmt->fetch();

if (!$user) {
    adminSetFlash('danger', 'Пользователь не найден.');
    header('Location: ' . appUrl('admin/users/index.php'));
    exit;
}

if (($user['role'] ?? '') === 'super_admin') {
    $superAdminCount = (int)$pdo
        ->query("SELECT COUNT(*) FROM users WHERE role = 'super_admin' AND status = 'active'")
        ->fetchColumn();

    if ($superAdminCount <= 1) {
        adminSetFlash('danger', 'Нельзя удалить последнего активного главного администратора.');
        header('Location: ' . appUrl('admin/users/index.php'));
        exit;
    }
}

$stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
$stmt->execute([
    'id' => $id,
]);

adminSetFlash('success', 'Пользователь успешно удалён.');

header('Location: ' . appUrl('admin/users/index.php'));
exit;