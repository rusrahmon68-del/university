<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Добавить факультет';

$errors = [];

$form = [
    'title' => '',
    'slug' => '',
    'description' => '',
    'dean_name' => '',
    'status' => 'active',
];

function facultySlugExists(PDO $pdo, string $slug, ?int $exceptId = null): bool
{
    if ($exceptId !== null) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM faculties WHERE slug = :slug AND id != :id");
        $stmt->execute(['slug' => $slug, 'id' => $exceptId]);

        return (int)$stmt->fetchColumn() > 0;
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM faculties WHERE slug = :slug");
    $stmt->execute(['slug' => $slug]);

    return (int)$stmt->fetchColumn() > 0;
}

function uploadFacultyImage(array $file, array &$errors): ?string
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

    $newName = 'faculty-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $uploadDir = __DIR__ . '/../../assets/uploads/faculties/';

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
    $form['description'] = trim($_POST['description'] ?? '');
    $form['dean_name'] = trim($_POST['dean_name'] ?? '');
    $form['status'] = trim($_POST['status'] ?? 'active');

    if ($form['title'] === '') {
        $errors[] = 'Введите название факультета.';
    }

    if (!in_array($form['status'], ['active', 'inactive'], true)) {
        $errors[] = 'Некорректный статус факультета.';
    }

    if ($form['slug'] === '') {
        $form['slug'] = makeSlug($form['title']);
    } else {
        $form['slug'] = makeSlug($form['slug']);
    }

    if (facultySlugExists($pdo, $form['slug'])) {
        $errors[] = 'Такой slug уже существует.';
    }

    $imageName = uploadFacultyImage($_FILES['image'] ?? [], $errors);

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO faculties (
                title,
                slug,
                description,
                image,
                dean_name,
                status
            )
            VALUES (
                :title,
                :slug,
                :description,
                :image,
                :dean_name,
                :status
            )
        ");

        $stmt->execute([
            'title' => $form['title'],
            'slug' => $form['slug'],
            'description' => $form['description'] !== '' ? $form['description'] : null,
            'image' => $imageName,
            'dean_name' => $form['dean_name'] !== '' ? $form['dean_name'] : null,
            'status' => $form['status'],
        ]);

        adminSetFlash('success', 'Факультет успешно создан.');

        header('Location: ' . appUrl('admin/faculties/index.php'));
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Новый факультет</h2>
            <p>Добавьте факультет университета.</p>
        </div>

        <a href="<?= appUrl('admin/faculties/index.php') ?>" class="btn-admin btn-light-admin">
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
                <label for="title">Название факультета *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= e($form['title']) ?>"
                    placeholder="Например: Факультет информационных технологий"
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
                    placeholder="fakultet-informatsionnyh-tehnologiy"
                >
                <small>Если оставить пустым, slug создастся автоматически.</small>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="dean_name">Декан</label>
                <input
                    type="text"
                    id="dean_name"
                    name="dean_name"
                    value="<?= e($form['dean_name']) ?>"
                    placeholder="ФИО декана"
                >
            </div>

            <div class="form-group">
                <label for="image">Изображение</label>
                <input type="file" id="image" name="image" accept="image/*">
                <small>Рекомендуемый формат: 1200×800.</small>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Описание факультета</label>
            <textarea
                id="description"
                name="description"
                class="large-textarea"
                placeholder="<p>Описание факультета...</p>"
            ><?= e($form['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="status">Статус</label>
            <select id="status" name="status">
                <option value="active" <?= $form['status'] === 'active' ? 'selected' : '' ?>>
                    Активно
                </option>
                <option value="inactive" <?= $form['status'] === 'inactive' ? 'selected' : '' ?>>
                    Отключено
                </option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-admin btn-primary-admin">
                Сохранить факультет
            </button>

            <a href="<?= appUrl('admin/faculties/index.php') ?>" class="btn-admin btn-light-admin">
                Отмена
            </a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>