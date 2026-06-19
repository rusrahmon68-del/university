<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Просмотр сообщения';

function contactViewStatusLabel(string $status): string
{
    return match ($status) {
        'new' => 'Новое',
        'read' => 'Прочитано',
        'replied' => 'Отвечено',
        'archived' => 'Архив',
        default => $status,
    };
}

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Сообщение не найдено.');
    header('Location: ' . appUrl('admin/contact-messages/index.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$message = $stmt->fetch();

if (!$message) {
    adminSetFlash('danger', 'Сообщение не найдено.');
    header('Location: ' . appUrl('admin/contact-messages/index.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newStatus = trim($_POST['status'] ?? '');

    if (in_array($newStatus, ['new', 'read', 'replied', 'archived'], true)) {
        $stmt = $pdo->prepare("
            UPDATE contact_messages
            SET status = :status
            WHERE id = :id
        ");

        $stmt->execute([
            'status' => $newStatus,
            'id' => $id,
        ]);

        adminSetFlash('success', 'Статус сообщения обновлён.');

        header('Location: ' . appUrl('admin/contact-messages/view.php?id=' . $id));
        exit;
    }
}

if ($message['status'] === 'new') {
    $stmt = $pdo->prepare("
        UPDATE contact_messages
        SET status = 'read'
        WHERE id = :id
    ");
    $stmt->execute(['id' => $id]);

    $message['status'] = 'read';
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Сообщение #<?= (int)$message['id'] ?></h2>
            <p>Дата отправки: <?= e(date('d.m.Y H:i', strtotime($message['created_at']))) ?></p>
        </div>

        <a href="<?= appUrl('admin/contact-messages/index.php') ?>" class="btn-admin btn-light-admin">
            Назад
        </a>
    </div>

    <div class="contact-message-view">
        <div class="contact-message-meta">
            <div>
                <strong>Имя</strong>
                <span><?= e($message['full_name']) ?></span>
            </div>

            <div>
                <strong>Email</strong>
                <span><?= e($message['email'] ?? '—') ?></span>
            </div>

            <div>
                <strong>Телефон</strong>
                <span><?= e($message['phone'] ?? '—') ?></span>
            </div>

            <div>
                <strong>Статус</strong>
                <span><?= e(contactViewStatusLabel($message['status'])) ?></span>
            </div>

            <div>
                <strong>IP</strong>
                <span><?= e($message['ip_address'] ?? '—') ?></span>
            </div>
        </div>

        <div class="contact-message-content">
            <h3><?= e($message['subject'] ?: 'Без темы') ?></h3>
            <p><?= nl2br(e($message['message'])) ?></p>
        </div>

        <form method="post" class="admin-form contact-status-form">
            <div class="form-group">
                <label for="status">Изменить статус</label>
                <select id="status" name="status">
                    <option value="new" <?= $message['status'] === 'new' ? 'selected' : '' ?>>Новое</option>
                    <option value="read" <?= $message['status'] === 'read' ? 'selected' : '' ?>>Прочитано</option>
                    <option value="replied" <?= $message['status'] === 'replied' ? 'selected' : '' ?>>Отвечено</option>
                    <option value="archived" <?= $message['status'] === 'archived' ? 'selected' : '' ?>>Архив</option>
                </select>
            </div>

            <button type="submit" class="btn-admin btn-primary-admin">
                Сохранить статус
            </button>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>