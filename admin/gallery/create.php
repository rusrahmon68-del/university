<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Добавить фото';
$admin = function_exists('currentAdmin') ? currentAdmin() : null;

$errors = [];

$form = [
    'title' => '',
    'slug' => '',
    'description' => '',
    'category' => '',
    'image_alt' => '',
    'status' => 'published',
    'published_at' => date('Y-m-d\TH:i'),
    'sort_order' => '0',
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

function uploadGalleryImage(array $file, array &$errors): ?array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Загрузите изображение.';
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

    if (gallerySlugExists($pdo, $form['slug'])) {
        $errors[] = 'Такой slug уже существует.';
    }

    $imageData = uploadGalleryImage($_FILES['image'] ?? [], $errors);

    if (empty($errors) && $imageData !== null) {
        $publishedAt = null;

        if ($form['status'] === 'published') {
            $publishedAt = $form['published_at'] !== ''
                ? date('Y-m-d H:i:s', strtotime($form['published_at']))
                : date('Y-m-d H:i:s');
        }

        $stmt = $pdo->prepare("
            INSERT INTO gallery_images (
                title,
                slug,
                description,
                category,
                image_path,
                original_image_name,
                image_alt,
                status,
                published_at,
                sort_order,
                created_by
            )
            VALUES (
                :title,
                :slug,
                :description,
                :category,
                :image_path,
                :original_image_name,
                :image_alt,
                :status,
                :published_at,
                :sort_order,
                :created_by
            )
        ");

        $stmt->execute([
            'title' => $form['title'],
            'slug' => $form['slug'],
            'description' => $form['description'] !== '' ? $form['description'] : null,
            'category' => $form['category'] !== '' ? $form['category'] : null,
            'image_path' => $imageData['image_path'],
            'original_image_name' => $imageData['original_image_name'],
            'image_alt' => $form['image_alt'] !== '' ? $form['image_alt'] : $form['title'],
            'status' => $form['status'],
            'published_at' => $publishedAt,
            'sort_order' => (int)$form['sort_order'],
            'created_by' => $admin['id'] ?? null,
        ]);

        adminSetFlash('success', 'Фотография успешно добавлена.');

        header('Location: ' . appUrl('admin/gallery/index.php'));
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Новая фотография</h2>
            <p>Добавьте изображение в галерею университета.</p>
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
                <input type="text" id="slug" name="slug" value="<?= e($form['slug']) ?>" placeholder="uchebnyy-korpus">
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="category">Категория</label>
                <input type="text" id="category" name="category" value="<?= e($form['category']) ?>" placeholder="Например: Корпус">
            </div>

            <div class="form-group">
                <label for="image">Изображение *</label>
                <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp,.gif" required>
                <small>JPG, PNG, WEBP, GIF. До 8 МБ.</small>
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
            <button type="submit" class="btn-admin btn-primary-admin">Сохранить фото</button>
            <a href="<?= appUrl('admin/gallery/index.php') ?>" class="btn-admin btn-light-admin">Отмена</a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>