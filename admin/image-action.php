<?php
// ADMIN_IMAGE_ACTION_FINAL_V1

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/_entity-image.php';

function imageActionCleanReturnUrl(string $returnUrl): string
{
    $returnUrl = trim($returnUrl);

    if ($returnUrl === '' || str_contains($returnUrl, '://')) {
        return 'index.php';
    }

    $parts = parse_url($returnUrl);

    $path = $parts['path'] ?? 'index.php';
    $query = $parts['query'] ?? '';

    parse_str($query, $params);

    unset($params['image_status'], $params['image_error']);

    $newQuery = http_build_query($params);

    return $newQuery !== '' ? $path . '?' . $newQuery : $path;
}

function imageActionRedirect(string $returnUrl, string $key, string $value): void
{
    $cleanUrl = imageActionCleanReturnUrl($returnUrl);
    $separator = str_contains($cleanUrl, '?') ? '&' : '?';

    header('Location: ' . $cleanUrl . $separator . $key . '=' . urlencode($value));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$module = trim((string)($_POST['module'] ?? ''));
$id = (int)($_POST['id'] ?? 0);
$action = trim((string)($_POST['action'] ?? ''));
$returnUrl = trim((string)($_POST['return_url'] ?? ''));

try {
    if ($module === '' || $id <= 0) {
        throw new RuntimeException('Неверные параметры фотографии.');
    }

    $config = adminEntityImageConfig($module);
    $table = $config['table'];

    if (!adminEntityImageColumnExists($pdo, $table, 'image')) {
        throw new RuntimeException('В таблице `' . $table . '` нет колонки image. Откройте /web/admin/migrate-image-columns.php');
    }

    $currentImage = adminEntityImageCurrent($pdo, $module, $id);

    if ($action === 'delete') {
        adminEntityImageDeleteFile($module, $currentImage);

        $stmt = $pdo->prepare("UPDATE `{$table}` SET `image` = NULL WHERE `id` = :id");
        $stmt->execute([
            'id' => $id,
        ]);

        imageActionRedirect($returnUrl, 'image_status', 'deleted');
    }

    if ($action !== 'upload') {
        throw new RuntimeException('Неверное действие с фотографией.');
    }

    if (!isset($_FILES['image']) || !is_array($_FILES['image'])) {
        throw new RuntimeException('Файл не выбран.');
    }

    $file = $_FILES['image'];

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Ошибка загрузки файла.');
    }

    $maxSize = 5 * 1024 * 1024;

    if ((int)$file['size'] > $maxSize) {
        throw new RuntimeException('Файл слишком большой. Максимум 5 MB.');
    }

    $originalName = (string)($file['name'] ?? '');
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($extension, $allowedExtensions, true)) {
        throw new RuntimeException('Разрешены только JPG, JPEG, PNG, WEBP.');
    }

    $tmpName = (string)($file['tmp_name'] ?? '');

    if ($tmpName === '' || !is_uploaded_file($tmpName)) {
        throw new RuntimeException('Временный файл не найден.');
    }

    $imageInfo = @getimagesize($tmpName);

    if ($imageInfo === false) {
        throw new RuntimeException('Загруженный файл не является изображением.');
    }

    $newFileName = $module . '_' . $id . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(5)) . '.' . $extension;
    $uploadDir = adminEntityImageUploadDir($module);
    $targetPath = $uploadDir . $newFileName;

    if (!move_uploaded_file($tmpName, $targetPath)) {
        throw new RuntimeException('Не удалось сохранить фотографию.');
    }

    if ($currentImage !== '') {
        adminEntityImageDeleteFile($module, $currentImage);
    }

    $stmt = $pdo->prepare("UPDATE `{$table}` SET `image` = :image WHERE `id` = :id");
    $stmt->execute([
        'image' => $newFileName,
        'id' => $id,
    ]);

    imageActionRedirect($returnUrl, 'image_status', 'updated');
} catch (Throwable $e) {
    imageActionRedirect($returnUrl, 'image_error', $e->getMessage());
}