<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../_entity-image.php';

requireAdmin();

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Новость не найдена.');
    header('Location: ' . appUrl('admin/news/index.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM news WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$news = $stmt->fetch();

if (!$news) {
    adminSetFlash('danger', 'Новость не найдена.');
    header('Location: ' . appUrl('admin/news/index.php'));
    exit;
}

$pageTitle = 'Редактировать новость';

$errors = [];

$form = [
    'title' => $news['title'],
    'slug' => $news['slug'],
    'short_description' => $news['short_description'] ?? '',
    'content' => $news['content'],
    'status' => $news['status'],
    'published_at' => $news['published_at'] ? date('Y-m-d\TH:i', strtotime($news['published_at'])) : '',
];

function newsSlugExists(PDO $pdo, string $slug, ?int $exceptId = null): bool
{
    if ($exceptId !== null) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM news WHERE slug = :slug AND id != :id");
        $stmt->execute(['slug' => $slug, 'id' => $exceptId]);

        return (int)$stmt->fetchColumn() > 0;
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM news WHERE slug = :slug");
    $stmt->execute(['slug' => $slug]);

    return (int)$stmt->fetchColumn() > 0;
}

function uploadNewsImage(array $file, array &$errors): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $errors[] = 'Ошибка загрузки изображения.';
        return null;
    }

    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        $errors[] = 'Размер изображения не должен превышать 5 МБ.';
        return null;
    }

    $originalName = $file['name'] ?? '';
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    if (!in_array($ext, $allowedExt, true)) {
        $errors[] = 'Разрешены только изображения: jpg, jpeg, png, webp, gif.';
        return null;
    }

    $newName = 'news-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $uploadDir = __DIR__ . '/../../assets/uploads/news/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $targetPath = $uploadDir . $newName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        $errors[] = 'Не удалось сохранить изображение.';
        return null;
    }

    return $newName;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['title'] = trim($_POST['title'] ?? '');
    $form['slug'] = trim($_POST['slug'] ?? '');
    $form['short_description'] = trim($_POST['short_description'] ?? '');
    $form['content'] = trim($_POST['content'] ?? '');
    $form['status'] = trim($_POST['status'] ?? 'published');
    $form['published_at'] = trim($_POST['published_at'] ?? '');

    if ($form['title'] === '') {
        $errors[] = 'Введите название новости.';
    }

    if ($form['content'] === '') {
        $errors[] = 'Введите содержимое новости.';
    }

    if (!in_array($form['status'], ['draft', 'published'], true)) {
        $errors[] = 'Некорректный статус новости.';
    }

    if ($form['slug'] === '') {
        $form['slug'] = makeSlug($form['title']);
    } else {
        $form['slug'] = makeSlug($form['slug']);
    }

    if (newsSlugExists($pdo, $form['slug'], $id)) {
        $errors[] = 'Такой slug уже существует.';
    }

    $newImage = uploadNewsImage($_FILES['image'] ?? [], $errors);

    if (empty($errors)) {
        $publishedAt = null;

        if ($form['status'] === 'published') {
            $publishedAt = $form['published_at'] !== ''
                ? date('Y-m-d H:i:s', strtotime($form['published_at']))
                : date('Y-m-d H:i:s');
        }

        $imageName = $news['image'];

        if ($newImage !== null) {
            if (!empty($news['image'])) {
                $oldImagePath = __DIR__ . '/../../assets/uploads/news/' . $news['image'];

                if (is_file($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $imageName = $newImage;
        }

        $stmt = $pdo->prepare("
            UPDATE news
            SET
                title = :title,
                slug = :slug,
                short_description = :short_description,
                content = :content,
                image = :image,
                status = :status,
                published_at = :published_at
            WHERE id = :id
        ");

        $stmt->execute([
            'title' => $form['title'],
            'slug' => $form['slug'],
            'short_description' => $form['short_description'] !== '' ? $form['short_description'] : null,
            'content' => $form['content'],
            'image' => $imageName,
            'status' => $form['status'],
            'published_at' => $publishedAt,
            'id' => $id,
        ]);

        adminSetFlash('success', 'Новость успешно обновлена.');

        header('Location: ' . appUrl('admin/news/index.php'));
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Редактирование новости</h2>
            <p>ID новости: <?= (int)$id ?></p>
        </div>

        <div class="quick-actions">
            <a
                href="<?= appUrl('pages/news-details.php?slug=' . urlencode($news['slug'])) ?>"
                class="btn-admin btn-secondary-admin"
                target="_blank"
            >
                Открыть
            </a>

            <a href="<?= appUrl('admin/news/index.php') ?>" class="btn-admin btn-light-admin">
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

    <form method="post" enctype="multipart/form-data" class="admin-form">
        <div class="form-grid">
            <div class="form-group">
                <label for="title">Название новости *</label>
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
            <label for="content">Содержимое новости *</label>
            <textarea id="content" name="content" class="large-textarea" required><?= e($form['content']) ?></textarea>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="image">Новое изображение</label>
                <input type="file" id="image" name="image" accept="image/*">

                <?php if (!empty($news['image'])): ?>
                    <div class="current-image-box">
                        <p>Текущее изображение:</p>
                        <img
                            src="<?= appUrl('assets/uploads/news/' . $news['image']) ?>"
                            alt="<?= e($news['title']) ?>"
                            class="admin-preview-image"
                        >
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="published_at">Дата публикации</label>
                <input
                    type="datetime-local"
                    id="published_at"
                    name="published_at"
                    value="<?= e($form['published_at']) ?>"
                >
            </div>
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

        <div class="form-actions">
            <button type="submit" class="btn-admin btn-primary-admin">
                Сохранить изменения
            </button>

            <a href="<?= appUrl('admin/news/index.php') ?>" class="btn-admin btn-light-admin">
                Отмена
            </a>
        </div>
    </form>
    <?php adminEntityImageWidget($pdo, 'news', (int)$id, 'Фото новости'); ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>