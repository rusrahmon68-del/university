<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Документ не найден.');
    header('Location: ' . appUrl('admin/documents/index.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM documents WHERE id = :id LIMIT 1");
$stmt->execute(['id' => $id]);
$document = $stmt->fetch();

if (!$document) {
    adminSetFlash('danger', 'Документ не найден.');
    header('Location: ' . appUrl('admin/documents/index.php'));
    exit;
}

$pageTitle = 'Редактировать документ';

$errors = [];

$form = [
    'title' => $document['title'],
    'slug' => $document['slug'],
    'description' => $document['description'] ?? '',
    'category' => $document['category'] ?? '',
    'status' => $document['status'],
    'published_at' => $document['published_at'] ? date('Y-m-d\TH:i', strtotime($document['published_at'])) : '',
    'sort_order' => (string)$document['sort_order'],
];

function documentSlugExists(PDO $pdo, string $slug, ?int $exceptId = null): bool
{
    if ($exceptId !== null) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM documents WHERE slug = :slug AND id != :id");
        $stmt->execute(['slug' => $slug, 'id' => $exceptId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM documents WHERE slug = :slug");
    $stmt->execute(['slug' => $slug]);
    return (int)$stmt->fetchColumn() > 0;
}

function uploadDocumentFileOptional(array $file, array &$errors): ?array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $errors[] = 'Ошибка загрузки файла.';
        return null;
    }

    if (($file['size'] ?? 0) > 20 * 1024 * 1024) {
        $errors[] = 'Размер файла не должен превышать 20 МБ.';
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
        'txt',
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

    $newName = 'document-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $uploadDir = __DIR__ . '/../../assets/uploads/documents/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $targetPath = $uploadDir . $newName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        $errors[] = 'Не удалось сохранить файл.';
        return null;
    }

    return [
        'file_path' => $newName,
        'original_file_name' => $originalName,
        'file_type' => $ext,
        'file_size' => (int)$file['size'],
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['title'] = trim($_POST['title'] ?? '');
    $form['slug'] = trim($_POST['slug'] ?? '');
    $form['description'] = trim($_POST['description'] ?? '');
    $form['category'] = trim($_POST['category'] ?? '');
    $form['status'] = trim($_POST['status'] ?? 'published');
    $form['published_at'] = trim($_POST['published_at'] ?? '');
    $form['sort_order'] = trim($_POST['sort_order'] ?? '0');

    if ($form['title'] === '') {
        $errors[] = 'Введите название документа.';
    }

    if (!in_array($form['status'], ['draft', 'published'], true)) {
        $errors[] = 'Некорректный статус документа.';
    }

    if ($form['slug'] === '') {
        $form['slug'] = makeSlug($form['title']);
    } else {
        $form['slug'] = makeSlug($form['slug']);
    }

    if (documentSlugExists($pdo, $form['slug'], $id)) {
        $errors[] = 'Такой slug уже существует.';
    }

    $newFile = uploadDocumentFileOptional($_FILES['file'] ?? [], $errors);

    if (empty($errors)) {
        $publishedAt = null;

        if ($form['status'] === 'published') {
            $publishedAt = $form['published_at'] !== ''
                ? date('Y-m-d H:i:s', strtotime($form['published_at']))
                : date('Y-m-d H:i:s');
        }

        $filePath = $document['file_path'];
        $originalFileName = $document['original_file_name'];
        $fileType = $document['file_type'];
        $fileSize = $document['file_size'];

        if ($newFile !== null) {
            if (!empty($document['file_path'])) {
                $oldFilePath = __DIR__ . '/../../assets/uploads/documents/' . $document['file_path'];

                if (is_file($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            $filePath = $newFile['file_path'];
            $originalFileName = $newFile['original_file_name'];
            $fileType = $newFile['file_type'];
            $fileSize = $newFile['file_size'];
        }

        $stmt = $pdo->prepare("
            UPDATE documents
            SET
                title = :title,
                slug = :slug,
                description = :description,
                category = :category,
                file_path = :file_path,
                original_file_name = :original_file_name,
                file_type = :file_type,
                file_size = :file_size,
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
            'file_path' => $filePath,
            'original_file_name' => $originalFileName,
            'file_type' => $fileType,
            'file_size' => $fileSize,
            'status' => $form['status'],
            'published_at' => $publishedAt,
            'sort_order' => (int)$form['sort_order'],
            'id' => $id,
        ]);

        adminSetFlash('success', 'Документ успешно обновлён.');

        header('Location: ' . appUrl('admin/documents/index.php'));
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Редактирование документа</h2>
            <p>ID документа: <?= (int)$id ?></p>
        </div>

        <a href="<?= appUrl('admin/documents/index.php') ?>" class="btn-admin btn-light-admin">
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
                <label for="title">Название документа *</label>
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
                <label for="file">Новый файл</label>
                <input
                    type="file"
                    id="file"
                    name="file"
                    accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.jpg,.jpeg,.png,.webp,.zip,.rar"
                >

                <?php if (!empty($document['file_path'])): ?>
                    <div class="current-file-box">
                        <p>Текущий файл:</p>
                        <a href="<?= appUrl('pages/document-download.php?id=' . (int)$document['id']) ?>" target="_blank" class="file-link">
                            <?= e($document['original_file_name'] ?? $document['file_path']) ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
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
            <a href="<?= appUrl('admin/documents/index.php') ?>" class="btn-admin btn-light-admin">Отмена</a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>