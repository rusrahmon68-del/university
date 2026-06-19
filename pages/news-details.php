<?php
// PUBLIC_NEWS_DETAILS_V2_STABLE

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/language.php';

$currentLang = function_exists('currentLanguage') ? currentLanguage() : 'ru';

if (!function_exists('newsDetailText')) {
    function newsDetailText(string $key): string
    {
        $lang = function_exists('currentLanguage') ? currentLanguage() : 'ru';

        $texts = [
            'news' => [
                'tg' => 'Хабарҳо',
                'ru' => 'Новости',
                'en' => 'News',
            ],
            'news_not_found' => [
                'tg' => 'Хабар ёфт нашуд',
                'ru' => 'Новость не найдена',
                'en' => 'News not found',
            ],
            'news_not_found_text' => [
                'tg' => 'Хабари дархостшуда вуҷуд надорад ё нашр нашудааст.',
                'ru' => 'Запрошенная новость не существует или не опубликована.',
                'en' => 'The requested news item does not exist or is not published.',
            ],
            'back_to_news' => [
                'tg' => 'Ҳамаи хабарҳо',
                'ru' => 'Все новости',
                'en' => 'All news',
            ],
            'published_at' => [
                'tg' => 'Санаи нашр',
                'ru' => 'Дата публикации',
                'en' => 'Published at',
            ],
            'views' => [
                'tg' => 'Дидан',
                'ru' => 'Просмотры',
                'en' => 'Views',
            ],
            'content_empty' => [
                'tg' => 'Матни хабар ҳоло илова нашудааст.',
                'ru' => 'Текст новости пока не добавлен.',
                'en' => 'News content has not been added yet.',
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

if (!function_exists('newsDetailTableExists')) {
    function newsDetailTableExists(PDO $pdo, string $table): bool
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

if (!function_exists('newsDetailColumnExists')) {
    function newsDetailColumnExists(PDO $pdo, string $table, string $column): bool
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

if (!function_exists('newsDetailValue')) {
    function newsDetailValue(array $row, string $field): string
    {
        $lang = function_exists('currentLanguage') ? currentLanguage() : 'ru';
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

if (!function_exists('newsDetailRenderContent')) {
    function newsDetailRenderContent(string $content): string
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

if (!function_exists('newsDetailDate')) {
    function newsDetailDate(?string $value): string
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

$newsItem = false;

if ($slug !== '' && newsDetailTableExists($pdo, 'news') && newsDetailColumnExists($pdo, 'news', 'slug')) {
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
        'views',
        'status',
        'published_at',
        'created_at',
        'updated_at',
    ];

    foreach ($optionalColumns as $column) {
        if (newsDetailColumnExists($pdo, 'news', $column)) {
            $columns[] = $column;
        }
    }

    $sql = "SELECT `" . implode('`, `', $columns) . "` FROM `news` WHERE `slug` = :slug";
    $params = [
        'slug' => $slug,
    ];

    if (newsDetailColumnExists($pdo, 'news', 'status')) {
        $sql .= " AND `status` = :status";
        $params['status'] = 'published';
    }

    $sql .= " LIMIT 1";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $newsItem = $stmt->fetch();
    } catch (Throwable $e) {
        $newsItem = false;
    }
}

if ($newsItem && newsDetailColumnExists($pdo, 'news', 'views')) {
    try {
        $updateStmt = $pdo->prepare("UPDATE `news` SET `views` = COALESCE(`views`, 0) + 1 WHERE `id` = :id");
        $updateStmt->execute([
            'id' => $newsItem['id'],
        ]);

        $newsItem['views'] = (int)($newsItem['views'] ?? 0) + 1;
    } catch (Throwable $e) {
        // ignore view update errors
    }
}

if (!$newsItem) {
    http_response_code(404);

    $pageTitle = newsDetailText('news_not_found');

    require_once __DIR__ . '/../includes/header.php';
    ?>

    <style>
        .news-detail-v2 {
            background: #edf1f2;
            padding: 34px 0 46px;
        }

        .news-detail-card {
            background: #ffffff;
            border: 1px solid #d9dee7;
            border-radius: 14px;
            padding: 34px 36px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
        }

        .news-detail-label {
            display: inline-flex;
            padding: 8px 13px;
            border-radius: 999px;
            background: #e8dfcf;
            color: #765c32;
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 16px;
        }

        .news-detail-card h1 {
            margin: 0 0 14px;
            color: #24323a;
            font-size: clamp(34px, 4vw, 54px);
            line-height: 1.05;
            font-weight: 950;
        }

        .news-detail-card p {
            color: #4b5d67;
            font-size: 17px;
            line-height: 1.7;
        }

        .news-detail-btn {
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

    <main class="news-detail-v2">
        <div class="container">
            <section class="news-detail-card">
                <span class="news-detail-label">404</span>

                <h1><?= e(newsDetailText('news_not_found')) ?></h1>

                <p><?= e(newsDetailText('news_not_found_text')) ?></p>

                <a href="<?= appUrl('pages/news.php?lang=' . urlencode($currentLang)) ?>" class="news-detail-btn">
                    <?= e(newsDetailText('back_to_news')) ?>
                </a>
            </section>
        </div>
    </main>

    <?php
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$title = newsDetailValue($newsItem, 'title');
$shortDescription = newsDetailValue($newsItem, 'short_description');
$content = newsDetailValue($newsItem, 'content');
$image = trim((string)($newsItem['image'] ?? ''));
$views = (int)($newsItem['views'] ?? 0);
$publishedAt = newsDetailDate($newsItem['published_at'] ?? '');

if ($title === '') {
    $title = newsDetailText('news');
}

$pageTitle = $title;

require_once __DIR__ . '/../includes/header.php';
?>

<style>
.news-detail-v2 {
    background: #edf1f2;
    padding: 34px 0 46px;
}

.news-detail-hero {
    background:
        radial-gradient(circle at 85% 20%, rgba(154, 122, 63, 0.14), transparent 28%),
        linear-gradient(135deg, #f7f8f6 0%, #ffffff 100%);
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 34px 36px;
    margin-bottom: 20px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.news-detail-label {
    display: inline-flex;
    padding: 8px 13px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 13px;
    font-weight: 900;
    margin-bottom: 16px;
}

.news-detail-hero h1 {
    margin: 0 0 14px;
    color: #24323a;
    font-size: clamp(34px, 4vw, 54px);
    line-height: 1.05;
    font-weight: 950;
}

.news-detail-hero p {
    max-width: 850px;
    margin: 0;
    color: #4b5d67;
    font-size: 17px;
    line-height: 1.7;
}

.news-detail-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 18px;
}

.news-detail-meta span {
    display: inline-flex;
    align-items: center;
    min-height: 32px;
    padding: 0 12px;
    border-radius: 999px;
    background: #ffffff;
    border: 1px solid #d9dee7;
    color: #64748b;
    font-size: 13px;
    font-weight: 900;
}

.news-detail-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 300px;
    gap: 20px;
    align-items: start;
}

.news-detail-content-card,
.news-detail-sidebar {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
    overflow: hidden;
}

.news-detail-image {
    height: 360px;
    background: linear-gradient(135deg, #24323a, #9a7a3f);
    display: grid;
    place-items: center;
    color: #ffffff;
    font-size: 64px;
    font-weight: 950;
}

.news-detail-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.news-detail-content {
    padding: 34px 36px;
    color: #24323a;
    font-size: 17px;
    line-height: 1.85;
}

.news-detail-content h1,
.news-detail-content h2,
.news-detail-content h3 {
    color: #24323a;
    line-height: 1.25;
}

.news-detail-empty {
    color: #64748b;
    font-weight: 800;
}

.news-detail-sidebar {
    padding: 20px;
}

.news-detail-sidebar h2 {
    margin: 0 0 16px;
    color: #24323a;
    font-size: 20px;
    font-weight: 950;
}

.news-detail-info-list {
    display: grid;
    gap: 12px;
    margin-bottom: 20px;
}

.news-detail-info-list div {
    background: #f7f8f6;
    border: 1px solid #e5eaf2;
    border-radius: 10px;
    padding: 13px;
}

.news-detail-info-list span {
    display: block;
    color: #64748b;
    font-size: 12px;
    font-weight: 900;
    margin-bottom: 5px;
}

.news-detail-info-list strong {
    color: #24323a;
    font-weight: 950;
}

.news-detail-outline-btn {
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
    .news-detail-layout {
        grid-template-columns: 1fr;
    }

    .news-detail-image {
        height: 280px;
    }
}

@media (max-width: 640px) {
    .news-detail-hero,
    .news-detail-content {
        padding: 24px;
    }

    .news-detail-image {
        height: 220px;
    }
}
</style>

<main class="news-detail-v2">
    <div class="container">
        <section class="news-detail-hero">
            <span class="news-detail-label">
                <?= e(newsDetailText('news')) ?>
            </span>

            <h1><?= e($title) ?></h1>

            <?php if ($shortDescription !== ''): ?>
                <p><?= e($shortDescription) ?></p>
            <?php endif; ?>
        </section>

        <section class="news-detail-layout">
            <article class="news-detail-content-card">
                <div class="news-detail-image">
                    <?php if ($image !== ''): ?>
                        <img
                            src="<?= appUrl('assets/uploads/news/' . $image) ?>"
                            alt="<?= e($title) ?>"
                        >
                    <?php else: ?>
                        N
                    <?php endif; ?>
                </div>

                <div class="news-detail-content">
                    <?php if ($content !== ''): ?>
                        <?= newsDetailRenderContent($content) ?>
                    <?php else: ?>
                        <div class="news-detail-empty">
                            <?= e(newsDetailText('content_empty')) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </article>

            <aside class="news-detail-sidebar">
                <h2><?= e(newsDetailText('news')) ?></h2>

                <div class="news-detail-info-list">
                    <div>
                        <span><?= e(newsDetailText('published_at')) ?></span>
                        <strong><?= e($publishedAt !== '' ? $publishedAt : newsDetailText('not_specified')) ?></strong>
                    </div>

                    <div>
                        <span><?= e(newsDetailText('views')) ?></span>
                        <strong><?= (int)$views ?></strong>
                    </div>
                </div>

                <a href="<?= appUrl('pages/news.php?lang=' . urlencode($currentLang)) ?>" class="news-detail-outline-btn">
                    <?= e(newsDetailText('back_to_news')) ?>
                </a>
            </aside>
        </section>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>