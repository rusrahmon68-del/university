<?php
// PUBLIC_GALLERY_V2_STABLE

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/language.php';

$currentLang = currentLanguage();

if (!function_exists('galleryV2Text')) {
    function galleryV2Text(string $key): string
    {
        $lang = currentLanguage();

        $texts = [
            'title' => [
                'tg' => 'Галерея',
                'ru' => 'Галерея',
                'en' => 'Gallery',
            ],
            'label' => [
                'tg' => 'Аксҳои институт',
                'ru' => 'Фотографии института',
                'en' => 'Institute photos',
            ],
            'description' => [
                'tg' => 'Аксҳо аз чорабиниҳо, ҳаёти илмӣ ва таълимии институт.',
                'ru' => 'Фотографии мероприятий, научной и образовательной жизни института.',
                'en' => 'Photos from events, scientific and educational life of the institute.',
            ],
            'category' => [
                'tg' => 'Категория',
                'ru' => 'Категория',
                'en' => 'Category',
            ],
            'published_at' => [
                'tg' => 'Санаи нашр',
                'ru' => 'Дата публикации',
                'en' => 'Published at',
            ],
            'not_specified' => [
                'tg' => 'Нишон дода нашудааст',
                'ru' => 'Не указано',
                'en' => 'Not specified',
            ],
            'no_gallery' => [
                'tg' => 'Аксҳо ҳоло илова нашудаанд.',
                'ru' => 'Фотографии пока не добавлены.',
                'en' => 'No photos have been added yet.',
            ],
        ];

        return $texts[$key][$lang] ?? $texts[$key]['ru'] ?? $key;
    }
}

if (!function_exists('galleryV2TableExists')) {
    function galleryV2TableExists(PDO $pdo, string $table): bool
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

if (!function_exists('galleryV2ColumnExists')) {
    function galleryV2ColumnExists(PDO $pdo, string $table, string $column): bool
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

if (!function_exists('galleryV2Value')) {
    function galleryV2Value(array $row, string $field): string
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

if (!function_exists('galleryV2ShortText')) {
    function galleryV2ShortText(string $text, int $limit = 130): string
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

if (!function_exists('galleryV2Date')) {
    function galleryV2Date(?string $value): string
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

if (!function_exists('galleryV2ImageUrl')) {
    function galleryV2ImageUrl(array $row): string
    {
        $possibleFields = [
            'image',
            'image_path',
            'file_path',
            'filename',
            'file_name',
            'photo',
            'path',
        ];

        foreach ($possibleFields as $field) {
            if (isset($row[$field]) && trim((string)$row[$field]) !== '') {
                $value = trim((string)$row[$field]);

                if (strpos($value, 'http://') === 0 || strpos($value, 'https://') === 0) {
                    return $value;
                }

                $value = ltrim($value, '/\\');

                if (strpos($value, 'assets/') !== false || strpos($value, 'uploads/') !== false) {
                    return appUrl($value);
                }

                return appUrl('assets/uploads/gallery/' . $value);
            }
        }

        return '';
    }
}

$pageTitle = galleryV2Text('title');

$gallery = [];

if (galleryV2TableExists($pdo, 'gallery_images')) {
    $columns = ['id'];

    $optionalColumns = [
        'title',
        'title_tg',
        'title_ru',
        'title_en',
        'description',
        'description_tg',
        'description_ru',
        'description_en',
        'category',
        'category_tg',
        'category_ru',
        'category_en',
        'image',
        'image_path',
        'file_path',
        'filename',
        'file_name',
        'photo',
        'path',
        'status',
        'published_at',
        'created_at',
        'updated_at',
    ];

    foreach ($optionalColumns as $column) {
        if (galleryV2ColumnExists($pdo, 'gallery_images', $column)) {
            $columns[] = $column;
        }
    }

    $where = [];

    if (galleryV2ColumnExists($pdo, 'gallery_images', 'status')) {
        $where[] = "(`status` = 'published' OR `status` = 'active')";
    }

    $sql = "SELECT `" . implode('`, `', $columns) . "` FROM `gallery_images`";

    if (!empty($where)) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }

    if (galleryV2ColumnExists($pdo, 'gallery_images', 'published_at')) {
        $sql .= " ORDER BY `published_at` DESC, `id` DESC";
    } elseif (galleryV2ColumnExists($pdo, 'gallery_images', 'created_at')) {
        $sql .= " ORDER BY `created_at` DESC, `id` DESC";
    } else {
        $sql .= " ORDER BY `id` DESC";
    }

    try {
        $stmt = $pdo->query($sql);
        $gallery = $stmt->fetchAll();
    } catch (Throwable $e) {
        $gallery = [];
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
.gallery-v2 {
    background: #edf1f2;
    padding: 34px 0 46px;
}

.gallery-v2-hero {
    background:
        radial-gradient(circle at 85% 20%, rgba(154, 122, 63, 0.14), transparent 28%),
        linear-gradient(135deg, #f7f8f6 0%, #ffffff 100%);
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 34px 36px;
    margin-bottom: 20px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.gallery-v2-label {
    display: inline-flex;
    padding: 8px 13px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 13px;
    font-weight: 900;
    margin-bottom: 16px;
}

.gallery-v2-hero h1 {
    margin: 0 0 14px;
    color: #24323a;
    font-size: clamp(34px, 4vw, 54px);
    line-height: 1.05;
    font-weight: 950;
}

.gallery-v2-hero p {
    max-width: 820px;
    margin: 0;
    color: #4b5d67;
    font-size: 17px;
    line-height: 1.7;
}

.gallery-v2-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.gallery-v2-card {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.gallery-v2-image {
    height: 230px;
    background: linear-gradient(135deg, #24323a, #9a7a3f);
    display: grid;
    place-items: center;
    color: #ffffff;
    font-size: 58px;
    font-weight: 950;
    text-decoration: none;
}

.gallery-v2-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.gallery-v2-body {
    padding: 20px;
}

.gallery-v2-category {
    display: inline-flex;
    padding: 7px 11px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 12px;
    font-weight: 900;
    margin-bottom: 12px;
}

.gallery-v2-card h2 {
    margin: 0 0 10px;
    color: #24323a;
    font-size: 22px;
    line-height: 1.25;
    font-weight: 950;
}

.gallery-v2-card p {
    margin: 0 0 14px;
    color: #4b5d67;
    line-height: 1.65;
}

.gallery-v2-date {
    color: #64748b;
    font-size: 13px;
    font-weight: 900;
}

.gallery-v2-empty {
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
    .gallery-v2-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 640px) {
    .gallery-v2-hero {
        padding: 24px;
    }

    .gallery-v2-grid {
        grid-template-columns: 1fr;
    }

    .gallery-v2-image {
        height: 220px;
    }
}
</style>

<main class="gallery-v2">
    <div class="container">
        <section class="gallery-v2-hero">
            <span class="gallery-v2-label">
                <?= e(galleryV2Text('label')) ?>
            </span>

            <h1><?= e(galleryV2Text('title')) ?></h1>

            <p><?= e(galleryV2Text('description')) ?></p>
        </section>

        <?php if (empty($gallery)): ?>
            <section class="gallery-v2-empty">
                <?= e(galleryV2Text('no_gallery')) ?>
            </section>
        <?php else: ?>
            <section class="gallery-v2-grid">
                <?php foreach ($gallery as $item): ?>
                    <?php
                    $title = galleryV2Value($item, 'title');

                    if ($title === '') {
                        $title = galleryV2Text('not_specified');
                    }

                    $description = galleryV2ShortText(galleryV2Value($item, 'description'));
                    $category = galleryV2Value($item, 'category');

                    if ($category === '') {
                        $category = galleryV2Text('category');
                    }

                    $imageUrl = galleryV2ImageUrl($item);
                    $publishedAt = galleryV2Date($item['published_at'] ?? $item['created_at'] ?? '');
                    ?>

                    <article class="gallery-v2-card">
                        <a href="<?= e($imageUrl !== '' ? $imageUrl : '#') ?>" class="gallery-v2-image" target="_blank" rel="noopener">
                            <?php if ($imageUrl !== ''): ?>
                                <img src="<?= e($imageUrl) ?>" alt="<?= e($title) ?>">
                            <?php else: ?>
                                G
                            <?php endif; ?>
                        </a>

                        <div class="gallery-v2-body">
                            <div class="gallery-v2-category">
                                <?= e($category) ?>
                            </div>

                            <h2><?= e($title) ?></h2>

                            <?php if ($description !== ''): ?>
                                <p><?= e($description) ?></p>
                            <?php endif; ?>

                            <div class="gallery-v2-date">
                                <?= e($publishedAt !== '' ? $publishedAt : galleryV2Text('published_at')) ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>