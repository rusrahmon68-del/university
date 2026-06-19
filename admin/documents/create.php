<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Добавить документ';
$admin = currentAdmin();

$errors = [];

$form = [
    'title' => '',
    'slug' => '',
    'description' => '',
    'category' => '',
    'status' => 'published',
    'published_at' => date('Y-m-d\TH:i'),
    'sort_order' => '0',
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

function uploadDocumentFile(array $file, array &$errors): ?array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Загрузите файл документа.';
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

    if (documentSlugExists($pdo, $form['slug'])) {
        $errors[] = 'Такой slug уже существует.';
    }

    $fileData = uploadDocumentFile($_FILES['file'] ?? [], $errors);

    if (empty($errors) && $fileData !== null) {
        $publishedAt = null;

        if ($form['status'] === 'published') {
            $publishedAt = $form['published_at'] !== ''
                ? date('Y-m-d H:i:s', strtotime($form['published_at']))
                : date('Y-m-d H:i:s');
        }

        $stmt = $pdo->prepare("
            INSERT INTO documents (
                title,
                slug,
                description,
                category,
                file_path,
                original_file_name,
                file_type,
                file_size,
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
                :file_path,
                :original_file_name,
                :file_type,
                :file_size,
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
            'file_path' => $fileData['file_path'],
            'original_file_name' => $fileData['original_file_name'],
            'file_type' => $fileData['file_type'],
            'file_size' => $fileData['file_size'],
            'status' => $form['status'],
            'published_at' => $publishedAt,
            'sort_order' => (int)$form['sort_order'],
            'created_by' => $admin['id'] ?? null,
        ]);

        adminSetFlash('success', 'Документ успешно создан.');

        header('Location: ' . appUrl('admin/documents/index.php'));
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Новый документ</h2>
            <p>Загрузите документ для публичного сайта университета.</p>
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
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= e($form['title']) ?>"
                    placeholder="Например: Правила приёма"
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
                    placeholder="pravila-priema"
                >
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="category">Категория</label>
                <input
                    type="text"
                    id="category"
                    name="category"
                    value="<?= e($form['category']) ?>"
                    placeholder="Например: Абитуриенту"
                >
            </div>

            <div class="form-group">
                <label for="file">Файл документа *</label>
                <input
                    type="file"
                    id="file"
                    name="file"
                    accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.jpg,.jpeg,.png,.webp,.zip,.rar"
                    required
                >
                <small>PDF, Word, Excel, PowerPoint, TXT, изображения, ZIP/RAR. До 20 МБ.</small>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Описание</label>
            <textarea id="description" name="description"><?= e($form['description']) ?></textarea>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="published_at">Дата публикации</label>
                <input
                    type="datetime-local"
                    id="published_at"
                    name="published_at"
                    value="<?= e($form['published_at']) ?>"
                >
            </div>

            <div class="form-group">
                <label for="sort_order">Сортировка</label>
                <input
                    type="number"
                    id="sort_order"
                    name="sort_order"
                    value="<?= e($form['sort_order']) ?>"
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
                Сохранить документ
            </button>

            <a href="<?= appUrl('admin/documents/index.php') ?>" class="btn-admin btn-light-admin">
                Отмена
            </a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>