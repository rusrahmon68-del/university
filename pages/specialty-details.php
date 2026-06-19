<?php
// PUBLIC_SPECIALTY_DETAILS_V2_STABLE

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/language.php';

$currentLang = currentLanguage();

if (!function_exists('specDetailText')) {
    function specDetailText(string $key): string
    {
        $lang = currentLanguage();

        $texts = [
            'education' => [
                'tg' => 'Таҳсилот',
                'ru' => 'Образование',
                'en' => 'Education',
            ],
            'specialty' => [
                'tg' => 'Ихтисос',
                'ru' => 'Специальность',
                'en' => 'Specialty',
            ],
            'specialty_not_found' => [
                'tg' => 'Ихтисос ёфт нашуд',
                'ru' => 'Специальность не найдена',
                'en' => 'Specialty not found',
            ],
            'specialty_not_found_text' => [
                'tg' => 'Ихтисоси дархостшуда вуҷуд надорад ё ғайрифаъол аст.',
                'ru' => 'Запрошенная специальность не существует или отключена.',
                'en' => 'The requested specialty does not exist or is disabled.',
            ],
            'back_to_specialties' => [
                'tg' => 'Ҳамаи ихтисосҳо',
                'ru' => 'Все специальности',
                'en' => 'All specialties',
            ],
            'code' => [
                'tg' => 'Код',
                'ru' => 'Код',
                'en' => 'Code',
            ],
            'level' => [
                'tg' => 'Зина',
                'ru' => 'Уровень',
                'en' => 'Level',
            ],
            'study_form' => [
                'tg' => 'Шакли таҳсил',
                'ru' => 'Форма обучения',
                'en' => 'Study form',
            ],
            'duration' => [
                'tg' => 'Муҳлати таҳсил',
                'ru' => 'Срок обучения',
                'en' => 'Duration',
            ],
            'description' => [
                'tg' => 'Тавсифи ихтисос',
                'ru' => 'Описание специальности',
                'en' => 'Specialty description',
            ],
            'not_specified' => [
                'tg' => 'Нишон дода нашудааст',
                'ru' => 'Не указано',
                'en' => 'Not specified',
            ],
            'bachelor' => [
                'tg' => 'Бакалавриат',
                'ru' => 'Бакалавриат',
                'en' => 'Bachelor',
            ],
            'master' => [
                'tg' => 'Магистратура',
                'ru' => 'Магистратура',
                'en' => 'Master',
            ],
            'phd' => [
                'tg' => 'PhD / Докторантура',
                'ru' => 'PhD / Докторантура',
                'en' => 'PhD',
            ],
            'other' => [
                'tg' => 'Дигар',
                'ru' => 'Другое',
                'en' => 'Other',
            ],
            'full_time' => [
                'tg' => 'Рӯзона',
                'ru' => 'Очная',
                'en' => 'Full-time',
            ],
            'part_time' => [
                'tg' => 'Ғоибона',
                'ru' => 'Заочная',
                'en' => 'Part-time',
            ],
            'distance' => [
                'tg' => 'Фосилавӣ',
                'ru' => 'Дистанционная',
                'en' => 'Distance',
            ],
        ];

        return $texts[$key][$lang] ?? $texts[$key]['ru'] ?? $key;
    }
}

if (!function_exists('specDetailTableExists')) {
    function specDetailTableExists(PDO $pdo, string $table): bool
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

if (!function_exists('specDetailColumnExists')) {
    function specDetailColumnExists(PDO $pdo, string $table, string $column): bool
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

if (!function_exists('specDetailValue')) {
    function specDetailValue(array $row, string $field): string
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

if (!function_exists('specDetailDegreeLabel')) {
    function specDetailDegreeLabel(?string $value): string
    {
        $value = strtolower(trim((string)$value));

        if ($value === 'bachelor') {
            return specDetailText('bachelor');
        }

        if ($value === 'master') {
            return specDetailText('master');
        }

        if ($value === 'phd') {
            return specDetailText('phd');
        }

        if ($value === 'other') {
            return specDetailText('other');
        }

        return $value !== '' ? $value : specDetailText('not_specified');
    }
}

if (!function_exists('specDetailStudyFormLabel')) {
    function specDetailStudyFormLabel(?string $value): string
    {
        $value = strtolower(trim((string)$value));

        if ($value === 'full_time') {
            return specDetailText('full_time');
        }

        if ($value === 'part_time') {
            return specDetailText('part_time');
        }

        if ($value === 'distance') {
            return specDetailText('distance');
        }

        if ($value === 'other') {
            return specDetailText('other');
        }

        return $value !== '' ? $value : specDetailText('not_specified');
    }
}

if (!function_exists('specDetailRenderContent')) {
    function specDetailRenderContent(string $content): string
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

$slug = trim((string)($_GET['slug'] ?? ''));

$specialty = false;

if ($slug !== '' && specDetailTableExists($pdo, 'specialties') && specDetailColumnExists($pdo, 'specialties', 'slug')) {
    $columns = ['id'];

    $optionalColumns = [
        'title',
        'title_tg',
        'title_ru',
        'title_en',
        'slug',
        'code',
        'degree',
        'study_form',
        'duration',
        'description',
        'description_tg',
        'description_ru',
        'description_en',
        'status',
        'created_at',
        'updated_at',
    ];

    foreach ($optionalColumns as $column) {
        if (specDetailColumnExists($pdo, 'specialties', $column)) {
            $columns[] = $column;
        }
    }

    $sql = "SELECT `" . implode('`, `', $columns) . "` FROM `specialties` WHERE `slug` = :slug";
    $params = ['slug' => $slug];

    if (specDetailColumnExists($pdo, 'specialties', 'status')) {
        $sql .= " AND `status` = :status";
        $params['status'] = 'active';
    }

    $sql .= " LIMIT 1";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $specialty = $stmt->fetch();
    } catch (Throwable $e) {
        $specialty = false;
    }
}

if (!$specialty) {
    http_response_code(404);

    $pageTitle = specDetailText('specialty_not_found');

    require_once __DIR__ . '/../includes/header.php';
    ?>

    <style>
        .specialty-detail-v2 {
            background: #edf1f2;
            padding: 34px 0 46px;
        }

        .specialty-detail-card {
            background: #ffffff;
            border: 1px solid #d9dee7;
            border-radius: 14px;
            padding: 34px 36px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
        }

        .specialty-detail-label {
            display: inline-flex;
            padding: 8px 13px;
            border-radius: 999px;
            background: #e8dfcf;
            color: #765c32;
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 16px;
        }

        .specialty-detail-card h1 {
            margin: 0 0 14px;
            color: #24323a;
            font-size: clamp(34px, 4vw, 54px);
            line-height: 1.05;
            font-weight: 950;
        }

        .specialty-detail-card p {
            color: #4b5d67;
            font-size: 17px;
            line-height: 1.7;
        }

        .specialty-detail-btn {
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

    <main class="specialty-detail-v2">
        <div class="container">
            <section class="specialty-detail-card">
                <span class="specialty-detail-label">404</span>

                <h1><?= e(specDetailText('specialty_not_found')) ?></h1>

                <p><?= e(specDetailText('specialty_not_found_text')) ?></p>

                <a href="<?= appUrl('pages/specialties.php?lang=' . urlencode($currentLang)) ?>" class="specialty-detail-btn">
                    <?= e(specDetailText('back_to_specialties')) ?>
                </a>
            </section>
        </div>
    </main>

    <?php
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$title = specDetailValue($specialty, 'title');
$description = specDetailValue($specialty, 'description');

if ($title === '') {
    $title = specDetailText('specialty');
}

$pageTitle = $title;

require_once __DIR__ . '/../includes/header.php';
?>

<style>
.specialty-detail-v2 {
    background: #edf1f2;
    padding: 34px 0 46px;
}

.specialty-detail-hero {
    background:
        radial-gradient(circle at 85% 20%, rgba(154, 122, 63, 0.14), transparent 28%),
        linear-gradient(135deg, #f7f8f6 0%, #ffffff 100%);
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 34px 36px;
    margin-bottom: 20px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.specialty-detail-label {
    display: inline-flex;
    padding: 8px 13px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 13px;
    font-weight: 900;
    margin-bottom: 16px;
}

.specialty-detail-hero h1 {
    margin: 0 0 14px;
    color: #24323a;
    font-size: clamp(34px, 4vw, 54px);
    line-height: 1.05;
    font-weight: 950;
}

.specialty-detail-hero p {
    max-width: 820px;
    margin: 0;
    color: #4b5d67;
    font-size: 17px;
    line-height: 1.7;
}

.specialty-detail-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 330px;
    gap: 20px;
    align-items: start;
}

.specialty-detail-content,
.specialty-detail-info {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.specialty-detail-content {
    padding: 34px 36px;
    color: #24323a;
    font-size: 17px;
    line-height: 1.85;
}

.specialty-detail-content h2 {
    margin-top: 0;
    color: #24323a;
    font-size: 28px;
    line-height: 1.25;
}

.specialty-detail-empty {
    color: #64748b;
    font-weight: 800;
}

.specialty-detail-info {
    padding: 20px;
}

.specialty-detail-info h2 {
    margin: 0 0 16px;
    color: #24323a;
    font-size: 20px;
    font-weight: 950;
}

.specialty-detail-list {
    display: grid;
    gap: 12px;
    margin-bottom: 20px;
}

.specialty-detail-list div {
    background: #f7f8f6;
    border: 1px solid #e5eaf2;
    border-radius: 10px;
    padding: 13px;
}

.specialty-detail-list span {
    display: block;
    color: #64748b;
    font-size: 12px;
    font-weight: 900;
    margin-bottom: 5px;
}

.specialty-detail-list strong {
    color: #24323a;
    font-weight: 950;
}

.specialty-detail-btn,
.specialty-detail-outline-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 0 22px;
    border-radius: 8px;
    text-decoration: none !important;
    font-size: 14px;
    font-weight: 900;
    text-transform: uppercase;
}

.specialty-detail-btn {
    background: #9a7a3f;
    color: #ffffff !important;
}

.specialty-detail-outline-btn {
    border: 1px solid #9a7a3f;
    color: #765c32 !important;
    background: #ffffff;
    width: 100%;
}

@media (max-width: 900px) {
    .specialty-detail-layout {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 640px) {
    .specialty-detail-hero,
    .specialty-detail-content {
        padding: 24px;
    }
}
</style>

<main class="specialty-detail-v2">
    <div class="container">
        <section class="specialty-detail-hero">
            <span class="specialty-detail-label">
                <?= e(specDetailText('education')) ?>
            </span>

            <h1><?= e($title) ?></h1>

            <p><?= e(specDetailText('specialty')) ?></p>
        </section>

        <section class="specialty-detail-layout">
            <article class="specialty-detail-content">
                <h2><?= e(specDetailText('description')) ?></h2>

                <?php if ($description !== ''): ?>
                    <?= specDetailRenderContent($description) ?>
                <?php else: ?>
                    <div class="specialty-detail-empty">
                        <?= e(specDetailText('not_specified')) ?>
                    </div>
                <?php endif; ?>
            </article>

            <aside class="specialty-detail-info">
                <h2><?= e(specDetailText('specialty')) ?></h2>

                <div class="specialty-detail-list">
                    <div>
                        <span><?= e(specDetailText('code')) ?></span>
                        <strong><?= e($specialty['code'] ?? specDetailText('not_specified')) ?></strong>
                    </div>

                    <div>
                        <span><?= e(specDetailText('level')) ?></span>
                        <strong><?= e(specDetailDegreeLabel($specialty['degree'] ?? '')) ?></strong>
                    </div>

                    <div>
                        <span><?= e(specDetailText('study_form')) ?></span>
                        <strong><?= e(specDetailStudyFormLabel($specialty['study_form'] ?? '')) ?></strong>
                    </div>

                    <div>
                        <span><?= e(specDetailText('duration')) ?></span>
                        <strong>
                            <?= e(trim((string)($specialty['duration'] ?? '')) !== '' ? $specialty['duration'] : specDetailText('not_specified')) ?>
                        </strong>
                    </div>
                </div>

                <a href="<?= appUrl('pages/specialties.php?lang=' . urlencode($currentLang)) ?>" class="specialty-detail-outline-btn">
                    <?= e(specDetailText('back_to_specialties')) ?>
                </a>
            </aside>
        </section>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>