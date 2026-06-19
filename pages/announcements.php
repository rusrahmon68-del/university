<?php
// PUBLIC_ANNOUNCEMENTS_V2_STABLE

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/language.php';

$currentLang = currentLanguage();

if (!function_exists('annV2Text')) {
    function annV2Text(string $key): string
    {
        $lang = currentLanguage();

        $texts = [
            'title' => [
                'tg' => 'Эълонҳо',
                'ru' => 'Объявления',
                'en' => 'Announcements',
            ],
            'label' => [
                'tg' => 'Эълонҳои институт',
                'ru' => 'Объявления института',
                'en' => 'Institute announcements',
            ],
            'description' => [
                'tg' => 'Эълонҳо, хабарҳои кӯтоҳ ва маълумоти муҳими институт.',
                'ru' => 'Объявления, краткие сообщения и важная информация института.',
                'en' => 'Announcements, short notices and important information of the institute.',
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
            'no_announcements' => [
                'tg' => 'Эълонҳо ҳоло илова нашудаанд.',
                'ru' => 'Объявления пока не добавлены.',
                'en' => 'No announcements have been added yet.',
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

if (!function_exists('annV2TableExists')) {
    function annV2TableExists(PDO $pdo, string $table): bool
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

if (!function_exists('annV2ColumnExists')) {
    function annV2ColumnExists(PDO $pdo, string $table, string $column): bool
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

if (!function_exists('annV2Value')) {
    function annV2Value(array $row, string $field): string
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

if (!function_exists('annV2ShortText')) {
    function annV2ShortText(string $text, int $limit = 170): string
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

if (!function_exists('annV2Date')) {
    function annV2Date(?string $value): string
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

$pageTitle = annV2Text('title');

$announcements = [];

if (annV2TableExists($pdo, 'announcements')) {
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
        if (annV2ColumnExists($pdo, 'announcements', $column)) {
            $columns[] = $column;
        }
    }

    $where = [];

    if (annV2ColumnExists($pdo, 'announcements', 'status')) {
        $where[] = "(`status` = 'published' OR `status` = 'active')";
    }

    $sql = "SELECT `" . implode('`, `', $columns) . "` FROM `announcements`";

    if (!empty($where)) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }

    if (annV2ColumnExists($pdo, 'announcements', 'published_at')) {
        $sql .= " ORDER BY `published_at` DESC, `id` DESC";
    } else {
        $sql .= " ORDER BY `id` DESC";
    }

    try {
        $stmt = $pdo->query($sql);
        $announcements = $stmt->fetchAll();
    } catch (Throwable $e) {
        $announcements = [];
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
.announcements-v2 {
    background: #edf1f2;
    padding: 34px 0 46px;
}

.announcements-v2-hero {
    background:
        radial-gradient(circle at 85% 20%, rgba(154, 122, 63, 0.14), transparent 28%),
        linear-gradient(135deg, #f7f8f6 0%, #ffffff 100%);
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 34px 36px;
    margin-bottom: 20px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.announcements-v2-label {
    display: inline-flex;
    padding: 8px 13px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 13px;
    font-weight: 900;
    margin-bottom: 16px;
}

.announcements-v2-hero h1 {
    margin: 0 0 14px;
    color: #24323a;
    font-size: clamp(34px, 4vw, 54px);
    line-height: 1.05;
    font-weight: 950;
}

.announcements-v2-hero p {
    max-width: 820px;
    margin: 0;
    color: #4b5d67;
    font-size: 17px;
    line-height: 1.7;
}

.announcements-v2-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.announcements-v2-card {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.announcements-v2-top {
    min-height: 110px;
    background: linear-gradient(135deg, #24323a, #9a7a3f);
    padding: 22px;
    color: #ffffff;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 14px;
}

.announcements-v2-icon {
    width: 54px;
    height: 54px;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.16);
    display: grid;
    place-items: center;
    font-size: 28px;
    font-weight: 950;
}

.announcements-v2-date {
    font-size: 13px;
    font-weight: 900;
    color: #f3e8c8;
    text-align: right;
}

.announcements-v2-body {
    padding: 20px;
}

.announcements-v2-card h2 {
    margin: 0 0 12px;
    color: #24323a;
    font-size: 22px;
    line-height: 1.25;
    font-weight: 950;
}

.announcements-v2-card h2 a {
    color: inherit;
    text-decoration: none;
}

.announcements-v2-card p {
    min-height: 72px;
    margin: 0 0 18px;
    color: #4b5d67;
    line-height: 1.65;
}

.announcements-v2-btn {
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

.announcements-v2-empty {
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
    .announcements-v2-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 640px) {
    .announcements-v2-hero {
        padding: 24px;
    }

    .announcements-v2-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<main class="announcements-v2">
    <div class="container">
        <section class="announcements-v2-hero">
            <span class="announcements-v2-label">
                <?= e(annV2Text('label')) ?>
            </span>

            <h1><?= e(annV2Text('title')) ?></h1>

            <p><?= e(annV2Text('description')) ?></p>
        </section>

        <?php if (empty($announcements)): ?>
            <section class="announcements-v2-empty">
                <?= e(annV2Text('no_announcements')) ?>
            </section>
        <?php else: ?>
            <section class="announcements-v2-grid">
                <?php foreach ($announcements as $item): ?>
                    <?php
                    $title = annV2Value($item, 'title');

                    if ($title === '') {
                        $title = annV2Text('not_specified');
                    }

                    $shortDescription = annV2Value($item, 'short_description');

                    if ($shortDescription === '') {
                        $shortDescription = annV2ShortText(annV2Value($item, 'content'));
                    } else {
                        $shortDescription = annV2ShortText($shortDescription);
                    }

                    $slug = trim((string)($item['slug'] ?? ''));
                    $detailsUrl = $slug !== ''
                        ? appUrl('pages/announcement-details.php?slug=' . urlencode($slug) . '&lang=' . urlencode($currentLang))
                        : '#';

                    $publishedAt = annV2Date($item['published_at'] ?? $item['created_at'] ?? '');
                    ?>

                    <article class="announcements-v2-card">
                        <div class="announcements-v2-top">
                            <div class="announcements-v2-icon">!</div>

                            <div class="announcements-v2-date">
                                <?= e($publishedAt !== '' ? $publishedAt : annV2Text('published_at')) ?>
                            </div>
                        </div>

                        <div class="announcements-v2-body">
                            <h2>
                                <a href="<?= e($detailsUrl) ?>">
                                    <?= e($title) ?>
                                </a>
                            </h2>

                            <?php if ($shortDescription !== ''): ?>
                                <p><?= e($shortDescription) ?></p>
                            <?php endif; ?>

                            <a href="<?= e($detailsUrl) ?>" class="announcements-v2-btn">
                                <?= e(annV2Text('read_more')) ?>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>