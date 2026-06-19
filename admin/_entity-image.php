<?php
// ADMIN_ENTITY_IMAGE_WIDGET_FINAL_V1

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

if (is_file(__DIR__ . '/../includes/functions.php')) {
    require_once __DIR__ . '/../includes/functions.php';
}

if (!function_exists('adminEntityImageH')) {
    function adminEntityImageH(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('adminEntityImageBaseUrl')) {
    function adminEntityImageBaseUrl(string $path): string
    {
        $path = ltrim($path, '/');

        if (function_exists('appUrl')) {
            return appUrl($path);
        }

        return '/web/' . $path;
    }
}

if (!function_exists('adminEntityImageModules')) {
    function adminEntityImageModules(): array
    {
        return [
            'pages' => [
                'table' => 'pages',
                'folder' => 'pages',
                'label' => 'Страница',
            ],
            'news' => [
                'table' => 'news',
                'folder' => 'news',
                'label' => 'Новость',
            ],
            'articles' => [
                'table' => 'articles',
                'folder' => 'articles',
                'label' => 'Статья',
            ],
            'announcements' => [
                'table' => 'announcements',
                'folder' => 'announcements',
                'label' => 'Объявление',
            ],
            'specialties' => [
                'table' => 'specialties',
                'folder' => 'specialties',
                'label' => 'Специальность',
            ],
            'documents' => [
                'table' => 'documents',
                'folder' => 'documents',
                'label' => 'Документ',
            ],
        ];
    }
}

if (!function_exists('adminEntityImageConfig')) {
    function adminEntityImageConfig(string $module): array
    {
        $modules = adminEntityImageModules();

        if (!isset($modules[$module])) {
            throw new RuntimeException('Неверный раздел для фотографии: ' . $module);
        }

        return $modules[$module];
    }
}

if (!function_exists('adminEntityImageColumnExists')) {
    function adminEntityImageColumnExists(PDO $pdo, string $table, string $column): bool
    {
        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = :table_name
              AND COLUMN_NAME = :column_name
        ");

        $stmt->execute([
            'table_name' => $table,
            'column_name' => $column,
        ]);

        return (int)$stmt->fetchColumn() > 0;
    }
}

if (!function_exists('adminEntityImageUploadDir')) {
    function adminEntityImageUploadDir(string $module): string
    {
        $config = adminEntityImageConfig($module);

        $dir = __DIR__ . '/../assets/uploads/' . $config['folder'] . '/';

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        return $dir;
    }
}

if (!function_exists('adminEntityImagePublicUrl')) {
    function adminEntityImagePublicUrl(string $module, ?string $fileName): string
    {
        $fileName = basename(trim((string)$fileName));

        if ($fileName === '') {
            return '';
        }

        $config = adminEntityImageConfig($module);
        $filePath = __DIR__ . '/../assets/uploads/' . $config['folder'] . '/' . $fileName;

        if (!is_file($filePath)) {
            return '';
        }

        return adminEntityImageBaseUrl('assets/uploads/' . $config['folder'] . '/' . $fileName);
    }
}

if (!function_exists('adminEntityImageCurrent')) {
    function adminEntityImageCurrent(PDO $pdo, string $module, int $id): string
    {
        $config = adminEntityImageConfig($module);
        $table = $config['table'];

        if (!adminEntityImageColumnExists($pdo, $table, 'image')) {
            return '';
        }

        $stmt = $pdo->prepare("SELECT `image` FROM `{$table}` WHERE `id` = :id LIMIT 1");
        $stmt->execute([
            'id' => $id,
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return '';
        }

        return basename(trim((string)($row['image'] ?? '')));
    }
}

if (!function_exists('adminEntityImageDeleteFile')) {
    function adminEntityImageDeleteFile(string $module, ?string $fileName): void
    {
        $fileName = basename(trim((string)$fileName));

        if ($fileName === '') {
            return;
        }

        $filePath = adminEntityImageUploadDir($module) . $fileName;

        if (is_file($filePath)) {
            unlink($filePath);
        }
    }
}

if (!function_exists('adminEntityImageReturnUrl')) {
    function adminEntityImageReturnUrl(): string
    {
        $url = (string)($_SERVER['REQUEST_URI'] ?? '');

        if ($url === '') {
            return 'index.php';
        }

        return $url;
    }
}

if (!function_exists('adminEntityImageStatusBox')) {
    function adminEntityImageStatusBox(): void
    {
        $status = trim((string)($_GET['image_status'] ?? ''));
        $error = trim((string)($_GET['image_error'] ?? ''));

        if ($status === 'updated') {
            echo '<div class="admin-image-alert success">Фотография успешно сохранена.</div>';
        }

        if ($status === 'deleted') {
            echo '<div class="admin-image-alert success">Фотография удалена.</div>';
        }

        if ($error !== '') {
            echo '<div class="admin-image-alert error">' . adminEntityImageH($error) . '</div>';
        }
    }
}

if (!function_exists('adminEntityImageStyles')) {
    function adminEntityImageStyles(): void
    {
        static $printed = false;

        if ($printed) {
            return;
        }

        $printed = true;
        ?>

        <style>
            .admin-entity-image-box {
                margin: 22px 0;
                padding: 18px;
                background: #ffffff;
                border: 1px solid #d9dee7;
                border-radius: 14px;
                box-shadow: 0 10px 24px rgba(15, 23, 42, 0.05);
            }

            .admin-entity-image-header {
                margin-bottom: 14px;
            }

            .admin-entity-image-header h2 {
                margin: 0 0 6px;
                color: #0f172a;
                font-size: 18px;
                font-weight: 900;
            }

            .admin-entity-image-header p {
                margin: 0;
                color: #64748b;
                font-size: 14px;
            }

            .admin-image-alert {
                border-radius: 10px;
                padding: 10px 12px;
                font-weight: 900;
                margin-bottom: 12px;
                font-size: 13px;
            }

            .admin-image-alert.success {
                background: #ecfdf5;
                color: #047857;
                border: 1px solid #bbf7d0;
            }

            .admin-image-alert.error {
                background: #fef2f2;
                color: #b91c1c;
                border: 1px solid #fecaca;
            }

            .admin-entity-image-grid {
                display: grid;
                grid-template-columns: 180px minmax(0, 1fr);
                gap: 16px;
                align-items: start;
            }

            .admin-entity-image-preview {
                width: 180px;
                height: 110px;
                border-radius: 10px;
                overflow: hidden;
                background: #f8fafc;
                border: 1px solid #d9dee7;
            }

            .admin-entity-image-preview img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            .admin-entity-image-empty {
                width: 100%;
                height: 100%;
                display: grid;
                place-items: center;
                color: #64748b;
                font-weight: 900;
                font-size: 13px;
                background: #f8fafc;
            }

            .admin-entity-image-actions {
                display: grid;
                gap: 10px;
            }

            .admin-entity-image-form {
                display: flex;
                align-items: end;
                gap: 10px;
                flex-wrap: wrap;
            }

            .admin-entity-image-label {
                display: grid;
                gap: 6px;
                color: #0f172a;
                font-weight: 900;
                font-size: 13px;
            }

            .admin-entity-image-form input[type="file"] {
                width: 280px;
                max-width: 100%;
                padding: 8px;
                border: 1px solid #d9dee7;
                border-radius: 8px;
                background: #ffffff;
                font-size: 13px;
            }

            .admin-entity-image-btn {
                min-height: 36px;
                padding: 0 14px;
                border-radius: 8px;
                font-weight: 900;
                cursor: pointer;
                font-size: 13px;
            }

            .admin-entity-image-btn.save {
                border: 0;
                background: #9a7a3f;
                color: #ffffff;
            }

            .admin-entity-image-btn.delete {
                background: #fef2f2;
                color: #b91c1c;
                border: 1px solid #fecaca;
            }

            .admin-entity-image-actions small {
                color: #64748b;
                font-weight: 700;
                font-size: 12px;
            }

            @media (max-width: 760px) {
                .admin-entity-image-grid {
                    grid-template-columns: 1fr;
                }

                .admin-entity-image-preview {
                    width: 100%;
                    height: 180px;
                }

                .admin-entity-image-form {
                    align-items: stretch;
                    flex-direction: column;
                }

                .admin-entity-image-form input[type="file"],
                .admin-entity-image-btn {
                    width: 100%;
                }
            }
        </style>

        <?php
    }
}

if (!function_exists('adminEntityImageWidget')) {
    function adminEntityImageWidget(PDO $pdo, string $module, int $id, string $title = 'Фотография'): void
    {
        adminEntityImageStyles();

        $config = adminEntityImageConfig($module);
        $table = $config['table'];

        if ($id <= 0) {
            echo '<div class="admin-image-alert error">Не найден ID записи для фотографии.</div>';
            return;
        }

        if (!adminEntityImageColumnExists($pdo, $table, 'image')) {
            echo '<div class="admin-image-alert error">В таблице `' . adminEntityImageH($table) . '` нет колонки image. Сначала открой: /web/admin/migrate-image-columns.php</div>';
            return;
        }

        $currentImage = adminEntityImageCurrent($pdo, $module, $id);
        $imageUrl = adminEntityImagePublicUrl($module, $currentImage);
        $returnUrl = adminEntityImageReturnUrl();
        $actionUrl = adminEntityImageBaseUrl('admin/image-action.php');
        ?>

        <section class="admin-entity-image-box">
            <div class="admin-entity-image-header">
                <h2><?= adminEntityImageH($title) ?></h2>
                <p>
                    Добавить, заменить или удалить фотографию:
                    <strong><?= adminEntityImageH($config['label']) ?> #<?= (int)$id ?></strong>
                </p>
            </div>

            <?php adminEntityImageStatusBox(); ?>

            <div class="admin-entity-image-grid">
                <div class="admin-entity-image-preview">
                    <?php if ($imageUrl !== ''): ?>
                        <img src="<?= adminEntityImageH($imageUrl . '?v=' . time()) ?>" alt="Фото">
                    <?php else: ?>
                        <div class="admin-entity-image-empty">Фото не добавлено</div>
                    <?php endif; ?>
                </div>

                <div class="admin-entity-image-actions">
                    <form
                        method="post"
                        action="<?= adminEntityImageH($actionUrl) ?>"
                        enctype="multipart/form-data"
                        class="admin-entity-image-form"
                    >
                        <input type="hidden" name="module" value="<?= adminEntityImageH($module) ?>">
                        <input type="hidden" name="id" value="<?= (int)$id ?>">
                        <input type="hidden" name="action" value="upload">
                        <input type="hidden" name="return_url" value="<?= adminEntityImageH($returnUrl) ?>">

                        <label class="admin-entity-image-label">
                            Выбрать новую фотографию
                            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required>
                        </label>

                        <button type="submit" class="admin-entity-image-btn save">
                            Сохранить фото
                        </button>
                    </form>

                    <?php if ($currentImage !== ''): ?>
                        <form
                            method="post"
                            action="<?= adminEntityImageH($actionUrl) ?>"
                            class="admin-entity-image-form"
                            onsubmit="return confirm('Удалить фотографию?')"
                        >
                            <input type="hidden" name="module" value="<?= adminEntityImageH($module) ?>">
                            <input type="hidden" name="id" value="<?= (int)$id ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="return_url" value="<?= adminEntityImageH($returnUrl) ?>">

                            <button type="submit" class="admin-entity-image-btn delete">
                                Удалить фото
                            </button>
                        </form>
                    <?php endif; ?>

                    <small>Разрешены JPG, JPEG, PNG, WEBP. Максимальный размер — 5 MB.</small>
                </div>
            </div>
        </section>

        <?php
    }
}