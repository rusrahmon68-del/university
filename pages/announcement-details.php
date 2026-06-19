<?php
// PUBLIC_ANNOUNCEMENT_DETAILS_V2_STABLE

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/language.php';

$currentLang = currentLanguage();

if (!function_exists('annDetailText')) {
    function annDetailText(string $key): string
    {
        $lang = currentLanguage();

        $texts = [
            'announcements' => [
                'tg' => 'Эълонҳо',
                'ru' => 'Объявления',
                'en' => 'Announcements',
            ],
            'announcement' => [
                'tg' => 'Эълон',
                'ru' => 'Объявление',
                'en' => 'Announcement',
            ],
            'announcement_not_found' => [
                'tg' => 'Эълон ёфт нашуд',
                'ru' => 'Объявление не найдено',
                'en' => 'Announcement not found',
            ],
            'announcement_not_found_text' => [
                'tg' => 'Эълони дархостшуда вуҷуд надорад ё нашр нашудааст.',
                'ru' => 'Запрошенное объявление не существует или не опубликовано.',
                'en' => 'The requested announcement does not exist or is not published.',
            ],
            'back_to_announcements' => [
                'tg' => 'Ҳамаи эълонҳо',
                'ru' => 'Все объявления',
                'en' => 'All announcements',
            ],
            'published_at' => [
                'tg' => 'Санаи нашр',
                'ru' => 'Дата публикации',
                'en' => 'Published at',
            ],
            'content_empty' => [
                'tg' => 'Матни эълон ҳоло илова нашудааст.',
                'ru' => 'Текст объявления пока не добавлен.',
                'en' => 'Announcement content has not been added yet.',
            ],
            'not_specified' => [
                'tg' => 'Нишон дода нашудааст',
                'ru' => 'Не указано',
                'en' => 'Not specified',
            ],
        ];

        return $texts[$key][$lang] ?? $texts[$key]['ru'] ?? $key;
    }
}

if (!function_exists('annDetailTableExists')) {
    function annDetailTableExists(PDO $pdo, string $table): bool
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

if (!function_exists('annDetailColumnExists')) {
    function annDetailColumnExists(PDO $pdo, string $table, string $column): bool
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

if (!function_exists('annDetailValue')) {
    function annDetailValue(array $row, string $field): string
    {
        $lang = currentLanguage();
        $localizedField = $field . '_' . $lang;

        if (isset($row[$localizedField]) && trim((string)$row[$localizedField]) !== '') {
            return trim((string)$row[$localizedField]);
        }

        if (isset($row[$field . '_ru']) && trim((string)$row[$field . '_ru']) !== '') {
            return trim((string)$row[$field . '_ru']);
        }

        if (isset($row[$field]) && trim((string)$row[$field]) !== '') {
            return trim((string)$row[$field]);
        }

        if (isset($row[$field . '_tg']) && trim((string)$row[$field . '_tg']) !== '') {
            return trim((string)$row[$field . '_tg']);
        }

        if (isset($row[$field . '_en']) && trim((string)$row[$field . '_en']) !== '') {
            return trim((string)$row[$field . '_en']);
        }

        return '';
    }
}

if (!function_exists('annDetailRenderContent')) {
    function annDetailRenderContent(string $content): string
    {
        $content = trim($content);

        if ($content === '') {
            return '';
        }

        if ($content !== strip_tags($content)) {
            return $content;
        }

        return nl2br(e($content));
    }
}

if (!function_exists('annDetailDate')) {
    function annDetailDate(?string $value): string
    {
        $value = trim((string)$value);

        if ($value === '') {
            return '';
        }

        $timestamp = strtotime($value);

        if ($timestamp === false) {
            return $value;
        }

        return date('d.m.Y', $timestamp);
    }
}

$slug = trim((string)($_GET['slug'] ?? ''));

$announcement = false;

if (
    $slug !== ''
    && annDetailTableExists($pdo, 'announcements')
    && annDetailColumnExists($pdo, 'announcements', 'slug')
) {
    $columns = ['id'];

    $optionalColumns = [
        'title',
        'title_tg',
        'title_ru',
        'title_en',
        'slug',
        'short_description',
        'short_description_tg',
        'short_description_ru',
        'short_description_en',
        'content',
        'content_tg',
        'content_ru',
        'content_en',
        'image',
        'status',
        'published_at',
        'created_at',
        'updated_at',
    ];

    foreach ($optionalColumns as $column) {
        if (annDetailColumnExists($pdo, 'announcements', $column)) {
            $columns[] = $column;
        }
    }

    $sql = "SELECT `" . implode('`, `', $columns) . "` FROM `announcements` WHERE `slug` = :slug";

    $params = [
        'slug' => $slug,
    ];

    if (annDetailColumnExists($pdo, 'announcements', 'status')) {
        $sql .= " AND (`status` = :published OR `status` = :active)";
        $params['published'] = 'published';
        $params['active'] = 'active';
    }

    $sql .= " LIMIT 1";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $announcement = $stmt->fetch();
    } catch (Throwable $e) {
        $announcement = false;
    }
}

if (!$announcement) {
    http_response_code(404);

    $pageTitle = annDetailText('announcement_not_found');

    require_once __DIR__ . '/../includes/header.php';
    ?>

    <style>
        .announcement-detail-v2 {
            background: #edf1f2;
            padding: 34px 0 46px;
        }

        .announcement-detail-card {
            background: #ffffff;
            border: 1px solid #d9dee7;
            border-radius: 14px;
            padding: 34px 36px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
        }

        .announcement-detail-label {
            display: inline-flex;
            padding: 8px 13px;
            border-radius: 999px;
            background: #e8dfcf;
            color: #765c32;
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 16px;
        }

        .announcement-detail-card h1 {
            margin: 0 0 14px;
            color: #24323a;
            font-size: clamp(34px, 4vw, 54px);
            line-height: 1.05;
            font-weight: 950;
        }

        .announcement-detail-card p {
            color: #4b5d67;
            font-size: 17px;
            line-height: 1.7;
        }

        .announcement-detail-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 22px;
            border-radius: 8px;
            background: #9a7a3f;
            color: #ffffff !important;
            text-decoration: none !important;
            font-weight: 900;
            margin-top: 14px;
        }
    </style>

    <main class="announcement-detail-v2">
        <div class="container">
            <section class="announcement-detail-card">
                <span class="announcement-detail-label">404</span>

                <h1><?= e(annDetailText('announcement_not_found')) ?></h1>

                <p><?= e(annDetailText('announcement_not_found_text')) ?></p>

                <a href="<?= appUrl('pages/announcements.php?lang=' . urlencode($currentLang)) ?>" class="announcement-detail-btn">
                    <?= e(annDetailText('back_to_announcements')) ?>
                </a>
            </section>
        </div>
    </main>

    <?php
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$title = annDetailValue($announcement, 'title');
$shortDescription = annDetailValue($announcement, 'short_description');
$content = annDetailValue($announcement, 'content');
$image = trim((string)($announcement['image'] ?? ''));
$publishedAt = annDetailDate($announcement['published_at'] ?? $announcement['created_at'] ?? '');

if ($title === '') {
    $title = annDetailText('announcement');
}

$pageTitle = $title;

require_once __DIR__ . '/../includes/header.php';
?>

<style>
.announcement-detail-v2 {
    background: #edf1f2;
    padding: 34px 0 46px;
}

.announcement-detail-hero {
    background:
        radial-gradient(circle at 85% 20%, rgba(154, 122, 63, 0.14), transparent 28%),
        linear-gradient(135deg, #f7f8f6 0%, #ffffff 100%);
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 34px 36px;
    margin-bottom: 20px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.announcement-detail-label {
    display: inline-flex;
    padding: 8px 13px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 13px;
    font-weight: 900;
    margin-bottom: 16px;
}

.announcement-detail-hero h1 {
    margin: 0 0 14px;
    color: #24323a;
    font-size: clamp(34px, 4vw, 54px);
    line-height: 1.05;
    font-weight: 950;
}

.announcement-detail-hero p {
    max-width: 850px;
    margin: 0;
    color: #4b5d67;
    font-size: 17px;
    line-height: 1.7;
}

.announcement-detail-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 300px;
    gap: 20px;
    align-items: start;
}

.announcement-detail-content-card,
.announcement-detail-sidebar {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
    overflow: hidden;
}

.announcement-detail-image {
    height: 300px;
    background: linear-gradient(135deg, #24323a, #9a7a3f);
    display: grid;
    place-items: center;
    color: #ffffff;
    font-size: 64px;
    font-weight: 950;
}

.announcement-detail-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.announcement-detail-content {
    padding: 34px 36px;
    color: #24323a;
    font-size: 17px;
    line-height: 1.85;
}

.announcement-detail-content h1,
.announcement-detail-content h2,
.announcement-detail-content h3 {
    color: #24323a;
    line-height: 1.25;
}

.announcement-detail-empty {
    color: #64748b;
    font-weight: 800;
}

.announcement-detail-sidebar {
    padding: 20px;
}

.announcement-detail-sidebar h2 {
    margin: 0 0 16px;
    color: #24323a;
    font-size: 20px;
    font-weight: 950;
}

.announcement-detail-info-list {
    display: grid;
    gap: 12px;
    margin-bottom: 20px;
}

.announcement-detail-info-list div {
    background: #f7f8f6;
    border: 1px solid #e5eaf2;
    border-radius: 10px;
    padding: 13px;
}

.announcement-detail-info-list span {
    display: block;
    color: #64748b;
    font-size: 12px;
    font-weight: 900;
    margin-bottom: 5px;
}

.announcement-detail-info-list strong {
    color: #24323a;
    font-weight: 950;
}

.announcement-detail-outline-btn {
    width: 100%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 0 18px;
    border-radius: 8px;
    text-decoration: none !important;
    font-size: 14px;
    font-weight: 900;
    text-transform: uppercase;
    border: 1px solid #9a7a3f;
    color: #765c32 !important;
    background: #ffffff;
}

@media (max-width: 900px) {
    .announcement-detail-layout {
        grid-template-columns: 1fr;
    }

    .announcement-detail-image {
        height: 260px;
    }
}

@media (max-width: 640px) {
    .announcement-detail-hero,
    .announcement-detail-content {
        padding: 24px;
    }

    .announcement-detail-image {
        height: 220px;
    }
}
</style>

<main class="announcement-detail-v2">
    <div class="container">
        <section class="announcement-detail-hero">
            <span class="announcement-detail-label">
                <?= e(annDetailText('announcements')) ?>
            </span>

            <h1><?= e($title) ?></h1>

            <?php if ($shortDescription !== ''): ?>
                <p><?= e($shortDescription) ?></p>
            <?php endif; ?>
        </section>

        <section class="announcement-detail-layout">
            <article class="announcement-detail-content-card">
                <div class="announcement-detail-image">
                    <?php if ($image !== ''): ?>
                        <img
                            src="<?= appUrl('assets/uploads/announcements/' . $image) ?>"
                            alt="<?= e($title) ?>"
                        >
                    <?php else: ?>
                        !
                    <?php endif; ?>
                </div>

                <div class="announcement-detail-content">
                    <?php if ($content !== ''): ?>
                        <?= annDetailRenderContent($content) ?>
                    <?php else: ?>
                        <div class="announcement-detail-empty">
                            <?= e(annDetailText('content_empty')) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </article>

            <aside class="announcement-detail-sidebar">
                <h2><?= e(annDetailText('announcement')) ?></h2>

                <div class="announcement-detail-info-list">
                    <div>
                        <span><?= e(annDetailText('published_at')) ?></span>
                        <strong><?= e($publishedAt !== '' ? $publishedAt : annDetailText('not_specified')) ?></strong>
                    </div>
                </div>

                <a href="<?= appUrl('pages/announcements.php?lang=' . urlencode($currentLang)) ?>" class="announcement-detail-outline-btn">
                    <?= e(annDetailText('back_to_announcements')) ?>
                </a>
            </aside>
        </section>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>