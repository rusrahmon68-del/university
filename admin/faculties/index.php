<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Факультеты';

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');

$sql = "
    SELECT
        id,
        title,
        slug,
        description,
        image,
        dean_name,
        status,
        created_at
    FROM faculties
    WHERE 1 = 1
";

$params = [];

if ($search !== '') {
    $sql .= " AND (
        title LIKE :search
        OR slug LIKE :search
        OR dean_name LIKE :search
    )";
    $params['search'] = '%' . $search . '%';
}

if (in_array($status, ['active', 'inactive'], true)) {
    $sql .= " AND status = :status";
    $params['status'] = $status;
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$faculties = $stmt->fetchAll();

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
            <h2>Список факультетов</h2>
            <p>Здесь управляются факультеты университета.</p>
        </div>

        <a href="<?= appUrl('admin/faculties/create.php') ?>" class="btn-admin btn-primary-admin">
            Добавить факультет
        </a>
    </div>

    <form method="get" class="admin-filter-form">
        <input
            type="text"
            name="search"
            value="<?= e($search) ?>"
            placeholder="Поиск по названию, slug или декану"
        >

        <select name="status">
            <option value="">Все статусы</option>
            <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Активно</option>
            <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Отключено</option>
        </select>

        <button type="submit" class="btn-admin btn-secondary-admin">Фильтр</button>
        <a href="<?= appUrl('admin/faculties/index.php') ?>" class="btn-admin btn-light-admin">Сброс</a>
    </form>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>Название</th>
                    <th>Slug</th>
                    <th>Декан</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($faculties)): ?>
                    <tr>
                        <td colspan="8" class="empty-table">Факультеты пока не найдены.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($faculties as $item): ?>
                    <tr>
                        <td><?= (int)$item['id'] ?></td>
                        <td>
                            <?php if (!empty($item['image'])): ?>
                                <img
                                    src="<?= appUrl('assets/uploads/faculties/' . $item['image']) ?>"
                                    alt="<?= e($item['title']) ?>"
                                    class="admin-thumb"
                                >
                            <?php else: ?>
                                <span class="empty-image">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= e($item['title']) ?></strong>
                            <?php if (!empty($item['description'])): ?>
                                <div class="table-muted">
                                    <?= e(mb_substr(strip_tags($item['description']), 0, 120)) ?>...
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><code><?= e($item['slug']) ?></code></td>
                        <td><?= e($item['dean_name'] ?? '—') ?></td>
                        <td>
                            <span class="status-badge status-<?= e($item['status']) ?>">
                                <?= e(activeStatusLabel($item['status'])) ?>
                            </span>
                        </td>
                        <td><?= e($item['created_at']) ?></td>
                        <td>
                            <div class="table-actions">
                                <a
                                    href="<?= appUrl('pages/faculty-details.php?slug=' . urlencode($item['slug'])) ?>"
                                    class="btn-small btn-view"
                                    target="_blank"
                                >
                                    Открыть
                                </a>

                                <a
                                    href="<?= appUrl('admin/faculties/edit.php?id=' . (int)$item['id']) ?>"
                                    class="btn-small btn-edit"
                                >
                                    Изменить
                                </a>

                                <form
                                    method="post"
                                    action="<?= appUrl('admin/faculties/delete.php') ?>"
                                    onsubmit="return confirm('Удалить этот факультет?');"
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