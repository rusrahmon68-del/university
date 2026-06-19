<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Кафедры';

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');
$facultyId = (int)($_GET['faculty_id'] ?? 0);

$faculties = $pdo
    ->query("SELECT id, title FROM faculties ORDER BY title ASC")
    ->fetchAll();

$sql = "
    SELECT
        d.id,
        d.faculty_id,
        d.title,
        d.slug,
        d.description,
        d.image,
        d.head_name,
        d.status,
        d.created_at,
        f.title AS faculty_title,
        f.slug AS faculty_slug
    FROM departments d
    INNER JOIN faculties f ON f.id = d.faculty_id
    WHERE 1 = 1
";

$params = [];

if ($search !== '') {
    $sql .= " AND (
        d.title LIKE :search
        OR d.slug LIKE :search
        OR d.head_name LIKE :search
        OR f.title LIKE :search
    )";
    $params['search'] = '%' . $search . '%';
}

if (in_array($status, ['active', 'inactive'], true)) {
    $sql .= " AND d.status = :status";
    $params['status'] = $status;
}

if ($facultyId > 0) {
    $sql .= " AND d.faculty_id = :faculty_id";
    $params['faculty_id'] = $facultyId;
}

$sql .= " ORDER BY d.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$departments = $stmt->fetchAll();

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
            <h2>Список кафедр</h2>
            <p>Кафедры создаются внутри факультетов.</p>
        </div>

        <a href="<?= appUrl('admin/departments/create.php') ?>" class="btn-admin btn-primary-admin">
            Добавить кафедру
        </a>
    </div>

    <form method="get" class="admin-filter-form">
        <input
            type="text"
            name="search"
            value="<?= e($search) ?>"
            placeholder="Поиск по названию, slug, заведующему"
        >

        <select name="faculty_id">
            <option value="0">Все факультеты</option>
            <?php foreach ($faculties as $faculty): ?>
                <option value="<?= (int)$faculty['id'] ?>" <?= $facultyId === (int)$faculty['id'] ? 'selected' : '' ?>>
                    <?= e($faculty['title']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="status">
            <option value="">Все статусы</option>
            <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Активно</option>
            <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Отключено</option>
        </select>

        <button type="submit" class="btn-admin btn-secondary-admin">Фильтр</button>
        <a href="<?= appUrl('admin/departments/index.php') ?>" class="btn-admin btn-light-admin">Сброс</a>
    </form>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>Факультет</th>
                    <th>Slug</th>
                    <th>Заведующий</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($departments)): ?>
                    <tr>
                        <td colspan="8" class="empty-table">Кафедры пока не найдены.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($departments as $item): ?>
                    <tr>
                        <td><?= (int)$item['id'] ?></td>
                        <td>
                            <?php if (!empty($item['image'])): ?>
                                <img
                                    src="<?= appUrl('assets/uploads/departments/' . $item['image']) ?>"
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
                        <td><?= e($item['faculty_title']) ?></td>
                        <td><code><?= e($item['slug']) ?></code></td>
                        <td><?= e($item['head_name'] ?? '—') ?></td>
                        <td>
                            <span class="status-badge status-<?= e($item['status']) ?>">
                                <?= e(activeStatusLabel($item['status'])) ?>
                            </span>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a
                                    href="<?= appUrl('pages/department-details.php?slug=' . urlencode($item['slug'])) ?>"
                                    class="btn-small btn-view"
                                    target="_blank"
                                >
                                    Открыть
                                </a>

                                <a
                                    href="<?= appUrl('admin/departments/edit.php?id=' . (int)$item['id']) ?>"
                                    class="btn-small btn-edit"
                                >
                                    Изменить
                                </a>

                                <form
                                    method="post"
                                    action="<?= appUrl('admin/departments/delete.php') ?>"
                                    onsubmit="return confirm('Удалить эту кафедру?');"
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