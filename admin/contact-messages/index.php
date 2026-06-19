<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Обратная связь';

function contactStatusLabel(string $status): string
{
    return match ($status) {
        'new' => 'Новое',
        'read' => 'Прочитано',
        'replied' => 'Отвечено',
        'archived' => 'Архив',
        default => $status,
    };
}

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');

$sql = "
    SELECT
        id,
        full_name,
        email,
        phone,
        subject,
        message,
        status,
        ip_address,
        created_at
    FROM contact_messages
    WHERE 1 = 1
";

$params = [];

if ($search !== '') {
    $sql .= " AND (
        full_name LIKE :search
        OR email LIKE :search
        OR phone LIKE :search
        OR subject LIKE :search
        OR message LIKE :search
    )";
    $params['search'] = '%' . $search . '%';
}

if (in_array($status, ['new', 'read', 'replied', 'archived'], true)) {
    $sql .= " AND status = :status";
    $params['status'] = $status;
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$messages = $stmt->fetchAll();

$flash = adminGetFlash();

require_once __DIR__ . '/../includes/header.php';
?>

<?php if ($flash): ?>
    <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-danger' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Сообщения обратной связи</h2>
            <p>Заявки, вопросы и обращения посетителей сайта.</p>
        </div>

        <a href="<?= appUrl('pages/contact.php') ?>" class="btn-admin btn-light-admin" target="_blank">
            Открыть форму
        </a>
    </div>

    <form method="get" class="admin-filter-form">
        <input
            type="text"
            name="search"
            value="<?= e($search) ?>"
            placeholder="Поиск по имени, телефону, email, теме"
        >

        <select name="status">
            <option value="">Все статусы</option>
            <option value="new" <?= $status === 'new' ? 'selected' : '' ?>>Новое</option>
            <option value="read" <?= $status === 'read' ? 'selected' : '' ?>>Прочитано</option>
            <option value="replied" <?= $status === 'replied' ? 'selected' : '' ?>>Отвечено</option>
            <option value="archived" <?= $status === 'archived' ? 'selected' : '' ?>>Архив</option>
        </select>

        <button type="submit" class="btn-admin btn-secondary-admin">Фильтр</button>
        <a href="<?= appUrl('admin/contact-messages/index.php') ?>" class="btn-admin btn-light-admin">Сброс</a>
    </form>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Отправитель</th>
                    <th>Тема</th>
                    <th>Сообщение</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($messages)): ?>
                    <tr>
                        <td colspan="7" class="empty-table">Сообщения пока не найдены.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($messages as $item): ?>
                    <tr class="<?= $item['status'] === 'new' ? 'contact-row-new' : '' ?>">
                        <td><?= (int)$item['id'] ?></td>
                        <td>
                            <strong><?= e($item['full_name']) ?></strong>

                            <?php if (!empty($item['email'])): ?>
                                <div class="table-muted"><?= e($item['email']) ?></div>
                            <?php endif; ?>

                            <?php if (!empty($item['phone'])): ?>
                                <div class="table-muted"><?= e($item['phone']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= e($item['subject'] ?? 'Без темы') ?></td>
                        <td><?= e(mb_substr($item['message'], 0, 120)) ?>...</td>
                        <td>
                            <span class="status-badge status-<?= e($item['status']) ?>">
                                <?= e(contactStatusLabel($item['status'])) ?>
                            </span>
                        </td>
                        <td><?= e(date('d.m.Y H:i', strtotime($item['created_at']))) ?></td>
                        <td>
                            <div class="table-actions">
                                <a
                                    href="<?= appUrl('admin/contact-messages/view.php?id=' . (int)$item['id']) ?>"
                                    class="btn-small btn-view"
                                >
                                    Открыть
                                </a>

                                <form
                                    method="post"
                                    action="<?= appUrl('admin/contact-messages/delete.php') ?>"
                                    onsubmit="return confirm('Удалить это сообщение?');"
                                >
                                    <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                    <button type="submit" class="btn-small btn-delete">
                                        Удалить
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>