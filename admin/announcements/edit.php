<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Объявление не найдено.');
    header('Location: ' . appUrl('admin/announcements/index.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM announcements WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$announcement = $stmt->fetch();

if (!$announcement) {
    adminSetFlash('danger', 'Объявление не найдено.');
    header('Location: ' . appUrl('admin/announcements/index.php'));
    exit;
}

$pageTitle = 'Редактировать объявление';

$errors = [];

$form = [
    'title' => $announcement['title'],
    'slug' => $announcement['slug'],
    'short_description' => $announcement['short_description'] ?? '',
    'content' => $announcement['content'],
    'is_important' => (string)(int)$announcement['is_important'],
    'status' => $announcement['status'],
    'start_date' => $announcement['start_date'] ?? '',
    'end_date' => $announcement['end_date'] ?? '',
];

function announcementSlugExists(PDO $pdo, string $slug, ?int $exceptId = null): bool
{
    if ($exceptId !== null) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM announcements WHERE slug = :slug AND id != :id");
        $stmt->execute(['slug' => $slug, 'id' => $exceptId]);

        return (int)$stmt->fetchColumn() > 0;
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM announcements WHERE slug = :slug");
    $stmt->execute(['slug' => $slug]);

    return (int)$stmt->fetchColumn() > 0;
}

function uploadAnnouncementFile(array $file, array &$errors): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $errors[] = 'Ошибка загрузки файла.';
        return null;
    }

    if (($file['size'] ?? 0) > 10 * 1024 * 1024) {
        $errors[] = 'Размер файла не должен превышать 10 МБ.';
        return null;
    }

    $originalName = $file['name'] ?? '';
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    $allowedExt = [
        'pdf',
        'doc',
        'docx',
        'xls',
        'xlsx',
        'ppt',
        'pptx',
        'jpg',
        'jpeg',
        'png',
        'webp',
        'zip',
        'rar',
    ];

    if (!in_array($ext, $allowedExt, true)) {
        $errors[] = 'Недопустимый тип файла.';
        return null;
    }

    $newName = 'announcement-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $uploadDir = __DIR__ . '/../../assets/uploads/announcements/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $targetPath = $uploadDir . $newName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        $errors[] = 'Не удалось сохранить файл.';
        return null;
    }

    return $newName;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['title'] = trim($_POST['title'] ?? '');
    $form['slug'] = trim($_POST['slug'] ?? '');
    $form['short_description'] = trim($_POST['short_description'] ?? '');
    $form['content'] = trim($_POST['content'] ?? '');
    $form['is_important'] = isset($_POST['is_important']) ? '1' : '0';
    $form['status'] = trim($_POST['status'] ?? 'published');
    $form['start_date'] = trim($_POST['start_date'] ?? '');
    $form['end_date'] = trim($_POST['end_date'] ?? '');

    if ($form['title'] === '') {
        $errors[] = 'Введите название объявления.';
    }

    if ($form['content'] === '') {
        $errors[] = 'Введите содержимое объявления.';
    }

    if (!in_array($form['status'], ['draft', 'published'], true)) {
        $errors[] = 'Некорректный статус объявления.';
    }

    if ($form['slug'] === '') {
        $form['slug'] = makeSlug($form['title']);
    } else {
        $form['slug'] = makeSlug($form['slug']);
    }

    if (announcementSlugExists($pdo, $form['slug'], $id)) {
        $errors[] = 'Такой slug уже существует.';
    }

    if ($form['start_date'] !== '' && $form['end_date'] !== '') {
        if (strtotime($form['end_date']) < strtotime($form['start_date'])) {
            $errors[] = 'Дата окончания не может быть раньше даты начала.';
        }
    }

    $newFile = uploadAnnouncementFile($_FILES['file_path'] ?? [], $errors);

    if (empty($errors)) {
        $fileName = $announcement['file_path'];

        if ($newFile !== null) {
            if (!empty($announcement['file_path'])) {
                $oldFilePath = __DIR__ . '/../../assets/uploads/announcements/' . $announcement['file_path'];

                if (is_file($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            $fileName = $newFile;
        }

        $stmt = $pdo->prepare("
            UPDATE announcements
            SET
                title = :title,
                slug = :slug,
                short_description = :short_description,
                content = :content,
                file_path = :file_path,
                is_important = :is_important,
                status = :status,
                start_date = :start_date,
                end_date = :end_date
            WHERE id = :id
        ");

        $stmt->execute([
            'title' => $form['title'],
            'slug' => $form['slug'],
            'short_description' => $form['short_description'] !== '' ? $form['short_description'] : null,
            'content' => $form['content'],
            'file_path' => $fileName,
            'is_important' => (int)$form['is_important'],
            'status' => $form['status'],
            'start_date' => $form['start_date'] !== '' ? $form['start_date'] : null,
            'end_date' => $form['end_date'] !== '' ? $form['end_date'] : null,
            'id' => $id,
        ]);

        adminSetFlash('success', 'Объявление успешно обновлено.');

        header('Location: ' . appUrl('admin/announcements/index.php'));
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Редактирование объявления</h2>
            <p>ID объявления: <?= (int)$id ?></p>
        </div>

        <div class="quick-actions">
            <a
                href="<?= appUrl('pages/announcement-details.php?slug=' . urlencode($announcement['slug'])) ?>"
                class="btn-admin btn-secondary-admin"
                target="_blank"
            >
                Открыть
            </a>

            <a href="<?= appUrl('admin/announcements/index.php') ?>" class="btn-admin btn-light-admin">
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
                <label for="title">Название объявления *</label>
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
            <label for="content">Содержимое объявления *</label>
            <textarea id="content" name="content" class="large-textarea" required><?= e($form['content']) ?></textarea>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="file_path">Новый файл объявления</label>
                <input
                    type="file"
                    id="file_path"
                    name="file_path"
                    accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.webp,.zip,.rar"
                >

                <?php if (!empty($announcement['file_path'])): ?>
                    <div class="current-file-box">
                        <p>Текущий файл:</p>
                        <a
                            href="<?= appUrl('assets/uploads/announcements/' . $announcement['file_path']) ?>"
                            target="_blank"
                            class="file-link"
                        >
                            <?= e($announcement['file_path']) ?>
                        </a>
                    </div>
                <?php endif; ?>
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

        <div class="form-grid">
            <div class="form-group">
                <label for="start_date">Дата начала</label>
                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="<?= e($form['start_date']) ?>"
                >
            </div>

            <div class="form-group">
                <label for="end_date">Дата окончания</label>
                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="<?= e($form['end_date']) ?>"
                >
            </div>
        </div>

        <label class="checkbox-row">
            <input
                type="checkbox"
                name="is_important"
                value="1"
                <?= $form['is_important'] === '1' ? 'checked' : '' ?>
            >
            <span>Важное объявление</span>
        </label>

        <div class="form-actions">
            <button type="submit" class="btn-admin btn-primary-admin">
                Сохранить изменения
            </button>

            <a href="<?= appUrl('admin/announcements/index.php') ?>" class="btn-admin btn-light-admin">
                Отмена
            </a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>