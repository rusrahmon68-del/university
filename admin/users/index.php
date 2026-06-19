<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Пользователи админки';

function userRoleLabel(string $role): string
{
    return match ($role) {
        'super_admin' => 'Главный администратор',
        'admin' => 'Администратор',
        'editor' => 'Редактор',
        default => $role,
    };
}

function userStatusLabel(string $status): string
{
    return match ($status) {
        'active' => 'Активен',
        'inactive' => 'Отключён',
        default => $status,
    };
}

$search = trim($_GET['search'] ?? '');
$role = trim($_GET['role'] ?? '');
$status = trim($_GET['status'] ?? '');

$sql = "
    SELECT
        id,
        username,
        full_name,
        email,
        role,
        status,
        created_at,
        updated_at
    FROM users
    WHERE 1 = 1
";

$params = [];

if ($search !== '') {
    $sql .= " AND (
        username LIKE :search
        OR full_name LIKE :search
        OR email LIKE :search
    )";
    $params['search'] = '%' . $search . '%';
}

if (in_array($role, ['super_admin', 'admin', 'editor'], true)) {
    $sql .= " AND role = :role";
    $params['role'] = $role;
}

if (in_array($status, ['active', 'inactive'], true)) {
    $sql .= " AND status = :status";
    $params['status'] = $status;
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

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
            <h2>Пользователи админки</h2>
            <p>Управление администраторами и редакторами сайта.</p>
        </div>

        <a href="<?= appUrl('admin/users/create.php') ?>" class="btn-admin btn-primary-admin">
            Добавить пользователя
        </a>
    </div>

    <form method="get" class="admin-filter-form">
        <input
            type="text"
            name="search"
            value="<?= e($search) ?>"
            placeholder="Поиск по логину, ФИО, email"
        >

        <select name="role">
            <option value="">Все роли</option>
            <option value="super_admin" <?= $role === 'super_admin' ? 'selected' : '' ?>>Главный администратор</option>
            <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Администратор</option>
            <option value="editor" <?= $role === 'editor' ? 'selected' : '' ?>>Редактор</option>
        </select>

        <select name="status">
            <option value="">Все статусы</option>
            <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Активен</option>
            <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Отключён</option>
        </select>

        <button type="submit" class="btn-admin btn-secondary-admin">Фильтр</button>
        <a href="<?= appUrl('admin/users/index.php') ?>" class="btn-admin btn-light-admin">Сброс</a>
    </form>

    <div class="role-help-box">
        <strong>Роли:</strong>
        <span><b>Главный администратор</b> — полный доступ.</span>
        <span><b>Администратор</b> — управление контентом и разделами.</span>
        <span><b>Редактор</b> — работа с публикациями.</span>
    </div>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Пользователь</th>
                    <th>Email</th>
                    <th>Роль</th>
                    <th>Статус</th>
                    <th>Создан</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="7" class="empty-table">Пользователи пока не найдены.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= (int)$user['id'] ?></td>

                        <td>
                            <strong><?= e($user['full_name'] ?: $user['username']) ?></strong>
                            <div><code><?= e($user['username']) ?></code></div>
                        </td>

                        <td><?= e($user['email'] ?? '—') ?></td>

                        <td>
                            <span class="role-badge role-<?= e($user['role']) ?>">
                                <?= e(userRoleLabel($user['role'])) ?>
                            </span>
                        </td>

                        <td>
                            <span class="status-badge status-<?= e($user['status']) ?>">
                                <?= e(userStatusLabel($user['status'])) ?>
                            </span>
                        </td>

                        <td><?= e($user['created_at'] ? date('d.m.Y H:i', strtotime($user['created_at'])) : '—') ?></td>

                        <td>
                            <div class="table-actions">
                                <a
                                    href="<?= appUrl('admin/users/edit.php?id=' . (int)$user['id']) ?>"
                                    class="btn-small btn-edit"
                                >
                                    Изменить
                                </a>

                                <form
                                    method="post"
                                    action="<?= appUrl('admin/users/delete.php') ?>"
                                    onsubmit="return confirm('Удалить этого пользователя?');"
                                >
                                    <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">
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