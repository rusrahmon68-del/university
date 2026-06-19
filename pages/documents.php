<?php
// PUBLIC_DOCUMENTS_V2_STABLE

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/language.php';

$currentLang = currentLanguage();

if (!function_exists('documentsV2Text')) {
    function documentsV2Text(string $key): string
    {
        $lang = currentLanguage();

        $texts = [
            'title' => [
                'tg' => 'Ҳуҷҷатҳо',
                'ru' => 'Документы',
                'en' => 'Documents',
            ],
            'label' => [
                'tg' => 'Ҳуҷҷатҳои расмӣ',
                'ru' => 'Официальные документы',
                'en' => 'Official documents',
            ],
            'description' => [
                'tg' => 'Ҳуҷҷатҳо, файлҳо ва маводҳои расмии институт.',
                'ru' => 'Документы, файлы и официальные материалы института.',
                'en' => 'Documents, files and official materials of the institute.',
            ],
            'download' => [
                'tg' => 'Боргирӣ',
                'ru' => 'Скачать',
                'en' => 'Download',
            ],
            'category' => [
                'tg' => 'Категория',
                'ru' => 'Категория',
                'en' => 'Category',
            ],
            'file' => [
                'tg' => 'Файл',
                'ru' => 'Файл',
                'en' => 'File',
            ],
            'file_size' => [
                'tg' => 'Андозаи файл',
                'ru' => 'Размер файла',
                'en' => 'File size',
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
            'no_documents' => [
                'tg' => 'Ҳуҷҷатҳо ҳоло илова нашудаанд.',
                'ru' => 'Документы пока не добавлены.',
                'en' => 'No documents have been added yet.',
            ],
        ];

        return $texts[$key][$lang] ?? $texts[$key]['ru'] ?? $key;
    }
}

if (!function_exists('documentsV2TableExists')) {
    function documentsV2TableExists(PDO $pdo, string $table): bool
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

if (!function_exists('documentsV2ColumnExists')) {
    function documentsV2ColumnExists(PDO $pdo, string $table, string $column): bool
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

if (!function_exists('documentsV2Value')) {
    function documentsV2Value(array $row, string $field): string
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

if (!function_exists('documentsV2ShortText')) {
    function documentsV2ShortText(string $text, int $limit = 150): string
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

if (!function_exists('documentsV2Date')) {
    function documentsV2Date(?string $value): string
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

if (!function_exists('documentsV2FileSize')) {
    function documentsV2FileSize($size): string
    {
        $size = (int)$size;

        if ($size <= 0) {
            return documentsV2Text('not_specified');
        }

        if ($size >= 1048576) {
            return round($size / 1048576, 2) . ' MB';
        }

        if ($size >= 1024) {
            return round($size / 1024, 2) . ' KB';
        }

        return $size . ' B';
    }
}

if (!function_exists('documentsV2FileUrl')) {
    function documentsV2FileUrl(array $row): string
    {
        $possibleFields = [
            'file_path',
            'file',
            'filename',
            'file_name',
            'document_file',
            'path',
        ];

        foreach ($possibleFields as $field) {
            if (isset($row[$field]) && trim((string)$row[$field]) !== '') {
                $value = trim((string)$row[$field]);

                if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
                    return $value;
                }

                $value = ltrim($value, '/\\');

                if (str_contains($value, 'assets/') || str_contains($value, 'uploads/')) {
                    return appUrl($value);
                }

                return appUrl('assets/uploads/documents/' . $value);
            }
        }

        return '#';
    }
}

$pageTitle = documentsV2Text('title');

$documents = [];

if (documentsV2TableExists($pdo, 'documents')) {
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
        'file_path',
        'file',
        'filename',
        'file_name',
        'document_file',
        'path',
        'file_size',
        'size',
        'status',
        'published_at',
        'created_at',
        'updated_at',
    ];

    foreach ($optionalColumns as $column) {
        if (documentsV2ColumnExists($pdo, 'documents', $column)) {
            $columns[] = $column;
        }
    }

    $where = [];

    if (documentsV2ColumnExists($pdo, 'documents', 'status')) {
        $where[] = "(`status` = 'published' OR `status` = 'active')";
    }

    $sql = "SELECT `" . implode('`, `', $columns) . "` FROM `documents`";

    if (!empty($where)) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }

    if (documentsV2ColumnExists($pdo, 'documents', 'published_at')) {
        $sql .= " ORDER BY `published_at` DESC, `id` DESC";
    } else {
        $sql .= " ORDER BY `id` DESC";
    }

    try {
        $stmt = $pdo->query($sql);
        $documents = $stmt->fetchAll();
    } catch (Throwable $e) {
        $documents = [];
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
.documents-v2 {
    background: #edf1f2;
    padding: 34px 0 46px;
}

.documents-v2-hero {
    background:
        radial-gradient(circle at 85% 20%, rgba(154, 122, 63, 0.14), transparent 28%),
        linear-gradient(135deg, #f7f8f6 0%, #ffffff 100%);
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 34px 36px;
    margin-bottom: 20px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.documents-v2-label {
    display: inline-flex;
    padding: 8px 13px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 13px;
    font-weight: 900;
    margin-bottom: 16px;
}

.documents-v2-hero h1 {
    margin: 0 0 14px;
    color: #24323a;
    font-size: clamp(34px, 4vw, 54px);
    line-height: 1.05;
    font-weight: 950;
}

.documents-v2-hero p {
    max-width: 820px;
    margin: 0;
    color: #4b5d67;
    font-size: 17px;
    line-height: 1.7;
}

.documents-v2-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.documents-v2-card {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 22px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.documents-v2-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 16px;
}

.documents-v2-icon {
    width: 54px;
    height: 54px;
    border-radius: 14px;
    background: linear-gradient(135deg, #24323a, #9a7a3f);
    color: #ffffff;
    display: grid;
    place-items: center;
    font-size: 24px;
    font-weight: 950;
}

.documents-v2-category {
    display: inline-flex;
    padding: 7px 11px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 12px;
    font-weight: 900;
    text-align: right;
}

.documents-v2-card h2 {
    margin: 0 0 12px;
    color: #24323a;
    font-size: 22px;
    line-height: 1.25;
    font-weight: 950;
}

.documents-v2-card p {
    min-height: 68px;
    margin: 0 0 18px;
    color: #4b5d67;
    line-height: 1.65;
}

.documents-v2-meta {
    display: grid;
    gap: 10px;
    margin-bottom: 18px;
}

.documents-v2-meta div {
    background: #f7f8f6;
    border: 1px solid #e5eaf2;
    border-radius: 10px;
    padding: 12px;
}

.documents-v2-meta span {
    display: block;
    color: #64748b;
    font-size: 12px;
    font-weight: 900;
    margin-bottom: 5px;
}

.documents-v2-meta strong {
    color: #24323a;
    font-weight: 950;
}

.documents-v2-btn {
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

.documents-v2-empty {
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
    .documents-v2-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 640px) {
    .documents-v2-hero {
        padding: 24px;
    }

    .documents-v2-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<main class="documents-v2">
    <div class="container">
        <section class="documents-v2-hero">
            <span class="documents-v2-label">
                <?= e(documentsV2Text('label')) ?>
            </span>

            <h1><?= e(documentsV2Text('title')) ?></h1>

            <p><?= e(documentsV2Text('description')) ?></p>
        </section>

        <?php if (empty($documents)): ?>
            <section class="documents-v2-empty">
                <?= e(documentsV2Text('no_documents')) ?>
            </section>
        <?php else: ?>
            <section class="documents-v2-grid">
                <?php foreach ($documents as $item): ?>
                    <?php
                    $title = documentsV2Value($item, 'title');

                    if ($title === '') {
                        $title = documentsV2Text('not_specified');
                    }

                    $description = documentsV2ShortText(documentsV2Value($item, 'description'));
                    $category = documentsV2Value($item, 'category');

                    if ($category === '') {
                        $category = documentsV2Text('category');
                    }

                    $fileUrl = documentsV2FileUrl($item);
                    $publishedAt = documentsV2Date($item['published_at'] ?? $item['created_at'] ?? '');
                    $fileSize = documentsV2FileSize($item['file_size'] ?? $item['size'] ?? 0);
                    ?>

                    <article class="documents-v2-card">
                        <div class="documents-v2-card-top">
                            <div class="documents-v2-icon">D</div>
                            <div class="documents-v2-category"><?= e($category) ?></div>
                        </div>

                        <h2><?= e($title) ?></h2>

                        <?php if ($description !== ''): ?>
                            <p><?= e($description) ?></p>
                        <?php endif; ?>

                        <div class="documents-v2-meta">
                            <div>
                                <span><?= e(documentsV2Text('published_at')) ?></span>
                                <strong><?= e($publishedAt !== '' ? $publishedAt : documentsV2Text('not_specified')) ?></strong>
                            </div>

                            <div>
                                <span><?= e(documentsV2Text('file_size')) ?></span>
                                <strong><?= e($fileSize) ?></strong>
                            </div>
                        </div>

                        <a href="<?= e($fileUrl) ?>" class="documents-v2-btn" target="_blank" rel="noopener">
                            <?= e(documentsV2Text('download')) ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>