<?php
// PUBLIC_DYNAMIC_PAGE_FROM_DATABASE_V1

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/language.php';

$currentLang = currentLanguage();

if (!function_exists('publicPageTableExists')) {
    function publicPageTableExists(PDO $pdo, string $table): bool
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

if (!function_exists('publicPageColumnExists')) {
    function publicPageColumnExists(PDO $pdo, string $table, string $column): bool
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

if (!function_exists('publicPageValue')) {
    function publicPageValue(array $row, string $field, string $lang): string
    {
        $localized = $field . '_' . $lang;

        foreach ([$localized, $field . '_tg', $field . '_ru', $field . '_en', $field] as $column) {
            if (isset($row[$column]) && trim((string)$row[$column]) !== '') {
                return trim((string)$row[$column]);
            }
        }

        return '';
    }
}

if (!function_exists('publicPageShort')) {
    function publicPageShort(string $text, int $limit = 220): string
    {
        $text = trim(strip_tags($text));

        if ($text === '') {
            return '';
        }

        if (function_exists('mb_strlen') && function_exists('mb_substr')) {
            return mb_strlen($text) > $limit ? mb_substr($text, 0, $limit) . '...' : $text;
        }

        return strlen($text) > $limit ? substr($text, 0, $limit) . '...' : $text;
    }
}

if (!function_exists('publicPageImageUrl')) {
    function publicPageImageUrl(?string $fileName): string
    {
        $fileName = basename(trim((string)$fileName));

        if ($fileName === '') {
            return '';
        }

        $filePath = __DIR__ . '/../assets/uploads/pages/' . $fileName;

        if (!is_file($filePath)) {
            return '';
        }

        return appUrl('assets/uploads/pages/' . $fileName);
    }
}

if (!function_exists('publicPageFind')) {
    function publicPageFind(PDO $pdo, string $slug, int $id): ?array
    {
        if (!publicPageTableExists($pdo, 'pages')) {
            return null;
        }

        $columns = ['id'];

        foreach ([
            'slug',
            'title',
            'title_tg',
            'title_ru',
            'title_en',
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
            'meta_title',
            'meta_description',
            'created_at',
            'updated_at',
        ] as $column) {
            if (publicPageColumnExists($pdo, 'pages', $column)) {
                $columns[] = $column;
            }
        }

        $sql = "SELECT `" . implode('`, `', $columns) . "` FROM `pages` WHERE 1=1";
        $params = [];

        if ($id > 0) {
            $sql .= " AND `id` = :id";
            $params['id'] = $id;
        } else {
            if ($slug === '' || !publicPageColumnExists($pdo, 'pages', 'slug')) {
                return null;
            }

            $sql .= " AND `slug` = :slug";
            $params['slug'] = $slug;
        }

        if (publicPageColumnExists($pdo, 'pages', 'status')) {
            $sql .= " AND (
                `status` = 'published'
                OR `status` = 'active'
                OR `status` = 'Опубликовано'
                OR `status` = 'опубликовано'
                OR `status` = '1'
                OR `status` = 1
            )";
        }

        $sql .= " LIMIT 1";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            return $row ?: null;
        } catch (Throwable $e) {
            return null;
        }
    }
}

$slug = trim((string)($_GET['slug'] ?? ''));
$id = (int)($_GET['id'] ?? 0);

$page = publicPageFind($pdo, $slug, $id);

if ($page) {
    $pageTitle = publicPageValue($page, 'title', $currentLang);
    $pageDescription = publicPageValue($page, 'short_description', $currentLang);
    $pageContent = publicPageValue($page, 'content', $currentLang);
    $pageImage = publicPageImageUrl($page['image'] ?? '');
} else {
    $pageTitle = 'Страница не найдена';
    $pageDescription = 'Запрошенная страница не найдена или ещё не опубликована.';
    $pageContent = '';
    $pageImage = '';
}

if ($pageTitle === '') {
    $pageTitle = 'Страница';
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
    .inner-page-wrap {
        max-width: 1180px;
        margin: 0 auto;
        padding: 26px 18px 42px;
    }

    .inner-page-hero {
        background:
            linear-gradient(90deg, rgba(255,255,255,0.98), rgba(255,255,255,0.88)),
            repeating-linear-gradient(
                45deg,
                rgba(154, 122, 63, 0.07) 0,
                rgba(154, 122, 63, 0.07) 2px,
                transparent 2px,
                transparent 14px
            );
        border: 1px solid #d9dee7;
        border-radius: 14px;
        padding: 34px;
        margin-bottom: 22px;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .inner-page-hero.has-image {
        min-height: 320px;
        display: flex;
        align-items: flex-end;
        background-size: cover;
        background-position: center;
        position: relative;
    }

    .inner-page-hero.has-image::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(255,255,255,0.95), rgba(255,255,255,0.78), rgba(255,255,255,0.28));
        z-index: 1;
    }

    .inner-page-hero-content {
        position: relative;
        z-index: 2;
        max-width: 760px;
    }

    .inner-page-label {
        display: inline-flex;
        align-items: center;
        min-height: 28px;
        padding: 0 12px;
        border-radius: 999px;
        background: rgba(154, 122, 63, 0.12);
        color: #8a6b35;
        font-size: 13px;
        font-weight: 900;
        margin-bottom: 14px;
    }

    .inner-page-hero h1 {
        margin: 0 0 12px;
        color: #24323a;
        font-size: 44px;
        line-height: 1.08;
        font-weight: 950;
    }

    .inner-page-hero p {
        margin: 0;
        color: #475569;
        font-size: 17px;
        line-height: 1.6;
        font-weight: 700;
    }

    .inner-page-card {
        background: #ffffff;
        border: 1px solid #d9dee7;
        border-radius: 14px;
        padding: 32px;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
    }

    .inner-page-content {
        color: #24323a;
        font-size: 17px;
        line-height: 1.75;
    }

    .inner-page-content h2,
    .inner-page-content h3 {
        color: #24323a;
        margin-top: 0;
    }

    .inner-page-content p {
        margin: 0 0 16px;
    }

    .inner-page-content ul,
    .inner-page-content ol {
        padding-left: 22px;
        margin-bottom: 18px;
    }

    .inner-page-not-found {
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #991b1b;
        border-radius: 14px;
        padding: 20px;
        font-weight: 800;
    }

    .inner-page-actions {
        margin-top: 24px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .inner-page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 40px;
        padding: 0 18px;
        border-radius: 8px;
        border: 1px solid #9a7a3f;
        color: #765c32;
        text-decoration: none;
        font-weight: 900;
    }

    .inner-page-btn:hover {
        background: #9a7a3f;
        color: #ffffff;
    }

    @media (max-width: 760px) {
        .inner-page-wrap {
            padding: 18px 10px 30px;
        }

        .inner-page-hero {
            padding: 24px 20px;
        }

        .inner-page-hero.has-image {
            min-height: 260px;
        }

        .inner-page-hero h1 {
            font-size: 31px;
        }

        .inner-page-card {
            padding: 22px 18px;
        }

        .inner-page-content {
            font-size: 16px;
        }
    }
</style>

<main class="inner-page-wrap">
    <section
        class="inner-page-hero <?= $pageImage !== '' ? 'has-image' : '' ?>"
        <?php if ($pageImage !== ''): ?>
            style="background-image: url('<?= e($pageImage) ?>');"
        <?php endif; ?>
    >
        <div class="inner-page-hero-content">
            <div class="inner-page-label">
                <?= $page ? 'Маълумоти расмӣ' : '404' ?>
            </div>

            <h1><?= e($pageTitle) ?></h1>

            <?php if ($pageDescription !== ''): ?>
                <p><?= e($pageDescription) ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="inner-page-card">
        <?php if ($page): ?>
            <div class="inner-page-content">
                <?php if ($pageContent !== ''): ?>
                    <?= $pageContent ?>
                <?php else: ?>
                    <p>Матни ин саҳифа ҳоло илова нашудааст.</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="inner-page-not-found">
                Ин саҳифа дар база ёфт нашуд. Дар админ-панел саҳифаро бо ҳамин slug созед ё status-ро “published/active” кунед.
            </div>
        <?php endif; ?>

        <div class="inner-page-actions">
            <a href="<?= appUrl('?lang=' . urlencode($currentLang)) ?>" class="inner-page-btn">
                Ба саҳифаи асосӣ
            </a>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>