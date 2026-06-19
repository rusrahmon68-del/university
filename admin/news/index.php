<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Новости';

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');

$sql = "
    SELECT
        n.id,
        n.title,
        n.slug,
        n.short_description,
        n.image,
        n.views,
        n.status,
        n.published_at,
        n.created_at,
        u.full_name AS author_name
    FROM news n
    LEFT JOIN users u ON u.id = n.created_by
    WHERE 1 = 1
";

$params = [];

if ($search !== '') {
    $sql .= " AND (n.title LIKE :search OR n.slug LIKE :search OR n.short_description LIKE :search)";
    $params['search'] = '%' . $search . '%';
}

if (in_array($status, ['draft', 'published'], true)) {
    $sql .= " AND n.status = :status";
    $params['status'] = $status;
}

$sql .= " ORDER BY n.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$news = $stmt->fetchAll();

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
            <h2>Список новостей</h2>
            <p>Здесь управляются новости сайта вуза.</p>
        </div>

        <a href="<?= appUrl('admin/news/create.php') ?>" class="btn-admin btn-primary-admin">
            Добавить новость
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

        <button type="submit" class="btn-admin btn-secondary-admin">Фильтр</button>
        <a href="<?= appUrl('admin/news/index.php') ?>" class="btn-admin btn-light-admin">Сброс</a>
    </form>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>Название</th>
                    <th>Slug</th>
                    <th>Статус</th>
                    <th>Просмотры</th>
                    <th>Дата публикации</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($news)): ?>
                    <tr>
                        <td colspan="8" class="empty-table">Новости пока не найдены.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($news as $item): ?>
                    <tr>
                        <td><?= (int)$item['id'] ?></td>
                        <td>
                            <?php if (!empty($item['image'])): ?>
                                <img
                                    src="<?= appUrl('assets/uploads/news/' . $item['image']) ?>"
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
                                    href="<?= appUrl('pages/news-details.php?slug=' . urlencode($item['slug'])) ?>"
                                    class="btn-small btn-view"
                                    target="_blank"
                                >
                                    Открыть
                                </a>

                                <a
                                    href="<?= appUrl('admin/news/edit.php?id=' . (int)$item['id']) ?>"
                                    class="btn-small btn-edit"
                                >
                                    Изменить
                                </a>

                                <form
                                    method="post"
                                    action="<?= appUrl('admin/news/delete.php') ?>"
                                    onsubmit="return confirm('Удалить эту новость?');"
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