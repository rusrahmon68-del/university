<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Добавить кафедру';

$faculties = $pdo
    ->query("SELECT id, title FROM faculties WHERE status = 'active' ORDER BY title ASC")
    ->fetchAll();

$errors = [];

$form = [
    'faculty_id' => '',
    'title' => '',
    'slug' => '',
    'description' => '',
    'head_name' => '',
    'status' => 'active',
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

    if (departmentSlugExists($pdo, $form['slug'])) {
        $errors[] = 'Такой slug уже существует.';
    }

    $imageName = uploadDepartmentImage($_FILES['image'] ?? [], $errors);

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO departments (
                faculty_id,
                title,
                slug,
                description,
                image,
                head_name,
                status
            )
            VALUES (
                :faculty_id,
                :title,
                :slug,
                :description,
                :image,
                :head_name,
                :status
            )
        ");

        $stmt->execute([
            'faculty_id' => (int)$form['faculty_id'],
            'title' => $form['title'],
            'slug' => $form['slug'],
            'description' => $form['description'] !== '' ? $form['description'] : null,
            'image' => $imageName,
            'head_name' => $form['head_name'] !== '' ? $form['head_name'] : null,
            'status' => $form['status'],
        ]);

        adminSetFlash('success', 'Кафедра успешно создана.');

        header('Location: ' . appUrl('admin/departments/index.php'));
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Новая кафедра</h2>
            <p>Добавьте кафедру и привяжите её к факультету.</p>
        </div>

        <a href="<?= appUrl('admin/departments/index.php') ?>" class="btn-admin btn-light-admin">
            Назад
        </a>
    </div>

    <?php if (empty($faculties)): ?>
        <div class="alert alert-danger">
            Сначала добавьте хотя бы один активный факультет.
        </div>
    <?php endif; ?>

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
                    <option value="">Выберите факультет</option>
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
                    placeholder="Например: Кафедра программирования"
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
                    placeholder="kafedra-programmirovaniya"
                >
                <small>Если оставить пустым, slug создастся автоматически.</small>
            </div>

            <div class="form-group">
                <label for="head_name">Заведующий кафедрой</label>
                <input
                    type="text"
                    id="head_name"
                    name="head_name"
                    value="<?= e($form['head_name']) ?>"
                    placeholder="ФИО заведующего"
                >
            </div>
        </div>

        <div class="form-group">
            <label for="image">Изображение</label>
            <input type="file" id="image" name="image" accept="image/*">
            <small>Рекомендуемый формат: 1200×800.</small>
        </div>

        <div class="form-group">
            <label for="description">Описание кафедры</label>
            <textarea
                id="description"
                name="description"
                class="large-textarea"
                placeholder="<p>Описание кафедры...</p>"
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
            <button type="submit" class="btn-admin btn-primary-admin" <?= empty($faculties) ? 'disabled' : '' ?>>
                Сохранить кафедру
            </button>

            <a href="<?= appUrl('admin/departments/index.php') ?>" class="btn-admin btn-light-admin">
                Отмена
            </a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>