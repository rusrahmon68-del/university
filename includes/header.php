<?php
// PUBLIC_HEADER_PHOTO_STYLE_V3_FULL_MENU_ACTIVE

declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/language.php';

if (!isset($pageTitle)) {
    $pageTitle = 'Сайт института';
}

$currentLang = function_exists('currentLanguage') ? currentLanguage() : 'ru';

if (!function_exists('photoHeaderText')) {
    function photoHeaderText(string $key): string
    {
        $lang = function_exists('currentLanguage') ? currentLanguage() : 'ru';

        $texts = [
            'site_name' => [
                'tg' => 'ПАЖӮҲИШГОҲИ ИЛМӢ ТАДҚИҚОТИИ МОЛИЯ',
                'ru' => 'НАУЧНО-ИССЛЕДОВАТЕЛЬСКИЙ ИНСТИТУТ ФИНАНСОВ',
                'en' => 'RESEARCH INSTITUTE OF FINANCE',
            ],
            'country' => [
                'tg' => 'ТОҶИКИСТОН',
                'ru' => 'ТАДЖИКИСТАН',
                'en' => 'TAJIKISTAN',
            ],
            'home' => [
                'tg' => 'АСОСӢ',
                'ru' => 'ГЛАВНАЯ',
                'en' => 'HOME',
            ],
            'about' => [
                'tg' => 'ДАР БОРАИ ИНСТИТУТ',
                'ru' => 'ОБ ИНСТИТУТЕ',
                'en' => 'ABOUT',
            ],
            'articles' => [
                'tg' => 'МАҚОЛАҲО',
                'ru' => 'СТАТЬИ',
                'en' => 'ARTICLES',
            ],
            'news' => [
                'tg' => 'ХАБАРҲО',
                'ru' => 'НОВОСТИ',
                'en' => 'NEWS',
            ],
            'announcements' => [
                'tg' => 'ЭЪЛОНҲО',
                'ru' => 'ОБЪЯВЛЕНИЯ',
                'en' => 'ANNOUNCEMENTS',
            ],
            'documents' => [
                'tg' => 'ҲУҶҶАТҲО',
                'ru' => 'ДОКУМЕНТЫ',
                'en' => 'DOCUMENTS',
            ],
            'education' => [
                'tg' => 'ТАҲСИЛОТ',
                'ru' => 'ОБРАЗОВАНИЕ',
                'en' => 'EDUCATION',
            ],
            'contact' => [
                'tg' => 'ТАМОС',
                'ru' => 'КОНТАКТЫ',
                'en' => 'CONTACTS',
            ],
            'search' => [
                'tg' => 'ҶУСТУҶӮ',
                'ru' => 'ПОИСК',
                'en' => 'SEARCH',
            ],
        ];

        return $texts[$key][$lang] ?? $texts[$key]['ru'] ?? $key;
    }
}

if (!function_exists('photoHeaderLangUrl')) {
    function photoHeaderLangUrl(string $lang): string
    {
        $path = $_SERVER['PHP_SELF'] ?? '/web/index.php';
        $query = $_GET ?? [];
        $query['lang'] = $lang;

        return $path . '?' . http_build_query($query);
    }
}

if (!function_exists('photoHeaderIsActive')) {
    function photoHeaderIsActive(string $key): bool
    {
        $currentFile = basename((string)($_SERVER['PHP_SELF'] ?? ''));
        $slug = trim((string)($_GET['slug'] ?? ''));

        return match ($key) {
            'home' => $currentFile === 'index.php',
            'about' => $currentFile === 'page.php' && $slug === 'about',
            'articles' => in_array($currentFile, ['articles.php', 'article-details.php'], true),
            'news' => in_array($currentFile, ['news.php', 'news-details.php'], true),
            'announcements' => in_array($currentFile, ['announcements.php', 'announcement-details.php'], true),
            'documents' => $currentFile === 'documents.php',
            'education' => in_array($currentFile, ['specialties.php', 'specialty-details.php'], true),
            'contact' => $currentFile === 'contact.php',
            'search' => $currentFile === 'search.php',
            default => false,
        };
    }
}

if (!function_exists('photoHeaderColumnExists')) {
    function photoHeaderColumnExists(PDO $pdo, string $table, string $column): bool
    {
        try {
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
        } catch (Throwable $e) {
            return false;
        }
    }
}

if (!function_exists('photoHeaderTableExists')) {
    function photoHeaderTableExists(PDO $pdo, string $table): bool
    {
        try {
            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM INFORMATION_SCHEMA.TABLES
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = :table_name
            ");

            $stmt->execute([
                'table_name' => $table,
            ]);

            return (int)$stmt->fetchColumn() > 0;
        } catch (Throwable $e) {
            return false;
        }
    }
}

if (!function_exists('photoHeaderNormalizeLogoUrl')) {
    function photoHeaderNormalizeLogoUrl(string $logo): string
    {
        $logo = trim($logo);

        if ($logo === '') {
            return '';
        }

        if (preg_match('~^(https?:)?//~i', $logo)) {
            return $logo;
        }

        $logo = str_replace('\\', '/', $logo);
        $logo = ltrim($logo, '/');

        if (str_starts_with($logo, 'web/')) {
            $logo = substr($logo, 4);
        }

        $possiblePaths = [
            $logo,
            'assets/uploads/settings/' . basename($logo),
            'assets/uploads/logo/' . basename($logo),
            'assets/images/' . basename($logo),
        ];

        foreach ($possiblePaths as $path) {
            $fullPath = __DIR__ . '/../' . $path;

            if (is_file($fullPath)) {
                return appUrl($path);
            }
        }

        return appUrl($logo);
    }
}

if (!function_exists('photoHeaderSettingLogo')) {
    function photoHeaderSettingLogo(PDO $pdo): string
    {
        if (!photoHeaderTableExists($pdo, 'settings')) {
            return '';
        }

        /*
         * Variant 1:
         * settings table has columns: setting_key, setting_value
         */
        if (
            photoHeaderColumnExists($pdo, 'settings', 'setting_key')
            && photoHeaderColumnExists($pdo, 'settings', 'setting_value')
        ) {
            $stmt = $pdo->prepare("
                SELECT setting_value
                FROM settings
                WHERE setting_key IN ('site_logo', 'logo', 'logo_path', 'header_logo')
                ORDER BY FIELD(setting_key, 'site_logo', 'header_logo', 'logo', 'logo_path')
                LIMIT 1
            ");

            $stmt->execute();
            $value = trim((string)$stmt->fetchColumn());

            return photoHeaderNormalizeLogoUrl($value);
        }

        /*
         * Variant 2:
         * settings table has columns: `key`, `value`
         */
        if (
            photoHeaderColumnExists($pdo, 'settings', 'key')
            && photoHeaderColumnExists($pdo, 'settings', 'value')
        ) {
            $stmt = $pdo->prepare("
                SELECT `value`
                FROM settings
                WHERE `key` IN ('site_logo', 'logo', 'logo_path', 'header_logo')
                ORDER BY FIELD(`key`, 'site_logo', 'header_logo', 'logo', 'logo_path')
                LIMIT 1
            ");

            $stmt->execute();
            $value = trim((string)$stmt->fetchColumn());

            return photoHeaderNormalizeLogoUrl($value);
        }

        /*
         * Variant 3:
         * settings table has direct column: logo / site_logo / header_logo
         */
        foreach (['site_logo', 'header_logo', 'logo', 'logo_path'] as $column) {
            if (photoHeaderColumnExists($pdo, 'settings', $column)) {
                $stmt = $pdo->query("
                    SELECT `{$column}`
                    FROM settings
                    WHERE `{$column}` IS NOT NULL AND `{$column}` <> ''
                    ORDER BY id DESC
                    LIMIT 1
                ");

                $value = trim((string)$stmt->fetchColumn());

                return photoHeaderNormalizeLogoUrl($value);
            }
        }

        return '';
    }
}

$headerLogoUrl = isset($pdo) && $pdo instanceof PDO
    ? photoHeaderSettingLogo($pdo)
    : '';


// HEADER_DYNAMIC_MENU_FROM_DATABASE_V1

if (!function_exists('photoHeaderTableExists')) {
    function photoHeaderTableExists(PDO $pdo, string $table): bool
    {
        try {
            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM INFORMATION_SCHEMA.TABLES
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = :table_name
            ");

            $stmt->execute([
                'table_name' => $table,
            ]);

            return (int)$stmt->fetchColumn() > 0;
        } catch (Throwable $e) {
            return false;
        }
    }
}

if (!function_exists('photoHeaderColumnExists')) {
    function photoHeaderColumnExists(PDO $pdo, string $table, string $column): bool
    {
        try {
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
        } catch (Throwable $e) {
            return false;
        }
    }
}

if (!function_exists('photoHeaderRowValue')) {
    function photoHeaderRowValue(array $row, array $columns): string
    {
        foreach ($columns as $column) {
            if (isset($row[$column]) && trim((string)$row[$column]) !== '') {
                return trim((string)$row[$column]);
            }
        }

        return '';
    }
}

if (!function_exists('photoHeaderMenuLabel')) {
    function photoHeaderMenuLabel(array $row, string $currentLang): string
    {
        $langColumn = 'title_' . $currentLang;

        return photoHeaderRowValue($row, [
            $langColumn,
            'title_ru',
            'title_tg',
            'title_en',
            'title',
            'label',
            'name',
            'value',
        ]);
    }
}

if (!function_exists('photoHeaderNormalizeMenuUrl')) {
    function photoHeaderNormalizeMenuUrl(string $url, string $currentLang): string
    {
        $url = trim($url);

        if ($url === '') {
            return appUrl('?lang=' . urlencode($currentLang));
        }

        if (preg_match('~^(https?:)?//~i', $url)) {
            return $url;
        }

        $url = str_replace('\\', '/', $url);
        $url = ltrim($url, '/');

        if ($url === 'index.php' || $url === './' || $url === '/') {
            return appUrl('?lang=' . urlencode($currentLang));
        }

        if (str_starts_with($url, 'web/')) {
            $url = substr($url, 4);
        }

        $separator = str_contains($url, '?') ? '&' : '?';

        if (!str_contains($url, 'lang=')) {
            $url .= $separator . 'lang=' . urlencode($currentLang);
        }

        return appUrl($url);
    }
}

if (!function_exists('photoHeaderMenuUrl')) {
    function photoHeaderMenuUrl(PDO $pdo, array $row, string $currentLang): string
    {
        $directUrl = photoHeaderRowValue($row, [
            'url',
            'link',
            'href',
            'path',
        ]);

        if ($directUrl !== '') {
            return photoHeaderNormalizeMenuUrl($directUrl, $currentLang);
        }

        $pageSlug = photoHeaderRowValue($row, [
            'page_slug',
            'slug',
        ]);

        if ($pageSlug !== '') {
            return appUrl('page.php?slug=' . urlencode($pageSlug) . '&lang=' . urlencode($currentLang));
        }

        if (isset($row['page_id']) && (int)$row['page_id'] > 0 && photoHeaderTableExists($pdo, 'pages')) {
            $pageId = (int)$row['page_id'];

            $slugColumn = photoHeaderColumnExists($pdo, 'pages', 'slug') ? 'slug' : 'id';

            try {
                $stmt = $pdo->prepare("SELECT `{$slugColumn}` FROM `pages` WHERE `id` = :id LIMIT 1");
                $stmt->execute([
                    'id' => $pageId,
                ]);

                $value = trim((string)$stmt->fetchColumn());

                if ($value !== '') {
                    if ($slugColumn === 'slug') {
                        return appUrl('page.php?slug=' . urlencode($value) . '&lang=' . urlencode($currentLang));
                    }

                    return appUrl('page.php?id=' . urlencode($value) . '&lang=' . urlencode($currentLang));
                }
            } catch (Throwable $e) {
                return appUrl('?lang=' . urlencode($currentLang));
            }
        }

        return appUrl('?lang=' . urlencode($currentLang));
    }
}

if (!function_exists('photoHeaderFallbackMenu')) {
    function photoHeaderFallbackMenu(string $currentLang): array
    {
        return [
            [
                'key' => 'home',
                'label' => photoHeaderText('home'),
                'url' => appUrl('?lang=' . urlencode($currentLang)),
             ],
            // [
            //     'key' => 'about',
            //     'label' => photoHeaderText('about'),
            //     'url' => appUrl('pages/page.php?slug=about&lang=' . urlencode($currentLang)),
            // ],
            // [
            //     'key' => 'articles',
            //     'label' => photoHeaderText('articles'),
            //     'url' => appUrl('pages/articles.php?lang=' . urlencode($currentLang)),
            // ],
            // [
            //     'key' => 'news',
            //     'label' => photoHeaderText('news'),
            //     'url' => appUrl('pages/news.php?lang=' . urlencode($currentLang)),
            // ],
            // [
            //     'key' => 'announcements',
            //     'label' => photoHeaderText('announcements'),
            //     'url' => appUrl('pages/announcements.php?lang=' . urlencode($currentLang)),
            // ],
            // [
            //     'key' => 'documents',
            //     'label' => photoHeaderText('documents'),
            //     'url' => appUrl('pages/documents.php?lang=' . urlencode($currentLang)),
            // ],
            // [
            //     'key' => 'education',
            //     'label' => photoHeaderText('education'),
            //     'url' => appUrl('pages/specialties.php?lang=' . urlencode($currentLang)),
            // ],
            // // [
            // //     'key' => 'contact',
            // //     'label' => photoHeaderText('contact'),
            // //     'url' => appUrl('pages/contact.php?lang=' . urlencode($currentLang)),
            // // ],
            // [
            //     'key' => 'search',
            //     'label' => photoHeaderText('search'),
            //     'url' => appUrl('pages/search.php?lang=' . urlencode($currentLang)),
            // ],
        ];
    }
}

if (!function_exists('photoHeaderDatabaseMenu')) {
    function photoHeaderDatabaseMenu(PDO $pdo, string $currentLang): array
    {
        if (!photoHeaderTableExists($pdo, 'menu_items')) {
            return [];
        }

        $columns = ['id'];

        $possibleColumns = [
            'title',
            'title_tg',
            'title_ru',
            'title_en',
            'label',
            'name',
            'value',
            'url',
            'link',
            'href',
            'path',
            'slug',
            'page_slug',
            'page_id',
            'is_active',
            'status',
            'sort_order',
            'position',
            'menu_id',
        ];

        foreach ($possibleColumns as $column) {
            if (photoHeaderColumnExists($pdo, 'menu_items', $column)) {
                $columns[] = $column;
            }
        }

        $sql = "SELECT `" . implode('`, `', $columns) . "` FROM `menu_items`";

        $where = [];

        if (photoHeaderColumnExists($pdo, 'menu_items', 'is_active')) {
            $where[] = "(`is_active` = 1 OR `is_active` = '1')";
        }

        if (photoHeaderColumnExists($pdo, 'menu_items', 'status')) {
            $where[] = "(`status` = 'active' OR `status` = 'published' OR `status` = 'Опубликовано' OR `status` = 'опубликовано')";
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        if (photoHeaderColumnExists($pdo, 'menu_items', 'sort_order')) {
            $sql .= " ORDER BY `sort_order` ASC, `id` ASC";
        } elseif (photoHeaderColumnExists($pdo, 'menu_items', 'position')) {
            $sql .= " ORDER BY `position` ASC, `id` ASC";
        } else {
            $sql .= " ORDER BY `id` ASC";
        }

        try {
            $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return [];
        }

        $items = [];

        foreach ($rows as $row) {
            $label = photoHeaderMenuLabel($row, $currentLang);

            if ($label === '') {
                continue;
            }

            $url = photoHeaderMenuUrl($pdo, $row, $currentLang);

            $items[] = [
                'key' => 'db_menu_' . (int)($row['id'] ?? 0),
                'label' => $label,
                'url' => $url,
            ];
        }

        return $items;
    }
}

if (!function_exists('photoHeaderIsActiveUrl')) {
    function photoHeaderIsActiveUrl(string $url): bool
    {
        $currentPath = str_replace('\\', '/', (string)($_SERVER['PHP_SELF'] ?? ''));
        $currentQuery = $_GET ?? [];

        $parsed = parse_url($url);
        $urlPath = str_replace('\\', '/', (string)($parsed['path'] ?? ''));

        if ($urlPath !== '' && str_ends_with($currentPath, basename($urlPath))) {
            if (isset($currentQuery['slug']) && isset($parsed['query'])) {
                parse_str((string)$parsed['query'], $urlQuery);

                if (isset($urlQuery['slug'])) {
                    return (string)$currentQuery['slug'] === (string)$urlQuery['slug'];
                }
            }

            return true;
        }

        if (str_contains($url, '?lang=') && basename($currentPath) === 'index.php') {
            return true;
        }

        return false;
    }
}

$menu = isset($pdo) && $pdo instanceof PDO
    ? photoHeaderDatabaseMenu($pdo, $currentLang)
    : [];

if (empty($menu)) {
    $menu = photoHeaderFallbackMenu($currentLang);
}
?>
<!DOCTYPE html>
<html lang="<?= e($currentLang) ?>">
<head>
    <meta charset="UTF-8">
    <title><?= e($pageTitle) ?> — <?= e(photoHeaderText('site_name')) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="<?= appUrl('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= appUrl('assets/css/responsive.css') ?>">
    <link rel="stylesheet" href="<?= appUrl('assets/css/header-fix.css?v=12') ?>">
</head>
<body>

<header class="photo-site-header">
    <div class="photo-header-wrap">
        <div class="photo-header-top">
           

            <a href="<?= appUrl('?lang=' . urlencode($currentLang)) ?>" class="photo-logo <?= $headerLogoUrl !== '' ? 'has-real-logo' : '' ?>" aria-label="Home">
                <?php if ($headerLogoUrl !== ''): ?>
                    <img src="<?= e($headerLogoUrl) ?>" alt="<?= e(photoHeaderText('site_name')) ?>">
                <?php else: ?>
                    <span class="photo-logo-sun"></span>
                    <span class="photo-logo-book"></span>
                <?php endif; ?>
            </a>

            <a href="<?= appUrl('?lang=' . urlencode($currentLang)) ?>" class="photo-site-title">
                <strong><?= e(photoHeaderText('site_name')) ?></strong>
                <span><?= e(photoHeaderText('country')) ?></span>
            </a>

            <div class="photo-language">
                <a href="<?= e(photoHeaderLangUrl('tg')) ?>" class="<?= $currentLang === 'tg' ? 'active' : '' ?>">TJ</a>
                <span>|</span>
                <a href="<?= e(photoHeaderLangUrl('ru')) ?>" class="<?= $currentLang === 'ru' ? 'active' : '' ?>">RU</a>
                <span>|</span>
                <a href="<?= e(photoHeaderLangUrl('en')) ?>" class="<?= $currentLang === 'en' ? 'active' : '' ?>">EN</a>
            </div>
        </div>

        <nav class="photo-main-nav">
            <?php foreach ($menu as $item): ?>
                <a
                    href="<?= e($item['url']) ?>"
                    class="<?= photoHeaderIsActiveUrl((string)$item['url']) ? 'active' : '' ?>"
                >
                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>