<?php
// ADMIN_IMAGE_HELPER_V1

declare(strict_types=1);

if (!function_exists('adminImageH')) {
    function adminImageH(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('adminImageAllowedModules')) {
    function adminImageAllowedModules(): array
    {
        return [
            'pages',
            'news',
            'articles',
            'announcements',
            'specialties',
            'documents',
            'gallery',
        ];
    }
}

if (!function_exists('adminImageUploadDir')) {
    function adminImageUploadDir(string $module): string
    {
        $module = trim($module);

        if (!in_array($module, adminImageAllowedModules(), true)) {
            throw new RuntimeException('Неверный модуль для изображения.');
        }

        $dir = __DIR__ . '/../assets/uploads/' . $module . '/';

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        return $dir;
    }
}

if (!function_exists('adminImageUploadUrl')) {
    function adminImageUploadUrl(string $module, string $fileName): string
    {
        $fileName = basename($fileName);

        if ($fileName === '') {
            return '';
        }

        return '../assets/uploads/' . $module . '/' . $fileName;
    }
}

if (!function_exists('adminImageDelete')) {
    function adminImageDelete(string $module, ?string $fileName): void
    {
        $fileName = basename(trim((string)$fileName));

        if ($fileName === '') {
            return;
        }

        $dir = adminImageUploadDir($module);
        $path = $dir . $fileName;

        if (is_file($path)) {
            unlink($path);
        }
    }
}

if (!function_exists('adminImageUpload')) {
    function adminImageUpload(string $inputName, string $module, ?string $oldImage = null): string
    {
        $oldImage = basename(trim((string)$oldImage));

        if (!isset($_FILES[$inputName]) || !is_array($_FILES[$inputName])) {
            return $oldImage;
        }

        $file = $_FILES[$inputName];

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return $oldImage;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Ошибка загрузки изображения.');
        }

        $maxSize = 5 * 1024 * 1024;

        if ((int)$file['size'] > $maxSize) {
            throw new RuntimeException('Изображение слишком большое. Максимум 5 MB.');
        }

        $originalName = (string)($file['name'] ?? '');
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($extension, $allowedExtensions, true)) {
            throw new RuntimeException('Разрешены только JPG, JPEG, PNG, WEBP.');
        }

        $tmpName = (string)($file['tmp_name'] ?? '');

        if ($tmpName === '' || !is_uploaded_file($tmpName)) {
            throw new RuntimeException('Временный файл изображения не найден.');
        }

        $newFileName = date('YmdHis') . '_' . bin2hex(random_bytes(6)) . '.' . $extension;
        $dir = adminImageUploadDir($module);
        $targetPath = $dir . $newFileName;

        if (!move_uploaded_file($tmpName, $targetPath)) {
            throw new RuntimeException('Не удалось сохранить изображение.');
        }

        if ($oldImage !== '') {
            adminImageDelete($module, $oldImage);
        }

        return $newFileName;
    }
}

if (!function_exists('adminImageField')) {
    function adminImageField(string $module, ?string $currentImage = null, string $inputName = 'image'): void
    {
        $currentImage = basename(trim((string)$currentImage));
        $imageUrl = $currentImage !== '' ? adminImageUploadUrl($module, $currentImage) . '?v=' . time() : '';
        ?>

        <div class="admin-image-box">
            <label class="admin-image-label">Фотография</label>

            <?php if ($imageUrl !== ''): ?>
                <div class="admin-image-preview">
                    <img src="<?= adminImageH($imageUrl) ?>" alt="Фото">
                </div>

                <label class="admin-image-delete">
                    <input type="checkbox" name="delete_image" value="1">
                    Удалить текущее фото
                </label>
            <?php else: ?>
                <div class="admin-image-empty">
                    Фото не добавлено
                </div>
            <?php endif; ?>

            <input
                type="file"
                name="<?= adminImageH($inputName) ?>"
                accept=".jpg,.jpeg,.png,.webp"
                class="admin-image-input"
            >

            <small>Можно загрузить JPG, JPEG, PNG или WEBP. Максимум 5 MB.</small>
        </div>

        <?php
    }
}