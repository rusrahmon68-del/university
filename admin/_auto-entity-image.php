<?php
// ADMIN_AUTO_ENTITY_IMAGE_WIDGET_FINAL_V1

declare(strict_types=1);

require_once __DIR__ . '/_entity-image.php';

if (!function_exists('adminAutoEntityImageModule')) {
    function adminAutoEntityImageModule(): string
    {
        $script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? ''));

        if (str_contains($script, '/admin/pages/')) {
            return 'pages';
        }

        if (str_contains($script, '/admin/news/')) {
            return 'news';
        }

        if (str_contains($script, '/admin/articles/')) {
            return 'articles';
        }

        if (str_contains($script, '/admin/announcements/')) {
            return 'announcements';
        }

        if (str_contains($script, '/admin/specialties/')) {
            return 'specialties';
        }

        if (str_contains($script, '/admin/documents/')) {
            return 'documents';
        }

        return '';
    }
}

if (!function_exists('adminAutoEntityImageTitle')) {
    function adminAutoEntityImageTitle(string $module): string
    {
        return match ($module) {
            'pages' => 'Фото страницы',
            'news' => 'Фото новости',
            'articles' => 'Фото статьи',
            'announcements' => 'Фото объявления',
            'specialties' => 'Фото специальности',
            'documents' => 'Фото документа',
            default => 'Фотография',
        };
    }
}

if (!function_exists('adminAutoEntityImageWidget')) {
    function adminAutoEntityImageWidget(PDO $pdo, ?int $id = null): void
    {
        $module = adminAutoEntityImageModule();

        if ($module === '') {
            echo '<div class="admin-image-alert error">Не удалось определить раздел для фотографии.</div>';
            return;
        }

        $recordId = $id ?? (int)($_GET['id'] ?? 0);

        if ($recordId <= 0) {
            echo '<div class="admin-image-alert error">Не найден ID записи для фотографии.</div>';
            return;
        }

        adminEntityImageWidget(
            $pdo,
            $module,
            $recordId,
            adminAutoEntityImageTitle($module)
        );
    }
}