<?php
// PUBLIC_ARTICLE_DETAILS_V2_STABLE

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/language.php';

$currentLang = currentLanguage();

if (!function_exists('articleDetailText')) {
    function articleDetailText(string $key): string
    {
        $lang = currentLanguage();

        $texts = [
            'articles' => [
                'tg' => 'Мақолаҳо',
                'ru' => 'Статьи',
                'en' => 'Articles',
            ],
            'article' => [
                'tg' => 'Мақола',
                'ru' => 'Статья',
                'en' => 'Article',
            ],
            'article_not_found' => [
                'tg' => 'Мақола ёфт нашуд',
                'ru' => 'Статья не найдена',
                'en' => 'Article not found',
            ],
            'article_not_found_text' => [
                'tg' => 'Мақолаи дархостшуда вуҷуд надорад ё нашр нашудааст.',
                'ru' => 'Запрошенная статья не существует или не опубликована.',
                'en' => 'The requested article does not exist or is not published.',
            ],
            'back_to_articles' => [
                'tg' => 'Ҳамаи мақолаҳо',
                'ru' => 'Все статьи',
                'en' => 'All articles',
            ],
            'published_at' => [
                'tg' => 'Санаи нашр',
                'ru' => 'Дата публикации',
                'en' => 'Published at',
            ],
            'content_empty' => [
                'tg' => 'Матни мақола ҳоло илова нашудааст.',
                'ru' => 'Текст статьи пока не добавлен.',
                'en' => 'Article content has not been added yet.',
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

if (!function_exists('articleDetailTableExists')) {
    function articleDetailTableExists(PDO $pdo, string $table): bool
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

if (!function_exists('articleDetailColumnExists')) {
    function articleDetailColumnExists(PDO $pdo, string $table, string $column): bool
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

if (!function_exists('articleDetailValue')) {
    function articleDetailValue(array $row, string $field): string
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

if (!function_exists('articleDetailRenderContent')) {
    function articleDetailRenderContent(string $content): string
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

if (!function_exists('articleDetailDate')) {
    function articleDetailDate(?string $value): string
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

$article = false;

if ($slug !== '' && articleDetailTableExists($pdo, 'articles') && articleDetailColumnExists($pdo, 'articles', 'slug')) {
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
        if (articleDetailColumnExists($pdo, 'articles', $column)) {
            $columns[] = $column;
        }
    }

    $sql = "SELECT `" . implode('`, `', $columns) . "` FROM `articles` WHERE `slug` = :slug";

    $params = [
        'slug' => $slug,
    ];

    if (articleDetailColumnExists($pdo, 'articles', 'status')) {
        $sql .= " AND `status` = :status";
        $params['status'] = 'published';
    }

    $sql .= " LIMIT 1";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $article = $stmt->fetch();
    } catch (Throwable $e) {
        $article = false;
    }
}

if (!$article) {
    http_response_code(404);

    $pageTitle = articleDetailText('article_not_found');

    require_once __DIR__ . '/../includes/header.php';
    ?>

    <style>
        .article-detail-v2 {
            background: #edf1f2;
            padding: 34px 0 46px;
        }

        .article-detail-card {
            background: #ffffff;
            border: 1px solid #d9dee7;
            border-radius: 14px;
            padding: 34px 36px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
        }

        .article-detail-label {
            display: inline-flex;
            padding: 8px 13px;
            border-radius: 999px;
            background: #e8dfcf;
            color: #765c32;
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 16px;
        }

        .article-detail-card h1 {
            margin: 0 0 14px;
            color: #24323a;
            font-size: clamp(34px, 4vw, 54px);
            line-height: 1.05;
            font-weight: 950;
        }

        .article-detail-card p {
            color: #4b5d67;
            font-size: 17px;
            line-height: 1.7;
        }

        .article-detail-btn {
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

    <main class="article-detail-v2">
        <div class="container">
            <section class="article-detail-card">
                <span class="article-detail-label">404</span>

                <h1><?= e(articleDetailText('article_not_found')) ?></h1>

                <p><?= e(articleDetailText('article_not_found_text')) ?></p>

                <a href="<?= appUrl('pages/articles.php?lang=' . urlencode($currentLang)) ?>" class="article-detail-btn">
                    <?= e(articleDetailText('back_to_articles')) ?>
                </a>
            </section>
        </div>
    </main>

    <?php
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$title = articleDetailValue($article, 'title');
$shortDescription = articleDetailValue($article, 'short_description');
$content = articleDetailValue($article, 'content');
$image = trim((string)($article['image'] ?? ''));
$publishedAt = articleDetailDate($article['published_at'] ?? $article['created_at'] ?? '');

if ($title === '') {
    $title = articleDetailText('article');
}

$pageTitle = $title;

require_once __DIR__ . '/../includes/header.php';
?>

<style>
.article-detail-v2 {
    background: #edf1f2;
    padding: 34px 0 46px;
}

.article-detail-hero {
    background:
        radial-gradient(circle at 85% 20%, rgba(154, 122, 63, 0.14), transparent 28%),
        linear-gradient(135deg, #f7f8f6 0%, #ffffff 100%);
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 34px 36px;
    margin-bottom: 20px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.article-detail-label {
    display: inline-flex;
    padding: 8px 13px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 13px;
    font-weight: 900;
    margin-bottom: 16px;
}

.article-detail-hero h1 {
    margin: 0 0 14px;
    color: #24323a;
    font-size: clamp(34px, 4vw, 54px);
    line-height: 1.05;
    font-weight: 950;
}

.article-detail-hero p {
    max-width: 850px;
    margin: 0;
    color: #4b5d67;
    font-size: 17px;
    line-height: 1.7;
}

.article-detail-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 300px;
    gap: 20px;
    align-items: start;
}

.article-detail-content-card,
.article-detail-sidebar {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
    overflow: hidden;
}

.article-detail-image {
    height: 360px;
    background: linear-gradient(135deg, #24323a, #9a7a3f);
    display: grid;
    place-items: center;
    color: #ffffff;
    font-size: 64px;
    font-weight: 950;
}

.article-detail-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.article-detail-content {
    padding: 34px 36px;
    color: #24323a;
    font-size: 17px;
    line-height: 1.85;
}

.article-detail-content h1,
.article-detail-content h2,
.article-detail-content h3 {
    color: #24323a;
    line-height: 1.25;
}

.article-detail-empty {
    color: #64748b;
    font-weight: 800;
}

.article-detail-sidebar {
    padding: 20px;
}

.article-detail-sidebar h2 {
    margin: 0 0 16px;
    color: #24323a;
    font-size: 20px;
    font-weight: 950;
}

.article-detail-info-list {
    display: grid;
    gap: 12px;
    margin-bottom: 20px;
}

.article-detail-info-list div {
    background: #f7f8f6;
    border: 1px solid #e5eaf2;
    border-radius: 10px;
    padding: 13px;
}

.article-detail-info-list span {
    display: block;
    color: #64748b;
    font-size: 12px;
    font-weight: 900;
    margin-bottom: 5px;
}

.article-detail-info-list strong {
    color: #24323a;
    font-weight: 950;
}

.article-detail-outline-btn {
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
    .article-detail-layout {
        grid-template-columns: 1fr;
    }

    .article-detail-image {
        height: 280px;
    }
}

@media (max-width: 640px) {
    .article-detail-hero,
    .article-detail-content {
        padding: 24px;
    }

    .article-detail-image {
        height: 220px;
    }
}
</style>

<main class="article-detail-v2">
    <div class="container">
        <section class="article-detail-hero">
            <span class="article-detail-label">
                <?= e(articleDetailText('articles')) ?>
            </span>

            <h1><?= e($title) ?></h1>

            <?php if ($shortDescription !== ''): ?>
                <p><?= e($shortDescription) ?></p>
            <?php endif; ?>
        </section>

        <section class="article-detail-layout">
            <article class="article-detail-content-card">
                <div class="article-detail-image">
                    <?php if ($image !== ''): ?>
                        <img
                            src="<?= appUrl('assets/uploads/articles/' . $image) ?>"
                            alt="<?= e($title) ?>"
                        >
                    <?php else: ?>
                        A
                    <?php endif; ?>
                </div>

                <div class="article-detail-content">
                    <?php if ($content !== ''): ?>
                        <?= articleDetailRenderContent($content) ?>
                    <?php else: ?>
                        <div class="article-detail-empty">
                            <?= e(articleDetailText('content_empty')) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </article>

            <aside class="article-detail-sidebar">
                <h2><?= e(articleDetailText('article')) ?></h2>

                <div class="article-detail-info-list">
                    <div>
                        <span><?= e(articleDetailText('published_at')) ?></span>
                        <strong><?= e($publishedAt !== '' ? $publishedAt : articleDetailText('not_specified')) ?></strong>
                    </div>
                </div>

                <a href="<?= appUrl('pages/articles.php?lang=' . urlencode($currentLang)) ?>" class="article-detail-outline-btn">
                    <?= e(articleDetailText('back_to_articles')) ?>
                </a>
            </aside>
        </section>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>