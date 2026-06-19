<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Статьи';

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');

$sql = "
    SELECT
        a.id,
        a.title,
        a.slug,
        a.short_description,
        a.image,
        a.author_name,
        a.views,
        a.status,
        a.published_at,
        a.created_at,
        u.full_name AS created_by_name
    FROM articles a
    LEFT JOIN users u ON u.id = a.created_by
    WHERE 1 = 1
";

$params = [];

if ($search !== '') {
    $sql .= " AND (
        a.title LIKE :search
        OR a.slug LIKE :search
        OR a.short_description LIKE :search
        OR a.author_name LIKE :search
    )";
    $params['search'] = '%' . $search . '%';
}

if (in_array($status, ['draft', 'published'], true)) {
    $sql .= " AND a.status = :status";
    $params['status'] = $status;
}

$sql .= " ORDER BY a.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();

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
            <h2>Список статей</h2>
            <p>Здесь управляются статьи сайта вуза.</p>
        </div>

        <a href="<?= appUrl('admin/articles/create.php') ?>" class="btn-admin btn-primary-admin">
            Добавить статью
        </a>
    </div>

    <form method="get" class="admin-filter-form">
        <input
            type="text"
            name="search"
            value="<?= e($search) ?>"
            placeholder="Поиск по названию, slug, автору"
        >

        <select name="status">
            <option value="">Все статусы</option>
            <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Опубликовано</option>
            <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Черновик</option>
        </select>

        <button type="submit" class="btn-admin btn-secondary-admin">Фильтр</button>
        <a href="<?= appUrl('admin/articles/index.php') ?>" class="btn-admin btn-light-admin">Сброс</a>
    </form>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>Название</th>
                    <th>Автор</th>
                    <th>Slug</th>
                    <th>Статус</th>
                    <th>Просмотры</th>
                    <th>Дата публикации</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($articles)): ?>
                    <tr>
                        <td colspan="9" class="empty-table">Статьи пока не найдены.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($articles as $item): ?>
                    <tr>
                        <td><?= (int)$item['id'] ?></td>
                        <td>
                            <?php if (!empty($item['image'])): ?>
                                <img
                                    src="<?= appUrl('assets/uploads/articles/' . $item['image']) ?>"
                                    alt="<?= e($item['title']) ?>"
                                    class="admin-thumb"
                                >
                            <?php else: ?>
                                <span class="empty-image">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= e($item['title']) ?></strong>
                            <?php if (!empty($item['short_description'])): ?>
                                <div class="table-muted"><?= e($item['short_description']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= e($item['author_name'] ?? '—') ?></td>
                        <td><code><?= e($item['slug']) ?></code></td>
                        <td>
                            <span class="status-badge status-<?= e($item['status']) ?>">
                                <?= e(pageStatusLabel($item['status'])) ?>
                            </span>
                        </td>
                        <td><?= (int)$item['views'] ?></td>
                        <td><?= e($item['published_at'] ?? '—') ?></td>
                        <td>
                            <div class="table-actions">
                                <a
                                    href="<?= appUrl('pages/article-details.php?slug=' . urlencode($item['slug'])) ?>"
                                    class="btn-small btn-view"
                                    target="_blank"
                                >
                                    Открыть
                                </a>

                                <a
                                    href="<?= appUrl('admin/articles/edit.php?id=' . (int)$item['id']) ?>"
                                    class="btn-small btn-edit"
                                >
                                    Изменить
                                </a>

                                <form
                                    method="post"
                                    action="<?= appUrl('admin/articles/delete.php') ?>"
                                    onsubmit="return confirm('Удалить эту статью?');"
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