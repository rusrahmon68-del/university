<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Пункт меню не найден.');
    header('Location: ' . appUrl('admin/menu-items/index.php'));
    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM menu_items
    WHERE id = :id
    LIMIT 1
");

$stmt->execute(['id' => $id]);
$item = $stmt->fetch();

if (!$item) {
    adminSetFlash('danger', 'Пункт меню не найден.');
    header('Location: ' . appUrl('admin/menu-items/index.php'));
    exit;
}

$pageTitle = 'Редактировать пункт меню';

$menus = $pdo
    ->query("SELECT id, name FROM menus ORDER BY id ASC")
    ->fetchAll();

$pages = $pdo
    ->query("SELECT id, title, slug FROM pages ORDER BY title ASC")
    ->fetchAll();

$errors = [];

$form = [
    'menu_id' => (int)$item['menu_id'],
    'parent_id' => $item['parent_id'] ?? '',
    'title' => $item['title'],
    'type' => $item['type'],
    'page_id' => $item['page_id'] ?? '',
    'url' => $item['url'] ?? '',
    'target' => $item['target'],
    'sort_order' => (int)$item['sort_order'],
    'status' => $item['status'],
];

function loadParentItemsForMenu(PDO $pdo, int $menuId, int $currentId): array
{
    $stmt = $pdo->prepare("
        SELECT id, title, parent_id
        FROM menu_items
        WHERE menu_id = :menu_id
          AND id != :current_id
          AND IFNULL(parent_id, 0) != :current_id_as_parent
        ORDER BY COALESCE(parent_id, 0), sort_order, id
    ");

    $stmt->execute([
        'menu_id' => $menuId,
        'current_id' => $currentId,
        'current_id_as_parent' => $currentId,
    ]);

    return $stmt->fetchAll();
}

$parentItems = loadParentItemsForMenu($pdo, (int)$form['menu_id'], $id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['menu_id'] = (int)($_POST['menu_id'] ?? 0);
    $form['parent_id'] = trim($_POST['parent_id'] ?? '');
    $form['title'] = trim($_POST['title'] ?? '');
    $form['type'] = trim($_POST['type'] ?? 'page');
    $form['page_id'] = trim($_POST['page_id'] ?? '');
    $form['url'] = trim($_POST['url'] ?? '');
    $form['target'] = trim($_POST['target'] ?? '_self');
    $form['sort_order'] = (int)($_POST['sort_order'] ?? 0);
    $form['status'] = trim($_POST['status'] ?? 'active');

    if ($form['menu_id'] <= 0) {
        $errors[] = 'Выберите меню.';
    }

    if ($form['title'] === '') {
        $errors[] = 'Введите название пункта меню.';
    }

    if (!in_array($form['type'], validMenuItemTypes(), true)) {
        $errors[] = 'Некорректный тип пункта меню.';
    }

    if ($form['type'] === 'page' && (int)$form['page_id'] <= 0) {
        $errors[] = 'Для типа «Страница» нужно выбрать страницу.';
    }

    if ($form['type'] === 'custom' && $form['url'] === '') {
        $errors[] = 'Для типа «Своя ссылка» нужно указать URL.';
    }

    if (!in_array($form['target'], ['_self', '_blank'], true)) {
        $errors[] = 'Некорректный target.';
    }

    if (!in_array($form['status'], ['active', 'inactive'], true)) {
        $errors[] = 'Некорректный статус.';
    }

    $parentId = $form['parent_id'] !== '' ? (int)$form['parent_id'] : null;

    if ($parentId === $id) {
        $errors[] = 'Пункт меню не может быть родителем самого себя.';
    }

    $pageId = $form['page_id'] !== '' ? (int)$form['page_id'] : null;

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE menu_items
            SET
                menu_id = :menu_id,
                parent_id = :parent_id,
                title = :title,
                type = :type,
                page_id = :page_id,
                url = :url,
                target = :target,
                sort_order = :sort_order,
                status = :status
            WHERE id = :id
        ");

        $stmt->execute([
            'menu_id' => $form['menu_id'],
            'parent_id' => $parentId,
            'title' => $form['title'],
            'type' => $form['type'],
            'page_id' => $form['type'] === 'page' ? $pageId : null,
            'url' => $form['type'] === 'custom' ? $form['url'] : null,
            'target' => $form['target'],
            'sort_order' => $form['sort_order'],
            'status' => $form['status'],
            'id' => $id,
        ]);

        adminSetFlash('success', 'Пункт меню успешно обновлён.');

        header('Location: ' . appUrl('admin/menu-items/index.php?menu_id=' . (int)$form['menu_id']));
        exit;
    }

    if ($form['menu_id'] > 0) {
        $parentItems = loadParentItemsForMenu($pdo, (int)$form['menu_id'], $id);
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Редактирование пункта меню</h2>
            <p>ID пункта: <?= (int)$id ?></p>
        </div>

        <a href="<?= appUrl('admin/menu-items/index.php?menu_id=' . (int)$form['menu_id']) ?>" class="btn-admin btn-light-admin">
            Назад
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="admin-form">
        <div class="form-grid">
            <div class="form-group">
                <label for="menu_id">Меню *</label>
                <select id="menu_id" name="menu_id">
                    <?php foreach ($menus as $menu): ?>
                        <option value="<?= (int)$menu['id'] ?>" <?= (int)$form['menu_id'] === (int)$menu['id'] ? 'selected' : '' ?>>
                            <?= e($menu['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="parent_id">Родительский пункт</label>
                <select id="parent_id" name="parent_id">
                    <option value="">Нет, это верхний пункт</option>
                    <?php foreach ($parentItems as $parent): ?>
                        <option value="<?= (int)$parent['id'] ?>" <?= (string)$form['parent_id'] === (string)$parent['id'] ? 'selected' : '' ?>>
                            <?= $parent['parent_id'] ? '— ' : '' ?><?= e($parent['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="title">Название пункта *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= e($form['title']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="type">Тип ссылки</label>
                <select id="type" name="type">
                    <?php foreach (validMenuItemTypes() as $type): ?>
                        <option value="<?= e($type) ?>" <?= $form['type'] === $type ? 'selected' : '' ?>>
                            <?= e(menuItemTypeLabel($type)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="page_id">Страница</label>
                <select id="page_id" name="page_id">
                    <option value="">Выберите страницу</option>
                    <?php foreach ($pages as $page): ?>
                        <option value="<?= (int)$page['id'] ?>" <?= (string)$form['page_id'] === (string)$page['id'] ? 'selected' : '' ?>>
                            <?= e($page['title']) ?> / <?= e($page['slug']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="url">URL</label>
                <input
                    type="text"
                    id="url"
                    name="url"
                    value="<?= e($form['url']) ?>"
                    placeholder="/ или https://example.com"
                >
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="target">Открывать</label>
                <select id="target" name="target">
                    <option value="_self" <?= $form['target'] === '_self' ? 'selected' : '' ?>>В этом окне</option>
                    <option value="_blank" <?= $form['target'] === '_blank' ? 'selected' : '' ?>>В новом окне</option>
                </select>
            </div>

            <div class="form-group">
                <label for="sort_order">Порядок</label>
                <input
                    type="number"
                    id="sort_order"
                    name="sort_order"
                    value="<?= (int)$form['sort_order'] ?>"
                >
            </div>
        </div>

        <div class="form-group">
            <label for="status">Статус</label>
            <select id="status" name="status">
                <option value="active" <?= $form['status'] === 'active' ? 'selected' : '' ?>>Активно</option>
                <option value="inactive" <?= $form['status'] === 'inactive' ? 'selected' : '' ?>>Отключено</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-admin btn-primary-admin">
                Сохранить изменения
            </button>

            <a href="<?= appUrl('admin/menu-items/index.php?menu_id=' . (int)$form['menu_id']) ?>" class="btn-admin btn-light-admin">
                Отмена
            </a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>