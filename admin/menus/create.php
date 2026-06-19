<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Добавить меню';

$errors = [];

$form = [
    'name' => '',
    'slug' => '',
    'position' => 'header',
    'status' => 'active',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['name'] = trim($_POST['name'] ?? '');
    $form['slug'] = trim($_POST['slug'] ?? '');
    $form['position'] = trim($_POST['position'] ?? 'header');
    $form['status'] = trim($_POST['status'] ?? 'active');

    if ($form['name'] === '') {
        $errors[] = 'Введите название меню.';
    }

    if ($form['slug'] === '') {
        $form['slug'] = makeSlug($form['name']);
    } else {
        $form['slug'] = makeSlug($form['slug']);
    }

    if (!in_array($form['position'], ['header', 'footer', 'sidebar', 'mobile'], true)) {
        $errors[] = 'Некорректная позиция меню.';
    }

    if (!in_array($form['status'], ['active', 'inactive'], true)) {
        $errors[] = 'Некорректный статус меню.';
    }

    if (menuSlugExists($pdo, $form['slug'])) {
        $errors[] = 'Такой slug меню уже существует.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO menus (name, slug, position, status)
            VALUES (:name, :slug, :position, :status)
        ");

        $stmt->execute([
            'name' => $form['name'],
            'slug' => $form['slug'],
            'position' => $form['position'],
            'status' => $form['status'],
        ]);

        adminSetFlash('success', 'Меню успешно создано.');

        header('Location: ' . appUrl('admin/menus/index.php'));
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Новое меню</h2>
            <p>Создайте группу меню, например главное меню или меню футера.</p>
        </div>

        <a href="<?= appUrl('admin/menus/index.php') ?>" class="btn-admin btn-light-admin">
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
                <label for="name">Название меню *</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= e($form['name']) ?>"
                    placeholder="Например: Главное меню"
                    required
                >
            </div>

            <div class="form-group">
                <label for="slug">Slug</label>
                <input
                    type="text"
                    id="slug"
                    name="slug"
                    value="<?= e($form['slug']) ?>"
                    placeholder="main-menu"
                >
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="position">Позиция</label>
                <select id="position" name="position">
                    <option value="header" <?= $form['position'] === 'header' ? 'selected' : '' ?>>Верхнее меню</option>
                    <option value="footer" <?= $form['position'] === 'footer' ? 'selected' : '' ?>>Меню футера</option>
                    <option value="sidebar" <?= $form['position'] === 'sidebar' ? 'selected' : '' ?>>Боковое меню</option>
                    <option value="mobile" <?= $form['position'] === 'mobile' ? 'selected' : '' ?>>Мобильное меню</option>
                </select>
            </div>

            <div class="form-group">
                <label for="status">Статус</label>
                <select id="status" name="status">
                    <option value="active" <?= $form['status'] === 'active' ? 'selected' : '' ?>>Активно</option>
                    <option value="inactive" <?= $form['status'] === 'inactive' ? 'selected' : '' ?>>Отключено</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-admin btn-primary-admin">
                Сохранить меню
            </button>

            <a href="<?= appUrl('admin/menus/index.php') ?>" class="btn-admin btn-light-admin">
                Отмена
            </a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>