<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Кафедра не найдена.');
    header('Location: ' . appUrl('admin/departments/index.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM departments WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$department = $stmt->fetch();

if (!$department) {
    adminSetFlash('danger', 'Кафедра не найдена.');
    header('Location: ' . appUrl('admin/departments/index.php'));
    exit;
}

$pageTitle = 'Редактировать кафедру';

$faculties = $pdo
    ->query("SELECT id, title FROM faculties ORDER BY title ASC")
    ->fetchAll();

$errors = [];

$form = [
    'faculty_id' => (string)$department['faculty_id'],
    'title' => $department['title'],
    'slug' => $department['slug'],
    'description' => $department['description'] ?? '',
    'head_name' => $department['head_name'] ?? '',
    'status' => $department['status'],
];

function departmentSlugExists(PDO $pdo, string $slug, ?int $exceptId = null): bool
{
    if ($exceptId !== null) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM departments WHERE slug = :slug AND id != :id");
        $stmt->execute(['slug' => $slug, 'id' => $exceptId]);

        return (int)$stmt->fetchColumn() > 0;
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM departments WHERE slug = :slug");
    $stmt->execute(['slug' => $slug]);

    return (int)$stmt->fetchColumn() > 0;
}

function uploadDepartmentImage(array $file, array &$errors): ?string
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

    $newName = 'department-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $uploadDir = __DIR__ . '/../../assets/uploads/departments/';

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
    $form['faculty_id'] = trim($_POST['faculty_id'] ?? '');
    $form['title'] = trim($_POST['title'] ?? '');
    $form['slug'] = trim($_POST['slug'] ?? '');
    $form['description'] = trim($_POST['description'] ?? '');
    $form['head_name'] = trim($_POST['head_name'] ?? '');
    $form['status'] = trim($_POST['status'] ?? 'active');

    if ((int)$form['faculty_id'] <= 0) {
        $errors[] = 'Выберите факультет.';
    }

    if ($form['title'] === '') {
        $errors[] = 'Введите название кафедры.';
    }

    if (!in_array($form['status'], ['active', 'inactive'], true)) {
        $errors[] = 'Некорректный статус кафедры.';
    }

    if ($form['slug'] === '') {
        $form['slug'] = makeSlug($form['title']);
    } else {
        $form['slug'] = makeSlug($form['slug']);
    }

    if (departmentSlugExists($pdo, $form['slug'], $id)) {
        $errors[] = 'Такой slug уже существует.';
    }

    $newImage = uploadDepartmentImage($_FILES['image'] ?? [], $errors);

    if (empty($errors)) {
        $imageName = $department['image'];

        if ($newImage !== null) {
            if (!empty($department['image'])) {
                $oldImagePath = __DIR__ . '/../../assets/uploads/departments/' . $department['image'];

                if (is_file($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $imageName = $newImage;
        }

        $stmt = $pdo->prepare("
            UPDATE departments
            SET
                faculty_id = :faculty_id,
                title = :title,
                slug = :slug,
                description = :description,
                image = :image,
                head_name = :head_name,
                status = :status
            WHERE id = :id
        ");

        $stmt->execute([
            'faculty_id' => (int)$form['faculty_id'],
            'title' => $form['title'],
            'slug' => $form['slug'],
            'description' => $form['description'] !== '' ? $form['description'] : null,
            'image' => $imageName,
            'head_name' => $form['head_name'] !== '' ? $form['head_name'] : null,
            'status' => $form['status'],
            'id' => $id,
        ]);

        adminSetFlash('success', 'Кафедра успешно обновлена.');

        header('Location: ' . appUrl('admin/departments/index.php'));
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Редактирование кафедры</h2>
            <p>ID кафедры: <?= (int)$id ?></p>
        </div>

        <div class="quick-actions">
            <a
                href="<?= appUrl('pages/department-details.php?slug=' . urlencode($department['slug'])) ?>"
                class="btn-admin btn-secondary-admin"
                target="_blank"
            >
                Открыть
            </a>

            <a href="<?= appUrl('admin/departments/index.php') ?>" class="btn-admin btn-light-admin">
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
                <label for="faculty_id">Факультет *</label>
                <select id="faculty_id" name="faculty_id" required>
                    <?php foreach ($faculties as $faculty): ?>
                        <option value="<?= (int)$faculty['id'] ?>" <?= (string)$form['faculty_id'] === (string)$faculty['id'] ? 'selected' : '' ?>>
                            <?= e($faculty['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="title">Название кафедры *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= e($form['title']) ?>"
                    required
                >
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="slug">Slug</label>
                <input
                    type="text"
                    id="slug"
                    name="slug"
                    value="<?= e($form['slug']) ?>"
                >
            </div>

            <div class="form-group">
                <label for="head_name">Заведующий кафедрой</label>
                <input
                    type="text"
                    id="head_name"
                    name="head_name"
                    value="<?= e($form['head_name']) ?>"
                >
            </div>
        </div>

        <div class="form-group">
            <label for="image">Новое изображение</label>
            <input type="file" id="image" name="image" accept="image/*">

            <?php if (!empty($department['image'])): ?>
                <div class="current-image-box">
                    <p>Текущее изображение:</p>
                    <img
                        src="<?= appUrl('assets/uploads/departments/' . $department['image']) ?>"
                        alt="<?= e($department['title']) ?>"
                        class="admin-preview-image"
                    >
                </div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="description">Описание кафедры</label>
            <textarea id="description" name="description" class="large-textarea"><?= e($form['description']) ?></textarea>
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
                Сохранить изменения
            </button>

            <a href="<?= appUrl('admin/departments/index.php') ?>" class="btn-admin btn-light-admin">
                Отмена
            </a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>