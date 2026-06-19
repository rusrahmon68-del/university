<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Добавить статью';
$admin = currentAdmin();

$errors = [];

$form = [
    'title' => '',
    'slug' => '',
    'short_description' => '',
    'content' => '',
    'author_name' => '',
    'status' => 'published',
    'published_at' => date('Y-m-d\TH:i'),
];

function articleSlugExists(PDO $pdo, string $slug, ?int $exceptId = null): bool
{
    if ($exceptId !== null) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE slug = :slug AND id != :id");
        $stmt->execute(['slug' => $slug, 'id' => $exceptId]);

        return (int)$stmt->fetchColumn() > 0;
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE slug = :slug");
    $stmt->execute(['slug' => $slug]);

    return (int)$stmt->fetchColumn() > 0;
}

function uploadArticleImage(array $file, array &$errors): ?string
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

    $newName = 'article-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $uploadDir = __DIR__ . '/../../assets/uploads/articles/';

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
    $form['author_name'] = trim($_POST['author_name'] ?? '');
    $form['status'] = trim($_POST['status'] ?? 'published');
    $form['published_at'] = trim($_POST['published_at'] ?? '');

    if ($form['title'] === '') {
        $errors[] = 'Введите название статьи.';
    }

    if ($form['content'] === '') {
        $errors[] = 'Введите содержимое статьи.';
    }

    if (!in_array($form['status'], ['draft', 'published'], true)) {
        $errors[] = 'Некорректный статус статьи.';
    }

    if ($form['slug'] === '') {
        $form['slug'] = makeSlug($form['title']);
    } else {
        $form['slug'] = makeSlug($form['slug']);
    }

    if (articleSlugExists($pdo, $form['slug'])) {
        $errors[] = 'Такой slug уже существует.';
    }

    $imageName = uploadArticleImage($_FILES['image'] ?? [], $errors);

    if (empty($errors)) {
        $publishedAt = null;

        if ($form['status'] === 'published') {
            $publishedAt = $form['published_at'] !== ''
                ? date('Y-m-d H:i:s', strtotime($form['published_at']))
                : date('Y-m-d H:i:s');
        }

        $stmt = $pdo->prepare("
            INSERT INTO articles (
                title,
                slug,
                short_description,
                content,
                image,
                author_name,
                status,
                published_at,
                created_by
            )
            VALUES (
                :title,
                :slug,
                :short_description,
                :content,
                :image,
                :author_name,
                :status,
                :published_at,
                :created_by
            )
        ");

        $stmt->execute([
            'title' => $form['title'],
            'slug' => $form['slug'],
            'short_description' => $form['short_description'] !== '' ? $form['short_description'] : null,
            'content' => $form['content'],
            'image' => $imageName,
            'author_name' => $form['author_name'] !== '' ? $form['author_name'] : null,
            'status' => $form['status'],
            'published_at' => $publishedAt,
            'created_by' => $admin['id'] ?? null,
        ]);

        adminSetFlash('success', 'Статья успешно создана.');

        header('Location: ' . appUrl('admin/articles/index.php'));
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Новая статья</h2>
            <p>Добавьте статью для публичного сайта университета.</p>
        </div>

        <a href="<?= appUrl('admin/articles/index.php') ?>" class="btn-admin btn-light-admin">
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
                <label for="title">Название статьи *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= e($form['title']) ?>"
                    placeholder="Например: Наука и инновации"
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
                    placeholder="nauka-i-innovatsii"
                >
                <small>Если оставить пустым, slug создастся автоматически.</small>
            </div>
        </div>

        <div class="form-group">
            <label for="author_name">Автор статьи</label>
            <input
                type="text"
                id="author_name"
                name="author_name"
                value="<?= e($form['author_name']) ?>"
                placeholder="Например: Редакция сайта"
            >
        </div>

        <div class="form-group">
            <label for="short_description">Краткое описание</label>
            <textarea
                id="short_description"
                name="short_description"
                placeholder="Краткое описание статьи"
            ><?= e($form['short_description']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="content">Содержимое статьи *</label>
            <textarea
                id="content"
                name="content"
                class="large-textarea"
                placeholder="<p>Текст статьи...</p>"
                required
            ><?= e($form['content']) ?></textarea>
            <small>Можно писать обычный текст или HTML-теги.</small>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="image">Изображение</label>
                <input type="file" id="image" name="image" accept="image/*">
                <small>Рекомендуемый формат: 1080×720 или 1200×800.</small>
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
                Сохранить статью
            </button>

            <a href="<?= appUrl('admin/articles/index.php') ?>" class="btn-admin btn-light-admin">
                Отмена
            </a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>