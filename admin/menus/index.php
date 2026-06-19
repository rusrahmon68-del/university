<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Меню сайта';

$stmt = $pdo->query("
    SELECT
        m.*,
        COUNT(mi.id) AS items_count
    FROM menus m
    LEFT JOIN menu_items mi ON mi.menu_id = m.id
    GROUP BY m.id
    ORDER BY m.id DESC
");

$menus = $stmt->fetchAll();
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
            <h2>Список меню</h2>
            <p>Меню — это группа навигации: верхнее меню, футер, мобильное меню.</p>
        </div>

        <a href="<?= appUrl('admin/menus/create.php') ?>" class="btn-admin btn-primary-admin">
            Добавить меню
        </a>
    </div>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Slug</th>
                    <th>Позиция</th>
                    <th>Статус</th>
                    <th>Пунктов</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($menus)): ?>
                    <tr>
                        <td colspan="7" class="empty-table">Меню пока нет.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($menus as $menu): ?>
                    <tr>
                        <td><?= (int)$menu['id'] ?></td>
                        <td><strong><?= e($menu['name']) ?></strong></td>
                        <td><code><?= e($menu['slug']) ?></code></td>
                        <td><?= e(menuPositionLabel($menu['position'])) ?></td>
                        <td>
                            <span class="status-badge status-<?= e($menu['status']) ?>">
                                <?= e(activeStatusLabel($menu['status'])) ?>
                            </span>
                        </td>
                        <td><?= (int)$menu['items_count'] ?></td>
                        <td>
                            <div class="table-actions">
                                <a
                                    href="<?= appUrl('admin/menu-items/index.php?menu_id=' . (int)$menu['id']) ?>"
                                    class="btn-small btn-view"
                                >
                                    Пункты
                                </a>

                                <a
                                    href="<?= appUrl('admin/menus/edit.php?id=' . (int)$menu['id']) ?>"
                                    class="btn-small btn-edit"
                                >
                                    Изменить
                                </a>

                                <form
                                    method="post"
                                    action="<?= appUrl('admin/menus/delete.php') ?>"
                                    onsubmit="return confirm('Удалить это меню вместе со всеми пунктами?');"
                                >
                                    <input type="hidden" name="id" value="<?= (int)$menu['id'] ?>">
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