<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Документы';

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');
$category = trim($_GET['category'] ?? '');

$categories = $pdo
    ->query("
        SELECT DISTINCT category
        FROM documents
        WHERE category IS NOT NULL
          AND category != ''
        ORDER BY category ASC
    ")
    ->fetchAll();

$sql = "
    SELECT
        d.id,
        d.title,
        d.slug,
        d.description,
        d.category,
        d.file_path,
        d.original_file_name,
        d.file_type,
        d.file_size,
        d.downloads_count,
        d.status,
        d.published_at,
        d.sort_order,
        d.created_at,
        u.full_name AS author_name
    FROM documents d
    LEFT JOIN users u ON u.id = d.created_by
    WHERE 1 = 1
";

$params = [];

if ($search !== '') {
    $sql .= " AND (
        d.title LIKE :search
        OR d.slug LIKE :search
        OR d.description LIKE :search
        OR d.original_file_name LIKE :search
    )";
    $params['search'] = '%' . $search . '%';
}

if (in_array($status, ['draft', 'published'], true)) {
    $sql .= " AND d.status = :status";
    $params['status'] = $status;
}

if ($category !== '') {
    $sql .= " AND d.category = :category";
    $params['category'] = $category;
}

$sql .= " ORDER BY d.sort_order ASC, d.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$documents = $stmt->fetchAll();

$flash = adminGetFlash();

function documentHumanSize(?int $bytes): string
{
    if (!$bytes || $bytes <= 0) {
        return '—';
    }

    if ($bytes >= 1024 * 1024) {
        return round($bytes / 1024 / 1024, 2) . ' МБ';
    }

    return round($bytes / 1024, 2) . ' КБ';
}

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
            <h2>Список документов</h2>
            <p>Здесь управляются документы сайта: PDF, Word, Excel, PowerPoint и архивы.</p>
        </div>

        <a href="<?= appUrl('admin/documents/create.php') ?>" class="btn-admin btn-primary-admin">
            Добавить документ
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
        <a href="<?= appUrl('admin/documents/index.php') ?>" class="btn-admin btn-light-admin">Сброс</a>
    </form>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Документ</th>
                    <th>Категория</th>
                    <th>Файл</th>
                    <th>Размер</th>
                    <th>Скачиваний</th>
                    <th>Статус</th>
                    <th>Сорт.</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($documents)): ?>
                    <tr>
                        <td colspan="9" class="empty-table">Документы пока не найдены.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($documents as $item): ?>
                    <tr>
                        <td><?= (int)$item['id'] ?></td>
                        <td>
                            <strong><?= e($item['title']) ?></strong>
                            <div><code><?= e($item['slug']) ?></code></div>

                            <?php if (!empty($item['description'])): ?>
                                <div class="table-muted">
                                    <?= e($item['description']) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?= e($item['category'] ?? '—') ?></td>
                        <td>
                            <?php if (!empty($item['file_path'])): ?>
                                <a
                                    href="<?= appUrl('pages/document-download.php?id=' . (int)$item['id']) ?>"
                                    target="_blank"
                                    class="file-link"
                                >
                                    <?= e($item['original_file_name'] ?? $item['file_path']) ?>
                                </a>
                                <div class="table-muted"><?= e($item['file_type'] ?? '') ?></div>
                            <?php else: ?>
                                <span class="table-muted">Файл не загружен</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e(documentHumanSize((int)($item['file_size'] ?? 0))) ?></td>
                        <td><?= (int)$item['downloads_count'] ?></td>
                        <td>
                            <span class="status-badge status-<?= e($item['status']) ?>">
                                <?= e(pageStatusLabel($item['status'])) ?>
                            </span>
                        </td>
                        <td><?= (int)$item['sort_order'] ?></td>
                        <td>
                            <div class="table-actions">
                                <a
                                    href="<?= appUrl('admin/documents/edit.php?id=' . (int)$item['id']) ?>"
                                    class="btn-small btn-edit"
                                >
                                    Изменить
                                </a>

                                <form
                                    method="post"
                                    action="<?= appUrl('admin/documents/delete.php') ?>"
                                    onsubmit="return confirm('Удалить этот документ?');"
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