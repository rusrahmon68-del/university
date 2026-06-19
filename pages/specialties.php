<?php
// PUBLIC_EDUCATION_SPECIALTIES_V2_STABLE

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/language.php';

$currentLang = currentLanguage();

if (!function_exists('eduV2Text')) {
    function eduV2Text(string $key): string
    {
        $lang = currentLanguage();

        $texts = [
            'title' => [
                'tg' => 'Таҳсилот',
                'ru' => 'Образование',
                'en' => 'Education',
            ],
            'label' => [
                'tg' => 'Барномаҳои таълимӣ',
                'ru' => 'Образовательные программы',
                'en' => 'Educational programs',
            ],
            'description' => [
                'tg' => 'Ихтисосҳо ва барномаҳои таълимии институт барои довталабон ва донишҷӯён.',
                'ru' => 'Специальности и образовательные программы института для абитуриентов и студентов.',
                'en' => 'Specialties and educational programs of the institute for applicants and students.',
            ],
            'search_placeholder' => [
                'tg' => 'Ҷустуҷӯ аз рӯи ном ё код',
                'ru' => 'Поиск по названию или коду',
                'en' => 'Search by name or code',
            ],
            'all_levels' => [
                'tg' => 'Ҳамаи зинаҳо',
                'ru' => 'Все уровни',
                'en' => 'All levels',
            ],
            'all_forms' => [
                'tg' => 'Ҳамаи шаклҳо',
                'ru' => 'Все формы',
                'en' => 'All forms',
            ],
            'find' => [
                'tg' => 'Ҷустуҷӯ',
                'ru' => 'Найти',
                'en' => 'Search',
            ],
            'reset' => [
                'tg' => 'Тоза кардан',
                'ru' => 'Сброс',
                'en' => 'Reset',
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
            'code' => [
                'tg' => 'Код',
                'ru' => 'Код',
                'en' => 'Code',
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
            'details' => [
                'tg' => 'Муфассал',
                'ru' => 'Подробнее',
                'en' => 'Details',
            ],
            'not_specified' => [
                'tg' => 'Нишон дода нашудааст',
                'ru' => 'Не указано',
                'en' => 'Not specified',
            ],
            'no_specialties' => [
                'tg' => 'Ихтисосҳо ҳоло илова нашудаанд.',
                'ru' => 'Специальности пока не добавлены.',
                'en' => 'No specialties have been added yet.',
            ],
        ];

        return $texts[$key][$lang] ?? $texts[$key]['ru'] ?? $key;
    }
}

if (!function_exists('eduV2TableExists')) {
    function eduV2TableExists(PDO $pdo, string $table): bool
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

if (!function_exists('eduV2ColumnExists')) {
    function eduV2ColumnExists(PDO $pdo, string $table, string $column): bool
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

if (!function_exists('eduV2Value')) {
    function eduV2Value(array $row, string $field): string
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

if (!function_exists('eduV2ShortText')) {
    function eduV2ShortText(string $text, int $limit = 180): string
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

if (!function_exists('eduV2DegreeLabel')) {
    function eduV2DegreeLabel(?string $value): string
    {
        $value = strtolower(trim((string)$value));

        if ($value === 'bachelor') {
            return eduV2Text('bachelor');
        }

        if ($value === 'master') {
            return eduV2Text('master');
        }

        if ($value === 'phd') {
            return eduV2Text('phd');
        }

        if ($value === 'other') {
            return eduV2Text('other');
        }

        return $value !== '' ? $value : eduV2Text('not_specified');
    }
}

if (!function_exists('eduV2StudyFormLabel')) {
    function eduV2StudyFormLabel(?string $value): string
    {
        $value = strtolower(trim((string)$value));

        if ($value === 'full_time') {
            return eduV2Text('full_time');
        }

        if ($value === 'part_time') {
            return eduV2Text('part_time');
        }

        if ($value === 'distance') {
            return eduV2Text('distance');
        }

        if ($value === 'other') {
            return eduV2Text('other');
        }

        return $value !== '' ? $value : eduV2Text('not_specified');
    }
}

$pageTitle = eduV2Text('title');

$q = trim((string)($_GET['q'] ?? ''));
$degree = trim((string)($_GET['degree'] ?? ''));
$studyForm = trim((string)($_GET['study_form'] ?? ''));

$specialties = [];

if (eduV2TableExists($pdo, 'specialties')) {
    $columns = ['id', 'title'];

    $optionalColumns = [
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
        'sort_order',
        'created_at',
    ];

    foreach ($optionalColumns as $column) {
        if (eduV2ColumnExists($pdo, 'specialties', $column)) {
            $columns[] = $column;
        }
    }

    $where = [];
    $params = [];

    if (eduV2ColumnExists($pdo, 'specialties', 'status')) {
        $where[] = "`status` = :status";
        $params['status'] = 'active';
    }

    if ($q !== '') {
        $searchColumns = [];

        foreach (['title', 'title_tg', 'title_ru', 'title_en', 'code', 'description'] as $column) {
            if (eduV2ColumnExists($pdo, 'specialties', $column)) {
                $searchColumns[] = "`{$column}` LIKE :q";
            }
        }

        if (!empty($searchColumns)) {
            $where[] = '(' . implode(' OR ', $searchColumns) . ')';
            $params['q'] = '%' . $q . '%';
        }
    }

    if ($degree !== '' && eduV2ColumnExists($pdo, 'specialties', 'degree')) {
        $where[] = "`degree` = :degree";
        $params['degree'] = $degree;
    }

    if ($studyForm !== '' && eduV2ColumnExists($pdo, 'specialties', 'study_form')) {
        $where[] = "`study_form` = :study_form";
        $params['study_form'] = $studyForm;
    }

    $sql = "SELECT `" . implode('`, `', $columns) . "` FROM `specialties`";

    if (!empty($where)) {
        $sql .= " WHERE " . implode(' AND ', $where);
    }

    if (eduV2ColumnExists($pdo, 'specialties', 'sort_order')) {
        $sql .= " ORDER BY `sort_order` ASC, `id` DESC";
    } else {
        $sql .= " ORDER BY `id` DESC";
    }

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $specialties = $stmt->fetchAll();
    } catch (Throwable $e) {
        $specialties = [];
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
.education-v2 {
    background: #edf1f2;
    padding: 34px 0 46px;
}

.education-v2-hero {
    background:
        radial-gradient(circle at 85% 20%, rgba(154, 122, 63, 0.14), transparent 28%),
        linear-gradient(135deg, #f7f8f6 0%, #ffffff 100%);
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 34px 36px;
    margin-bottom: 20px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.education-v2-label {
    display: inline-flex;
    padding: 8px 13px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 13px;
    font-weight: 900;
    margin-bottom: 16px;
}

.education-v2-hero h1 {
    margin: 0 0 14px;
    color: #24323a;
    font-size: clamp(34px, 4vw, 54px);
    line-height: 1.05;
    font-weight: 950;
}

.education-v2-hero p {
    max-width: 820px;
    margin: 0;
    color: #4b5d67;
    font-size: 17px;
    line-height: 1.7;
}

.education-v2-filter-card {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 18px;
    margin-bottom: 20px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.education-v2-filter {
    display: grid;
    grid-template-columns: minmax(220px, 1fr) 190px 190px auto auto;
    gap: 12px;
    align-items: center;
}

.education-v2-filter input,
.education-v2-filter select {
    width: 100%;
    height: 44px;
    border: 1px solid #d9dee7;
    border-radius: 9px;
    padding: 0 13px;
    background: #ffffff;
    color: #24323a;
    font: inherit;
    font-weight: 800;
}

.education-v2-filter button,
.education-v2-filter a {
    height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    padding: 0 18px;
    font-weight: 900;
    text-decoration: none;
    border: 0;
    cursor: pointer;
}

.education-v2-filter button {
    background: #9a7a3f;
    color: #ffffff;
}

.education-v2-filter a {
    background: #f7f8f6;
    color: #765c32;
    border: 1px solid #d9dee7;
}

.education-v2-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.education-v2-card {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 22px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.education-v2-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
}

.education-v2-card-top span {
    display: inline-flex;
    padding: 7px 11px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 12px;
    font-weight: 900;
}

.education-v2-card-top strong {
    color: #8a6d3b;
    font-weight: 950;
}

.education-v2-card h2 {
    margin: 0 0 12px;
    color: #24323a;
    font-size: 22px;
    line-height: 1.25;
    font-weight: 950;
}

.education-v2-card h2 a {
    color: inherit;
    text-decoration: none;
}

.education-v2-card p {
    min-height: 78px;
    margin: 0 0 18px;
    color: #4b5d67;
    line-height: 1.65;
}

.education-v2-meta {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 18px;
}

.education-v2-meta div {
    background: #f7f8f6;
    border: 1px solid #e5eaf2;
    border-radius: 10px;
    padding: 12px;
}

.education-v2-meta span {
    display: block;
    color: #64748b;
    font-size: 12px;
    font-weight: 900;
    margin-bottom: 5px;
}

.education-v2-meta strong {
    color: #24323a;
    font-weight: 950;
}

.education-v2-btn {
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

.education-v2-empty {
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
    .education-v2-filter,
    .education-v2-grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 640px) {
    .education-v2-hero {
        padding: 24px;
    }

    .education-v2-filter,
    .education-v2-grid {
        grid-template-columns: 1fr;
    }

    .education-v2-meta {
        grid-template-columns: 1fr;
    }
}
</style>

<main class="education-v2">
    <div class="container">
        <section class="education-v2-hero">
            <span class="education-v2-label">
                <?= e(eduV2Text('label')) ?>
            </span>

            <h1><?= e(eduV2Text('title')) ?></h1>

            <p><?= e(eduV2Text('description')) ?></p>
        </section>

        <section class="education-v2-filter-card">
            <form method="get" action="<?= e(appUrl('pages/specialties.php')) ?>" class="education-v2-filter">
                <input type="hidden" name="lang" value="<?= e($currentLang) ?>">

                <input
                    type="text"
                    name="q"
                    value="<?= e($q) ?>"
                    placeholder="<?= e(eduV2Text('search_placeholder')) ?>"
                >

                <select name="degree">
                    <option value=""><?= e(eduV2Text('all_levels')) ?></option>
                    <option value="bachelor" <?= $degree === 'bachelor' ? 'selected' : '' ?>>
                        <?= e(eduV2Text('bachelor')) ?>
                    </option>
                    <option value="master" <?= $degree === 'master' ? 'selected' : '' ?>>
                        <?= e(eduV2Text('master')) ?>
                    </option>
                    <option value="phd" <?= $degree === 'phd' ? 'selected' : '' ?>>
                        <?= e(eduV2Text('phd')) ?>
                    </option>
                    <option value="other" <?= $degree === 'other' ? 'selected' : '' ?>>
                        <?= e(eduV2Text('other')) ?>
                    </option>
                </select>

                <select name="study_form">
                    <option value=""><?= e(eduV2Text('all_forms')) ?></option>
                    <option value="full_time" <?= $studyForm === 'full_time' ? 'selected' : '' ?>>
                        <?= e(eduV2Text('full_time')) ?>
                    </option>
                    <option value="part_time" <?= $studyForm === 'part_time' ? 'selected' : '' ?>>
                        <?= e(eduV2Text('part_time')) ?>
                    </option>
                    <option value="distance" <?= $studyForm === 'distance' ? 'selected' : '' ?>>
                        <?= e(eduV2Text('distance')) ?>
                    </option>
                </select>

                <button type="submit">
                    <?= e(eduV2Text('find')) ?>
                </button>

                <a href="<?= appUrl('pages/specialties.php?lang=' . urlencode($currentLang)) ?>">
                    <?= e(eduV2Text('reset')) ?>
                </a>
            </form>
        </section>

        <?php if (empty($specialties)): ?>
            <section class="education-v2-empty">
                <?= e(eduV2Text('no_specialties')) ?>
            </section>
        <?php else: ?>
            <section class="education-v2-grid">
                <?php foreach ($specialties as $item): ?>
                    <?php
                    $title = eduV2Value($item, 'title');
                    $description = eduV2ShortText(eduV2Value($item, 'description'));

                    $slug = trim((string)($item['slug'] ?? ''));
                    $detailsUrl = $slug !== ''
                        ? appUrl('pages/specialty-details.php?slug=' . urlencode($slug) . '&lang=' . urlencode($currentLang))
                        : '#';

                    $code = trim((string)($item['code'] ?? ''));
                    $duration = trim((string)($item['duration'] ?? ''));
                    ?>

                    <article class="education-v2-card">
                        <div class="education-v2-card-top">
                            <span><?= e(eduV2DegreeLabel($item['degree'] ?? '')) ?></span>
                            <strong><?= e($code !== '' ? $code : eduV2Text('code')) ?></strong>
                        </div>

                        <h2>
                            <a href="<?= e($detailsUrl) ?>">
                                <?= e($title !== '' ? $title : eduV2Text('not_specified')) ?>
                            </a>
                        </h2>

                        <?php if ($description !== ''): ?>
                            <p><?= e($description) ?></p>
                        <?php endif; ?>

                        <div class="education-v2-meta">
                            <div>
                                <span><?= e(eduV2Text('study_form')) ?></span>
                                <strong><?= e(eduV2StudyFormLabel($item['study_form'] ?? '')) ?></strong>
                            </div>

                            <div>
                                <span><?= e(eduV2Text('duration')) ?></span>
                                <strong><?= e($duration !== '' ? $duration : eduV2Text('not_specified')) ?></strong>
                            </div>
                        </div>

                        <a href="<?= e($detailsUrl) ?>" class="education-v2-btn">
                            <?= e(eduV2Text('details')) ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>