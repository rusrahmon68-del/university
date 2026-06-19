<?php
// PUBLIC_SEARCH_V2_STABLE

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/language.php';

$currentLang = currentLanguage();

if (!function_exists('searchV2Text')) {
    function searchV2Text(string $key): string
    {
        $lang = currentLanguage();

        $texts = [
            'title' => [
                'tg' => 'Ҷустуҷӯ',
                'ru' => 'Поиск',
                'en' => 'Search',
            ],
            'label' => [
                'tg' => 'Ҷустуҷӯ дар сомона',
                'ru' => 'Поиск по сайту',
                'en' => 'Site search',
            ],
            'description' => [
                'tg' => 'Хабарҳо, мақолаҳо, эълонҳо, ҳуҷҷатҳо ва ихтисосҳоро ҷустуҷӯ кунед.',
                'ru' => 'Ищите новости, статьи, объявления, документы и специальности института.',
                'en' => 'Search news, articles, announcements, documents and institute specialties.',
            ],
            'placeholder' => [
                'tg' => 'Калимаи ҷустуҷӯ...',
                'ru' => 'Введите текст для поиска...',
                'en' => 'Enter search text...',
            ],
            'find' => [
                'tg' => 'Ҷустуҷӯ',
                'ru' => 'Найти',
                'en' => 'Search',
            ],
            'results' => [
                'tg' => 'Натиҷаҳо',
                'ru' => 'Результаты',
                'en' => 'Results',
            ],
            'no_results' => [
                'tg' => 'Аз рӯи дархости шумо натиҷа ёфт нашуд.',
                'ru' => 'По вашему запросу ничего не найдено.',
                'en' => 'No results were found for your query.',
            ],
            'enter_query' => [
                'tg' => 'Барои ҷустуҷӯ калимаро ворид кунед.',
                'ru' => 'Введите текст, чтобы выполнить поиск.',
                'en' => 'Enter a query to start searching.',
            ],
            'news' => [
                'tg' => 'Хабар',
                'ru' => 'Новость',
                'en' => 'News',
            ],
            'article' => [
                'tg' => 'Мақола',
                'ru' => 'Статья',
                'en' => 'Article',
            ],
            'announcement' => [
                'tg' => 'Эълон',
                'ru' => 'Объявление',
                'en' => 'Announcement',
            ],
            'document' => [
                'tg' => 'Ҳуҷҷат',
                'ru' => 'Документ',
                'en' => 'Document',
            ],
            'specialty' => [
                'tg' => 'Ихтисос',
                'ru' => 'Специальность',
                'en' => 'Specialty',
            ],
            'open' => [
                'tg' => 'Кушодан',
                'ru' => 'Открыть',
                'en' => 'Open',
            ],
        ];

        return $texts[$key][$lang] ?? $texts[$key]['ru'] ?? $key;
    }
}

if (!function_exists('searchV2TableExists')) {
    function searchV2TableExists(PDO $pdo, string $table): bool
    {
        try {
            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM INFORMATION_SCHEMA.TABLES
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = :table_name
            ");

            $stmt->execute(['table_name' => $table]);

            return (int)$stmt->fetchColumn() > 0;
        } catch (Throwable $e) {
            return false;
        }
    }
}

if (!function_exists('searchV2ColumnExists')) {
    function searchV2ColumnExists(PDO $pdo, string $table, string $column): bool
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

if (!function_exists('searchV2Value')) {
    function searchV2Value(array $row, string $field): string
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

if (!function_exists('searchV2ShortText')) {
    function searchV2ShortText(string $text, int $limit = 180): string
    {
        $text = trim(strip_tags($text));

        if ($text === '') {
            return '';
        }

        if (function_exists('mb_strlen') && function_exists('mb_substr')) {
            return mb_strlen($text) > $limit
                ? mb_substr($text, 0, $limit) . '...'
                : $text;
        }

        return strlen($text) > $limit
            ? substr($text, 0, $limit) . '...'
            : $text;
    }
}

if (!function_exists('searchV2Fetch')) {
    function searchV2Fetch(PDO $pdo, string $table, array $searchColumns, array $selectColumns, string $type, string $urlPattern, string $query): array
    {
        if (!searchV2TableExists($pdo, $table)) {
            return [];
        }

        $existingSelectColumns = [];
        foreach ($selectColumns as $column) {
            if (searchV2ColumnExists($pdo, $table, $column)) {
                $existingSelectColumns[] = $column;
            }
        }

        if (empty($existingSelectColumns)) {
            return [];
        }

        if (!in_array('id', $existingSelectColumns, true) && searchV2ColumnExists($pdo, $table, 'id')) {
            array_unshift($existingSelectColumns, 'id');
        }

        $existingSearchColumns = [];
        foreach ($searchColumns as $column) {
            if (searchV2ColumnExists($pdo, $table, $column)) {
                $existingSearchColumns[] = $column;
            }
        }

        if (empty($existingSearchColumns)) {
            return [];
        }

        $where = [];
        foreach ($existingSearchColumns as $column) {
            $where[] = "`{$column}` LIKE :q";
        }

        $statusSql = '';
        if (searchV2ColumnExists($pdo, $table, 'status')) {
            $statusSql = " AND (`status` = 'published' OR `status` = 'active')";
        }

        $orderSql = searchV2ColumnExists($pdo, $table, 'published_at')
            ? " ORDER BY `published_at` DESC, `id` DESC"
            : " ORDER BY `id` DESC";

        $sql = "SELECT `" . implode('`, `', $existingSelectColumns) . "` FROM `{$table}` WHERE (" . implode(' OR ', $where) . ") {$statusSql} {$orderSql} LIMIT 20";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'q' => '%' . $query . '%',
            ]);

            $items = $stmt->fetchAll();
        } catch (Throwable $e) {
            return [];
        }

        $results = [];

        foreach ($items as $item) {
            $title = searchV2Value($item, 'title');

            if ($title === '') {
                continue;
            }

            $description = searchV2Value($item, 'short_description');
            if ($description === '') {
                $description = searchV2Value($item, 'description');
            }
            if ($description === '') {
                $description = searchV2Value($item, 'content');
            }

            $slug = trim((string)($item['slug'] ?? ''));
            $url = '#';

            if ($slug !== '') {
                $url = appUrl(str_replace('{slug}', urlencode($slug), $urlPattern));
            }

            $results[] = [
                'type' => $type,
                'title' => $title,
                'description' => searchV2ShortText($description),
                'url' => $url,
            ];
        }

        return $results;
    }
}

$pageTitle = searchV2Text('title');

$q = trim((string)($_GET['q'] ?? ''));
$results = [];

if ($q !== '') {
    $baseSearchColumns = [
        'title',
        'title_tg',
        'title_ru',
        'title_en',
        'short_description',
        'short_description_tg',
        'short_description_ru',
        'short_description_en',
        'description',
        'description_tg',
        'description_ru',
        'description_en',
        'content',
        'content_tg',
        'content_ru',
        'content_en',
        'code',
    ];

    $results = array_merge(
        $results,
        searchV2Fetch(
            $pdo,
            'news',
            $baseSearchColumns,
            ['id', 'title', 'title_tg', 'title_ru', 'title_en', 'slug', 'short_description', 'short_description_tg', 'short_description_ru', 'short_description_en', 'content', 'content_tg', 'content_ru', 'content_en', 'status', 'published_at'],
            searchV2Text('news'),
            'pages/news-details.php?slug={slug}&lang=' . urlencode($currentLang),
            $q
        )
    );

    $results = array_merge(
        $results,
        searchV2Fetch(
            $pdo,
            'articles',
            $baseSearchColumns,
            ['id', 'title', 'title_tg', 'title_ru', 'title_en', 'slug', 'short_description', 'short_description_tg', 'short_description_ru', 'short_description_en', 'content', 'content_tg', 'content_ru', 'content_en', 'status', 'published_at'],
            searchV2Text('article'),
            'pages/article-details.php?slug={slug}&lang=' . urlencode($currentLang),
            $q
        )
    );

    $results = array_merge(
        $results,
        searchV2Fetch(
            $pdo,
            'announcements',
            $baseSearchColumns,
            ['id', 'title', 'title_tg', 'title_ru', 'title_en', 'slug', 'short_description', 'short_description_tg', 'short_description_ru', 'short_description_en', 'content', 'content_tg', 'content_ru', 'content_en', 'status', 'published_at'],
            searchV2Text('announcement'),
            'pages/announcement-details.php?slug={slug}&lang=' . urlencode($currentLang),
            $q
        )
    );

    $results = array_merge(
        $results,
        searchV2Fetch(
            $pdo,
            'specialties',
            $baseSearchColumns,
            ['id', 'title', 'title_tg', 'title_ru', 'title_en', 'slug', 'code', 'description', 'description_tg', 'description_ru', 'description_en', 'status'],
            searchV2Text('specialty'),
            'pages/specialty-details.php?slug={slug}&lang=' . urlencode($currentLang),
            $q
        )
    );

    $results = array_merge(
        $results,
        searchV2Fetch(
            $pdo,
            'documents',
            $baseSearchColumns,
            ['id', 'title', 'title_tg', 'title_ru', 'title_en', 'description', 'description_tg', 'description_ru', 'description_en', 'status', 'published_at'],
            searchV2Text('document'),
            'pages/documents.php?lang=' . urlencode($currentLang),
            $q
        )
    );
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
.search-v2 {
    background: #edf1f2;
    padding: 34px 0 46px;
}

.search-v2-hero {
    background:
        radial-gradient(circle at 85% 20%, rgba(154, 122, 63, 0.14), transparent 28%),
        linear-gradient(135deg, #f7f8f6 0%, #ffffff 100%);
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 34px 36px;
    margin-bottom: 20px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.search-v2-label {
    display: inline-flex;
    padding: 8px 13px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 13px;
    font-weight: 900;
    margin-bottom: 16px;
}

.search-v2-hero h1 {
    margin: 0 0 14px;
    color: #24323a;
    font-size: clamp(34px, 4vw, 54px);
    line-height: 1.05;
    font-weight: 950;
}

.search-v2-hero p {
    max-width: 820px;
    margin: 0;
    color: #4b5d67;
    font-size: 17px;
    line-height: 1.7;
}

.search-v2-form-card {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 18px;
    margin-bottom: 20px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.search-v2-form {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 12px;
}

.search-v2-form input {
    width: 100%;
    height: 46px;
    border: 1px solid #d9dee7;
    border-radius: 9px;
    padding: 0 14px;
    color: #24323a;
    font: inherit;
    font-weight: 800;
}

.search-v2-form button {
    height: 46px;
    border: 0;
    border-radius: 9px;
    background: #9a7a3f;
    color: #ffffff;
    padding: 0 24px;
    font-weight: 950;
    text-transform: uppercase;
    cursor: pointer;
}

.search-v2-results-title {
    margin: 0 0 16px;
    color: #24323a;
    font-size: 24px;
    font-weight: 950;
}

.search-v2-list {
    display: grid;
    gap: 14px;
}

.search-v2-item {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.search-v2-type {
    display: inline-flex;
    padding: 7px 11px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 12px;
    font-weight: 900;
    margin-bottom: 12px;
}

.search-v2-item h2 {
    margin: 0 0 10px;
    color: #24323a;
    font-size: 22px;
    line-height: 1.25;
    font-weight: 950;
}

.search-v2-item p {
    margin: 0 0 14px;
    color: #4b5d67;
    line-height: 1.65;
}

.search-v2-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 36px;
    padding: 0 16px;
    border-radius: 8px;
    background: #9a7a3f;
    color: #ffffff !important;
    text-decoration: none !important;
    font-weight: 900;
    text-transform: uppercase;
    font-size: 13px;
}

.search-v2-empty {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 34px;
    color: #64748b;
    font-weight: 900;
    text-align: center;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

@media (max-width: 640px) {
    .search-v2-hero {
        padding: 24px;
    }

    .search-v2-form {
        grid-template-columns: 1fr;
    }

    .search-v2-form button {
        width: 100%;
    }
}
</style>

<main class="search-v2">
    <div class="container">
        <section class="search-v2-hero">
            <span class="search-v2-label">
                <?= e(searchV2Text('label')) ?>
            </span>

            <h1><?= e(searchV2Text('title')) ?></h1>

            <p><?= e(searchV2Text('description')) ?></p>
        </section>

        <section class="search-v2-form-card">
            <form method="get" action="<?= e(appUrl('pages/search.php')) ?>" class="search-v2-form">
                <input type="hidden" name="lang" value="<?= e($currentLang) ?>">

                <input
                    type="text"
                    name="q"
                    value="<?= e($q) ?>"
                    placeholder="<?= e(searchV2Text('placeholder')) ?>"
                >

                <button type="submit">
                    <?= e(searchV2Text('find')) ?>
                </button>
            </form>
        </section>

        <?php if ($q === ''): ?>
            <section class="search-v2-empty">
                <?= e(searchV2Text('enter_query')) ?>
            </section>
        <?php elseif (empty($results)): ?>
            <section class="search-v2-empty">
                <?= e(searchV2Text('no_results')) ?>
            </section>
        <?php else: ?>
            <h2 class="search-v2-results-title">
                <?= e(searchV2Text('results')) ?>: <?= count($results) ?>
            </h2>

            <section class="search-v2-list">
                <?php foreach ($results as $item): ?>
                    <article class="search-v2-item">
                        <span class="search-v2-type">
                            <?= e($item['type']) ?>
                        </span>

                        <h2><?= e($item['title']) ?></h2>

                        <?php if ($item['description'] !== ''): ?>
                            <p><?= e($item['description']) ?></p>
                        <?php endif; ?>

                        <a href="<?= e($item['url']) ?>" class="search-v2-btn">
                            <?= e(searchV2Text('open')) ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>