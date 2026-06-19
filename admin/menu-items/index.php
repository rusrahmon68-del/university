<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Пункты меню';

$menus = $pdo
    ->query("SELECT id, name, slug FROM menus ORDER BY id ASC")
    ->fetchAll();

$menuId = (int)($_GET['menu_id'] ?? 0);

if ($menuId <= 0 && !empty($menus)) {
    $menuId = (int)$menus[0]['id'];
}

$currentMenu = null;

if ($menuId > 0) {
    $stmt = $pdo->prepare("
        SELECT *
        FROM menus
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute(['id' => $menuId]);
    $currentMenu = $stmt->fetch();
}

$items = [];

if ($currentMenu) {
    $stmt = $pdo->prepare("
        SELECT
            mi.*,
            p.title AS page_title,
            parent.title AS parent_title
        FROM menu_items mi
        LEFT JOIN pages p ON p.id = mi.page_id
        LEFT JOIN menu_items parent ON parent.id = mi.parent_id
        WHERE mi.menu_id = :menu_id
        ORDER BY
            COALESCE(mi.parent_id, 0) ASC,
            mi.sort_order ASC,
            mi.id ASC
    ");

    $stmt->execute(['menu_id' => $menuId]);
    $items = $stmt->fetchAll();
}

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
            <h2>Пункты меню</h2>
            <p>Здесь создаются ссылки верхнего меню, подменю и порядок вывода.</p>
        </div>

        <?php if ($currentMenu): ?>
            <a
                href="<?= appUrl('admin/menu-items/create.php?menu_id=' . (int)$menuId) ?>"
                class="btn-admin btn-primary-admin"
            >
                Добавить пункт
            </a>
        <?php endif; ?>
    </div>

    <form method="get" class="admin-filter-form menu-filter-form">
        <select name="menu_id">
            <?php foreach ($menus as $menu): ?>
                <option value="<?= (int)$menu['id'] ?>" <?= $menuId === (int)$menu['id'] ? 'selected' : '' ?>>
                    <?= e($menu['name']) ?> / <?= e($menu['slug']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn-admin btn-secondary-admin">
            Показать
        </button>

        <a href="<?= appUrl('admin/menus/index.php') ?>" class="btn-admin btn-light-admin">
            Все меню
        </a>
    </form>

    <?php if (!$currentMenu): ?>
        <div class="alert alert-danger">
            Сначала создайте меню.
        </div>
    <?php else: ?>
        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Родитель</th>
                        <th>Тип</th>
                        <th>Страница / URL</th>
                        <th>Порядок</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items)): ?>
                        <tr>
                            <td colspan="8" class="empty-table">
                                Пунктов меню пока нет.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= (int)$item['id'] ?></td>
                            <td>
                                <strong>
                                    <?= $item['parent_id'] ? '— ' : '' ?><?= e($item['title']) ?>
                                </strong>
                            </td>
                            <td><?= e($item['parent_title'] ?? '—') ?></td>
                            <td><?= e(menuItemTypeLabel($item['type'])) ?></td>
                            <td>
                                <?php if ($item['type'] === 'page'): ?>
                                    <?= e($item['page_title'] ?? 'Страница не выбрана') ?>
                                <?php elseif ($item['type'] === 'custom'): ?>
                                    <code><?= e($item['url'] ?? '') ?></code>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                            <td><?= (int)$item['sort_order'] ?></td>
                            <td>
                                <span class="status-badge status-<?= e($item['status']) ?>">
                                    <?= e(activeStatusLabel($item['status'])) ?>
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a
                                        href="<?= appUrl('admin/menu-items/edit.php?id=' . (int)$item['id']) ?>"
                                        class="btn-small btn-edit"
                                    >
                                        Изменить
                                    </a>

                                    <form
                                        method="post"
                                        action="<?= appUrl('admin/menu-items/delete.php') ?>"
                                        onsubmit="return confirm('Удалить пункт меню? Если у него есть подпункты, они тоже будут удалены.');"
                                    >
                                        <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                        <input type="hidden" name="menu_id" value="<?= (int)$menuId ?>">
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
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>