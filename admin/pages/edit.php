<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../_auto-entity-image.php';

requireAdmin();

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Страница не найдена.');
    header('Location: ' . appUrl('admin/pages/index.php'));
    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM pages
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    'id' => $id,
]);

$page = $stmt->fetch();

if (!$page) {
    adminSetFlash('danger', 'Страница не найдена.');
    header('Location: ' . appUrl('admin/pages/index.php'));
    exit;
}

$pageTitle = 'Редактировать страницу';

$errors = [];

$form = [
    'title' => $page['title'],
    'slug' => $page['slug'],
    'short_description' => $page['short_description'] ?? '',
    'content' => $page['content'],
    'meta_title' => $page['meta_title'] ?? '',
    'meta_description' => $page['meta_description'] ?? '',
    'status' => $page['status'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['title'] = trim($_POST['title'] ?? '');
    $form['slug'] = trim($_POST['slug'] ?? '');
    $form['short_description'] = trim($_POST['short_description'] ?? '');
    $form['content'] = trim($_POST['content'] ?? '');
    $form['meta_title'] = trim($_POST['meta_title'] ?? '');
    $form['meta_description'] = trim($_POST['meta_description'] ?? '');
    $form['status'] = trim($_POST['status'] ?? 'published');

    if ($form['title'] === '') {
        $errors[] = 'Введите название страницы.';
    }

    if ($form['content'] === '') {
        $errors[] = 'Введите содержимое страницы.';
    }

    if (!in_array($form['status'], ['draft', 'published'], true)) {
        $errors[] = 'Некорректный статус страницы.';
    }

    if ($form['slug'] === '') {
        $form['slug'] = makeSlug($form['title']);
    } else {
        $form['slug'] = makeSlug($form['slug']);
    }

    if (pageSlugExists($pdo, $form['slug'], $id)) {
        $errors[] = 'Такой slug уже существует. Укажите другой slug.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE pages
            SET
                title = :title,
                slug = :slug,
                short_description = :short_description,
                content = :content,
                meta_title = :meta_title,
                meta_description = :meta_description,
                status = :status
            WHERE id = :id
        ");

        $stmt->execute([
            'title' => $form['title'],
            'slug' => $form['slug'],
            'short_description' => $form['short_description'] !== '' ? $form['short_description'] : null,
            'content' => $form['content'],
            'meta_title' => $form['meta_title'] !== '' ? $form['meta_title'] : null,
            'meta_description' => $form['meta_description'] !== '' ? $form['meta_description'] : null,
            'status' => $form['status'],
            'id' => $id,
        ]);

        adminSetFlash('success', 'Страница успешно обновлена.');

        header('Location: ' . appUrl('admin/pages/index.php'));
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Редактирование страницы</h2>
            <p>ID страницы: <?= (int)$id ?></p>
        </div>

        <div class="quick-actions">
            <a
                href="<?= appUrl('page.php?slug=' . urlencode($page['slug'])) ?>"
                class="btn-admin btn-secondary-admin"
                target="_blank"
            >
                Открыть
            </a>

            <a href="<?= appUrl('admin/pages/index.php') ?>" class="btn-admin btn-light-admin">
                Назад
            </a>
        </div>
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
                <label for="title">Название страницы *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= e($form['title']) ?>"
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
                >
            </div>
        </div>

        <div class="form-group">
            <label for="short_description">Краткое описание</label>
            <textarea id="short_description" name="short_description"><?= e($form['short_description']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="content">Содержимое страницы *</label>
            <textarea id="content" name="content" class="large-textarea" required><?= e($form['content']) ?></textarea>
            <small>Можно писать обычный текст или HTML-теги.</small>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="meta_title">Meta title</label>
                <input
                    type="text"
                    id="meta_title"
                    name="meta_title"
                    value="<?= e($form['meta_title']) ?>"
                >
            </div>

            <div class="form-group">
                <label for="status">Статус</label>
                <select id="status" name="status">
                    <option value="published" <?= $form['status'] === 'published' ? 'selected' : '' ?>>
                        Опубликовано
                    </option>
                    <option value="draft" <?= $form['status'] === 'draft' ? 'selected' : '' ?>>
                        Черновик
                    </option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="meta_description">Meta description</label>
            <textarea id="meta_description" name="meta_description"><?= e($form['meta_description']) ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-admin btn-primary-admin">
                Сохранить изменения
            </button>

            <a href="<?= appUrl('admin/pages/index.php') ?>" class="btn-admin btn-light-admin">
                Отмена
            </a>
        </div>
    </form>
    <?php adminEntityImageWidget($pdo, 'pages', (int)$id, 'Фото страницы'); ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>