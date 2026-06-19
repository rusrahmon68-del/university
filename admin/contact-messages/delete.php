<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    adminSetFlash('danger', 'Некорректный запрос на удаление.');
    header('Location: ' . appUrl('admin/contact-messages/index.php'));
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Сообщение не найдено.');
    header('Location: ' . appUrl('admin/contact-messages/index.php'));
    exit;
}

$stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = :id");
$stmt->execute(['id' => $id]);

adminSetFlash('success', 'Сообщение успешно удалено.');

header('Location: ' . appUrl('admin/contact-messages/index.php'));
exit;