<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Галерея';

function galleryStatusLabel(string $status): string
{
    return match ($status) {
        'published' => 'Опубликовано',
        'draft' => 'Черновик',
        default => $status,
    };
}

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');
$category = trim($_GET['category'] ?? '');

$categories = $pdo
    ->query("
        SELECT DISTINCT category
        FROM gallery_images
        WHERE category IS NOT NULL
          AND category != ''
        ORDER BY category ASC
    ")
    ->fetchAll();

$sql = "
    SELECT
        id,
        title,
        slug,
        description,
        category,
        image_path,
        original_image_name,
        image_alt,
        status,
        published_at,
        sort_order,
        created_at
    FROM gallery_images
    WHERE 1 = 1
";

$params = [];

if ($search !== '') {
    $sql .= " AND (
        title LIKE :search
        OR slug LIKE :search
        OR description LIKE :search
        OR image_alt LIKE :search
    )";
    $params['search'] = '%' . $search . '%';
}

if (in_array($status, ['draft', 'published'], true)) {
    $sql .= " AND status = :status";
    $params['status'] = $status;
}

if ($category !== '') {
    $sql .= " AND category = :category";
    $params['category'] = $category;
}

$sql .= " ORDER BY sort_order ASC, id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$images = $stmt->fetchAll();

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
            <h2>Галерея</h2>
            <p>Управление фотографиями университета.</p>
        </div>

        <a href="<?= appUrl('admin/gallery/create.php') ?>" class="btn-admin btn-primary-admin">
            Добавить фото
        </a>
    </div>

    <form method="get" class="admin-filter-form">
        <input
            type="text"
            name="search"
            value="<?= e($search) ?>"
            placeholder="Поиск по названию, slug, описанию"
        >

        <select name="category">
            <option value="">Все категории</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= e($cat['category']) ?>" <?= $category === $cat['category'] ? 'selected' : '' ?>>
                    <?= e($cat['category']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="status">
            <option value="">Все статусы</option>
            <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Опубликовано</option>
            <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Черновик</option>
        </select>

        <button type="submit" class="btn-admin btn-secondary-admin">Фильтр</button>
        <a href="<?= appUrl('admin/gallery/index.php') ?>" class="btn-admin btn-light-admin">Сброс</a>
    </form>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Статус</th>
                    <th>Публикация</th>
                    <th>Сорт.</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($images)): ?>
                    <tr>
                        <td colspan="8" class="empty-table">Фотографии пока не найдены.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($images as $item): ?>
                    <tr>
                        <td><?= (int)$item['id'] ?></td>

                        <td>
                            <?php if (!empty($item['image_path'])): ?>
                                <img
                                    src="<?= appUrl('assets/uploads/gallery/' . $item['image_path']) ?>"
                                    alt="<?= e($item['image_alt'] ?: $item['title']) ?>"
                                    class="admin-thumb"
                                >
                            <?php else: ?>
                                <span class="empty-image">—</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <strong><?= e($item['title']) ?></strong>
                            <div><code><?= e($item['slug']) ?></code></div>

                            <?php if (!empty($item['description'])): ?>
                                <div class="table-muted">
                                    <?= e(mb_substr($item['description'], 0, 120)) ?>...
                                </div>
                            <?php endif; ?>
                        </td>

                        <td><?= e($item['category'] ?? '—') ?></td>

                        <td>
                            <span class="status-badge status-<?= e($item['status']) ?>">
                                <?= e(galleryStatusLabel($item['status'])) ?>
                            </span>
                        </td>

                        <td><?= e($item['published_at'] ?? '—') ?></td>
                        <td><?= (int)$item['sort_order'] ?></td>

                        <td>
                            <div class="table-actions">
                                <a
                                    href="<?= appUrl('admin/gallery/edit.php?id=' . (int)$item['id']) ?>"
                                    class="btn-small btn-edit"
                                >
                                    Изменить
                                </a>

                                <form
                                    method="post"
                                    action="<?= appUrl('admin/gallery/delete.php') ?>"
                                    onsubmit="return confirm('Удалить это фото?');"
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