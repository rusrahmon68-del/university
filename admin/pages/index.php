<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Динамические страницы';

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');

$sql = "
    SELECT
        p.id,
        p.title,
        p.slug,
        p.status,
        p.created_at,
        p.updated_at,
        u.full_name AS author_name
    FROM pages p
    LEFT JOIN users u ON u.id = p.created_by
    WHERE 1 = 1
";

$params = [];

if ($search !== '') {
    $sql .= " AND (p.title LIKE :search OR p.slug LIKE :search)";
    $params['search'] = '%' . $search . '%';
}

if (in_array($status, ['draft', 'published'], true)) {
    $sql .= " AND p.status = :status";
    $params['status'] = $status;
}

$sql .= " ORDER BY p.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pages = $stmt->fetchAll();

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
            <h2>Список страниц</h2>
            <p>Здесь управляются все динамические страницы сайта.</p>
        </div>

        <a href="<?= appUrl('admin/pages/create.php') ?>" class="btn-admin btn-primary-admin">
            Добавить страницу
        </a>
    </div>

    <form method="get" class="admin-filter-form">
        <input
            type="text"
            name="search"
            value="<?= e($search) ?>"
            placeholder="Поиск по названию или slug"
        >

        <select name="status">
            <option value="">Все статусы</option>
            <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Опубликовано</option>
            <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Черновик</option>
        </select>

        <button type="submit" class="btn-admin btn-secondary-admin">Фильтр</button>
        <a href="<?= appUrl('admin/pages/index.php') ?>" class="btn-admin btn-light-admin">Сброс</a>
    </form>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Slug</th>
                    <th>Статус</th>
                    <th>Автор</th>
                    <th>Создано</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pages)): ?>
                    <tr>
                        <td colspan="7" class="empty-table">Страницы пока не найдены.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($pages as $item): ?>
                    <tr>
                        <td><?= (int)$item['id'] ?></td>
                        <td>
                            <strong><?= e($item['title']) ?></strong>
                        </td>
                        <td>
                            <code><?= e($item['slug']) ?></code>
                        </td>
                        <td>
                            <span class="status-badge status-<?= e($item['status']) ?>">
                                <?= e(pageStatusLabel($item['status'])) ?>
                            </span>
                        </td>
                        <td><?= e($item['author_name'] ?? '—') ?></td>
                        <td><?= e($item['created_at']) ?></td>
                        <td>
                            <div class="table-actions">
                                <a
                                    href="<?= appUrl('page.php?slug=' . urlencode($item['slug'])) ?>"
                                    class="btn-small btn-view"
                                    target="_blank"
                                >
                                    Открыть
                                </a>

                                <a
                                    href="<?= appUrl('admin/pages/edit.php?id=' . (int)$item['id']) ?>"
                                    class="btn-small btn-edit"
                                >
                                    Изменить
                                </a>

                                <form
                                    method="post"
                                    action="<?= appUrl('admin/pages/delete.php') ?>"
                                    onsubmit="return confirm('Удалить эту страницу?');"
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