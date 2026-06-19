<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Фотография не найдена.');
    header('Location: ' . appUrl('admin/gallery/index.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM gallery_images WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$image = $stmt->fetch();

if (!$image) {
    adminSetFlash('danger', 'Фотография не найдена.');
    header('Location: ' . appUrl('admin/gallery/index.php'));
    exit;
}

$pageTitle = 'Редактировать фото';

$errors = [];

$form = [
    'title' => $image['title'],
    'slug' => $image['slug'],
    'description' => $image['description'] ?? '',
    'category' => $image['category'] ?? '',
    'image_alt' => $image['image_alt'] ?? '',
    'status' => $image['status'],
    'published_at' => $image['published_at'] ? date('Y-m-d\TH:i', strtotime($image['published_at'])) : '',
    'sort_order' => (string)$image['sort_order'],
];

function gallerySlugExists(PDO $pdo, string $slug, ?int $exceptId = null): bool
{
    if ($exceptId !== null) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM gallery_images WHERE slug = :slug AND id != :id");
        $stmt->execute(['slug' => $slug, 'id' => $exceptId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM gallery_images WHERE slug = :slug");
    $stmt->execute(['slug' => $slug]);
    return (int)$stmt->fetchColumn() > 0;
}

function uploadGalleryImageOptional(array $file, array &$errors): ?array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $errors[] = 'Ошибка загрузки изображения.';
        return null;
    }

    if (($file['size'] ?? 0) > 8 * 1024 * 1024) {
        $errors[] = 'Размер изображения не должен превышать 8 МБ.';
        return null;
    }

    $originalName = $file['name'] ?? '';
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    if (!in_array($ext, $allowedExt, true)) {
        $errors[] = 'Разрешены только изображения: jpg, jpeg, png, webp, gif.';
        return null;
    }

    $newName = 'gallery-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $uploadDir = __DIR__ . '/../../assets/uploads/gallery/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $targetPath = $uploadDir . $newName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        $errors[] = 'Не удалось сохранить изображение.';
        return null;
    }

    return [
        'image_path' => $newName,
        'original_image_name' => $originalName,
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['title'] = trim($_POST['title'] ?? '');
    $form['slug'] = trim($_POST['slug'] ?? '');
    $form['description'] = trim($_POST['description'] ?? '');
    $form['category'] = trim($_POST['category'] ?? '');
    $form['image_alt'] = trim($_POST['image_alt'] ?? '');
    $form['status'] = trim($_POST['status'] ?? 'published');
    $form['published_at'] = trim($_POST['published_at'] ?? '');
    $form['sort_order'] = trim($_POST['sort_order'] ?? '0');

    if ($form['title'] === '') {
        $errors[] = 'Введите название фотографии.';
    }

    if (!in_array($form['status'], ['draft', 'published'], true)) {
        $errors[] = 'Некорректный статус.';
    }

    if ($form['slug'] === '') {
        $form['slug'] = makeSlug($form['title']);
    } else {
        $form['slug'] = makeSlug($form['slug']);
    }

    if (gallerySlugExists($pdo, $form['slug'], $id)) {
        $errors[] = 'Такой slug уже существует.';
    }

    $newImage = uploadGalleryImageOptional($_FILES['image'] ?? [], $errors);

    if (empty($errors)) {
        $publishedAt = null;

        if ($form['status'] === 'published') {
            $publishedAt = $form['published_at'] !== ''
                ? date('Y-m-d H:i:s', strtotime($form['published_at']))
                : date('Y-m-d H:i:s');
        }

        $imagePath = $image['image_path'];
        $originalImageName = $image['original_image_name'];

        if ($newImage !== null) {
            if (!empty($image['image_path'])) {
                $oldPath = __DIR__ . '/../../assets/uploads/gallery/' . $image['image_path'];

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            $imagePath = $newImage['image_path'];
            $originalImageName = $newImage['original_image_name'];
        }

        $stmt = $pdo->prepare("
            UPDATE gallery_images
            SET
                title = :title,
                slug = :slug,
                description = :description,
                category = :category,
                image_path = :image_path,
                original_image_name = :original_image_name,
                image_alt = :image_alt,
                status = :status,
                published_at = :published_at,
                sort_order = :sort_order
            WHERE id = :id
        ");

        $stmt->execute([
            'title' => $form['title'],
            'slug' => $form['slug'],
            'description' => $form['description'] !== '' ? $form['description'] : null,
            'category' => $form['category'] !== '' ? $form['category'] : null,
            'image_path' => $imagePath,
            'original_image_name' => $originalImageName,
            'image_alt' => $form['image_alt'] !== '' ? $form['image_alt'] : $form['title'],
            'status' => $form['status'],
            'published_at' => $publishedAt,
            'sort_order' => (int)$form['sort_order'],
            'id' => $id,
        ]);

        adminSetFlash('success', 'Фотография успешно обновлена.');

        header('Location: ' . appUrl('admin/gallery/index.php'));
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Редактирование фото</h2>
            <p>ID фотографии: <?= (int)$id ?></p>
        </div>

        <a href="<?= appUrl('admin/gallery/index.php') ?>" class="btn-admin btn-light-admin">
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

    <form method="post" enctype="multipart/form-data" class="admin-form">
        <div class="form-grid">
            <div class="form-group">
                <label for="title">Название *</label>
                <input type="text" id="title" name="title" value="<?= e($form['title']) ?>" required>
            </div>

            <div class="form-group">
                <label for="slug">Slug</label>
                <input type="text" id="slug" name="slug" value="<?= e($form['slug']) ?>">
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="category">Категория</label>
                <input type="text" id="category" name="category" value="<?= e($form['category']) ?>">
            </div>

            <div class="form-group">
                <label for="image">Новое изображение</label>
                <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp,.gif">

                <?php if (!empty($image['image_path'])): ?>
                    <div class="current-image-box">
                        <p>Текущее изображение:</p>
                        <img
                            src="<?= appUrl('assets/uploads/gallery/' . $image['image_path']) ?>"
                            alt="<?= e($form['image_alt'] ?: $form['title']) ?>"
                            class="admin-preview-image"
                        >
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="image_alt">Alt-текст изображения</label>
            <input type="text" id="image_alt" name="image_alt" value="<?= e($form['image_alt']) ?>">
        </div>

        <div class="form-group">
            <label for="description">Описание</label>
            <textarea id="description" name="description"><?= e($form['description']) ?></textarea>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="published_at">Дата публикации</label>
                <input type="datetime-local" id="published_at" name="published_at" value="<?= e($form['published_at']) ?>">
            </div>

            <div class="form-group">
                <label for="sort_order">Сортировка</label>
                <input type="number" id="sort_order" name="sort_order" value="<?= e($form['sort_order']) ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="status">Статус</label>
            <select id="status" name="status">
                <option value="published" <?= $form['status'] === 'published' ? 'selected' : '' ?>>Опубликовано</option>
                <option value="draft" <?= $form['status'] === 'draft' ? 'selected' : '' ?>>Черновик</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-admin btn-primary-admin">Сохранить изменения</button>
            <a href="<?= appUrl('admin/gallery/index.php') ?>" class="btn-admin btn-light-admin">Отмена</a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>