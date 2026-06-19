<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Объявления';

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');
$important = trim($_GET['important'] ?? '');

$sql = "
    SELECT
        a.id,
        a.title,
        a.slug,
        a.short_description,
        a.file_path,
        a.is_important,
        a.views,
        a.status,
        a.start_date,
        a.end_date,
        a.created_at,
        u.full_name AS author_name
    FROM announcements a
    LEFT JOIN users u ON u.id = a.created_by
    WHERE 1 = 1
";

$params = [];

if ($search !== '') {
    $sql .= " AND (
        a.title LIKE :search
        OR a.slug LIKE :search
        OR a.short_description LIKE :search
    )";
    $params['search'] = '%' . $search . '%';
}

if (in_array($status, ['draft', 'published'], true)) {
    $sql .= " AND a.status = :status";
    $params['status'] = $status;
}

if ($important === '1') {
    $sql .= " AND a.is_important = 1";
}

$sql .= " ORDER BY a.is_important DESC, a.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$announcements = $stmt->fetchAll();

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
            <h2>Список объявлений</h2>
            <p>Здесь управляются объявления сайта вуза.</p>
        </div>

        <a href="<?= appUrl('admin/announcements/create.php') ?>" class="btn-admin btn-primary-admin">
            Добавить объявление
        </a>
    </div>

    <form method="get" class="admin-filter-form">
        <input
            type="text"
            name="search"
            value="<?= e($search) ?>"
            placeholder="Поиск по названию, slug или описанию"
        >

        <select name="status">
            <option value="">Все статусы</option>
            <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Опубликовано</option>
            <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Черновик</option>
        </select>

        <select name="important">
            <option value="">Все</option>
            <option value="1" <?= $important === '1' ? 'selected' : '' ?>>Только важные</option>
        </select>

        <button type="submit" class="btn-admin btn-secondary-admin">Фильтр</button>
        <a href="<?= appUrl('admin/announcements/index.php') ?>" class="btn-admin btn-light-admin">Сброс</a>
    </form>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Slug</th>
                    <th>Важное</th>
                    <th>Файл</th>
                    <th>Статус</th>
                    <th>Срок</th>
                    <th>Просмотры</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($announcements)): ?>
                    <tr>
                        <td colspan="9" class="empty-table">Объявления пока не найдены.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($announcements as $item): ?>
                    <tr>
                        <td><?= (int)$item['id'] ?></td>
                        <td>
                            <strong><?= e($item['title']) ?></strong>
                            <?php if (!empty($item['short_description'])): ?>
                                <div class="table-muted"><?= e($item['short_description']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><code><?= e($item['slug']) ?></code></td>
                        <td>
                            <?php if ((int)$item['is_important'] === 1): ?>
                                <span class="important-badge">Важное</span>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($item['file_path'])): ?>
                                <a
                                    href="<?= appUrl('assets/uploads/announcements/' . $item['file_path']) ?>"
                                    target="_blank"
                                    class="file-link"
                                >
                                    Файл
                                </a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="status-badge status-<?= e($item['status']) ?>">
                                <?= e(pageStatusLabel($item['status'])) ?>
                            </span>
                        </td>
                        <td>
                            <div class="table-muted">
                                c <?= e($item['start_date'] ?? '—') ?><br>
                                до <?= e($item['end_date'] ?? '—') ?>
                            </div>
                        </td>
                        <td><?= (int)$item['views'] ?></td>
                        <td>
                            <div class="table-actions">
                                <a
                                    href="<?= appUrl('pages/announcement-details.php?slug=' . urlencode($item['slug'])) ?>"
                                    class="btn-small btn-view"
                                    target="_blank"
                                >
                                    Открыть
                                </a>

                                <a
                                    href="<?= appUrl('admin/announcements/edit.php?id=' . (int)$item['id']) ?>"
                                    class="btn-small btn-edit"
                                >
                                    Изменить
                                </a>

                                <form
                                    method="post"
                                    action="<?= appUrl('admin/announcements/delete.php') ?>"
                                    onsubmit="return confirm('Удалить это объявление?');"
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