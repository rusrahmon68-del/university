<?php
// PUBLIC_ARTICLES_V2_STABLE

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/language.php';

$currentLang = currentLanguage();

if (!function_exists('articlesV2Text')) {
    function articlesV2Text(string $key): string
    {
        $lang = currentLanguage();

        $texts = [
            'title' => [
                'tg' => 'Мақолаҳо',
                'ru' => 'Статьи',
                'en' => 'Articles',
            ],
            'label' => [
                'tg' => 'Мақолаҳои илмӣ',
                'ru' => 'Научные статьи',
                'en' => 'Scientific articles',
            ],
            'description' => [
                'tg' => 'Мақолаҳо, таҳлилҳо ва маводҳои илмии институт.',
                'ru' => 'Статьи, аналитические материалы и научные публикации института.',
                'en' => 'Articles, analytical materials and scientific publications of the institute.',
            ],
            'read_more' => [
                'tg' => 'Муфассал',
                'ru' => 'Подробнее',
                'en' => 'Read more',
            ],
            'published_at' => [
                'tg' => 'Санаи нашр',
                'ru' => 'Дата публикации',
                'en' => 'Published at',
            ],
            'no_articles' => [
                'tg' => 'Мақолаҳо ҳоло илова нашудаанд.',
                'ru' => 'Статьи пока не добавлены.',
                'en' => 'No articles have been added yet.',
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

if (!function_exists('articlesV2TableExists')) {
    function articlesV2TableExists(PDO $pdo, string $table): bool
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

if (!function_exists('articlesV2ColumnExists')) {
    function articlesV2ColumnExists(PDO $pdo, string $table, string $column): bool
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

if (!function_exists('articlesV2Value')) {
    function articlesV2Value(array $row, string $field): string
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

if (!function_exists('articlesV2ShortText')) {
    function articlesV2ShortText(string $text, int $limit = 170): string
    {
        $text = trim(strip_tags($text));

        if ($text === '') {
            return '';
        }

        if (function_exists('mb_strlen') && function_exists('mb_substr')) {
            if (mb_strlen($text) > $limit) {
                return mb_substr($text, 0, $limit) . '...';
            }

            return $text;
        }

        if (strlen($text) > $limit) {
            return substr($text, 0, $limit) . '...';
        }

        return $text;
    }
}

if (!function_exists('articlesV2Date')) {
    function articlesV2Date(?string $value): string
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

$pageTitle = articlesV2Text('title');

$articles = [];

if (articlesV2TableExists($pdo, 'articles')) {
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
        if (articlesV2ColumnExists($pdo, 'articles', $column)) {
            $columns[] = $column;
        }
    }

    $where = [];
    $params = [];

    if (articlesV2ColumnExists($pdo, 'articles', 'status')) {
        $where[] = "`status` = :status";
        $params['status'] = 'published';
    }

    $sql = "SELECT `" . implode('`, `', $columns) . "` FROM `articles`";

    if (!empty($where)) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }

    if (articlesV2ColumnExists($pdo, 'articles', 'published_at')) {
        $sql .= " ORDER BY `published_at` DESC, `id` DESC";
    } else {
        $sql .= " ORDER BY `id` DESC";
    }

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $articles = $stmt->fetchAll();
    } catch (Throwable $e) {
        $articles = [];
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
.articles-v2 {
    background: #edf1f2;
    padding: 34px 0 46px;
}

.articles-v2-hero {
    background:
        radial-gradient(circle at 85% 20%, rgba(154, 122, 63, 0.14), transparent 28%),
        linear-gradient(135deg, #f7f8f6 0%, #ffffff 100%);
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 34px 36px;
    margin-bottom: 20px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.articles-v2-label {
    display: inline-flex;
    padding: 8px 13px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 13px;
    font-weight: 900;
    margin-bottom: 16px;
}

.articles-v2-hero h1 {
    margin: 0 0 14px;
    color: #24323a;
    font-size: clamp(34px, 4vw, 54px);
    line-height: 1.05;
    font-weight: 950;
}

.articles-v2-hero p {
    max-width: 820px;
    margin: 0;
    color: #4b5d67;
    font-size: 17px;
    line-height: 1.7;
}

.articles-v2-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.articles-v2-card {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.articles-v2-image {
    height: 180px;
    background: linear-gradient(135deg, #24323a, #9a7a3f);
    display: grid;
    place-items: center;
    color: #ffffff;
    font-size: 52px;
    font-weight: 950;
    text-decoration: none;
}

.articles-v2-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.articles-v2-body {
    padding: 20px;
}

.articles-v2-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    color: #64748b;
    font-size: 13px;
    font-weight: 800;
    margin-bottom: 12px;
}

.articles-v2-card h2 {
    margin: 0 0 12px;
    color: #24323a;
    font-size: 22px;
    line-height: 1.25;
    font-weight: 950;
}

.articles-v2-card h2 a {
    color: inherit;
    text-decoration: none;
}

.articles-v2-card p {
    min-height: 72px;
    margin: 0 0 18px;
    color: #4b5d67;
    line-height: 1.65;
}

.articles-v2-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 38px;
    padding: 0 18px;
    border-radius: 8px;
    background: #9a7a3f;
    color: #ffffff !important;
    text-decoration: none !important;
    font-weight: 900;
    text-transform: uppercase;
    font-size: 13px;
}

.articles-v2-empty {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 34px;
    color: #64748b;
    font-weight: 900;
    text-align: center;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

@media (max-width: 1000px) {
    .articles-v2-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 640px) {
    .articles-v2-hero {
        padding: 24px;
    }

    .articles-v2-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<main class="articles-v2">
    <div class="container">
        <section class="articles-v2-hero">
            <span class="articles-v2-label">
                <?= e(articlesV2Text('label')) ?>
            </span>

            <h1><?= e(articlesV2Text('title')) ?></h1>

            <p><?= e(articlesV2Text('description')) ?></p>
        </section>

        <?php if (empty($articles)): ?>
            <section class="articles-v2-empty">
                <?= e(articlesV2Text('no_articles')) ?>
            </section>
        <?php else: ?>
            <section class="articles-v2-grid">
                <?php foreach ($articles as $item): ?>
                    <?php
                    $title = articlesV2Value($item, 'title');

                    if ($title === '') {
                        $title = articlesV2Text('not_specified');
                    }

                    $shortDescription = articlesV2Value($item, 'short_description');

                    if ($shortDescription === '') {
                        $shortDescription = articlesV2ShortText(articlesV2Value($item, 'content'));
                    } else {
                        $shortDescription = articlesV2ShortText($shortDescription);
                    }

                    $slug = trim((string)($item['slug'] ?? ''));
                    $detailsUrl = $slug !== ''
                        ? appUrl('pages/article-details.php?slug=' . urlencode($slug) . '&lang=' . urlencode($currentLang))
                        : '#';

                    $image = trim((string)($item['image'] ?? ''));
                    $publishedAt = articlesV2Date($item['published_at'] ?? $item['created_at'] ?? '');
                    ?>

                    <article class="articles-v2-card">
                        <a href="<?= e($detailsUrl) ?>" class="articles-v2-image">
                            <?php if ($image !== ''): ?>
                                <img
                                    src="<?= appUrl('assets/uploads/articles/' . $image) ?>"
                                    alt="<?= e($title) ?>"
                                >
                            <?php else: ?>
                                A
                            <?php endif; ?>
                        </a>

                        <div class="articles-v2-body">
                            <div class="articles-v2-meta">
                                <?php if ($publishedAt !== ''): ?>
                                    <span><?= e($publishedAt) ?></span>
                                <?php endif; ?>
                            </div>

                            <h2>
                                <a href="<?= e($detailsUrl) ?>">
                                    <?= e($title) ?>
                                </a>
                            </h2>

                            <?php if ($shortDescription !== ''): ?>
                                <p><?= e($shortDescription) ?></p>
                            <?php endif; ?>

                            <a href="<?= e($detailsUrl) ?>" class="articles-v2-btn">
                                <?= e(articlesV2Text('read_more')) ?>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>