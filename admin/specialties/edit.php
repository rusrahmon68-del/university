<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Редактировать специальность';

function specialtyMakeSlug(string $text): string
{
    if (function_exists('makeSlug')) {
        return makeSlug($text);
    }

    $text = mb_strtolower(trim($text));

    $map = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd',
        'е' => 'e', 'ё' => 'e', 'ж' => 'zh', 'з' => 'z', 'и' => 'i',
        'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n',
        'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't',
        'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'c', 'ч' => 'ch',
        'ш' => 'sh', 'щ' => 'sch', 'ъ' => '', 'ы' => 'y', 'ь' => '',
        'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
    ];

    $text = strtr($text, $map);
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
    $text = trim((string)$text, '-');

    return $text !== '' ? $text : 'specialty-' . time();
}

function specialtySlugExists(PDO $pdo, string $slug, ?int $exceptId = null): bool
{
    if ($exceptId !== null) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM specialties WHERE slug = :slug AND id != :id");
        $stmt->execute([
            'slug' => $slug,
            'id' => $exceptId,
        ]);

        return (int)$stmt->fetchColumn() > 0;
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM specialties WHERE slug = :slug");
    $stmt->execute([
        'slug' => $slug,
    ]);

    return (int)$stmt->fetchColumn() > 0;
}

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Специальность не найдена.');
    header('Location: ' . appUrl('admin/specialties/index.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM specialties WHERE id = :id LIMIT 1");
$stmt->execute([
    'id' => $id,
]);

$specialty = $stmt->fetch();

if (!$specialty) {
    adminSetFlash('danger', 'Специальность не найдена.');
    header('Location: ' . appUrl('admin/specialties/index.php'));
    exit;
}

$errors = [];

$form = [
    'title' => $specialty['title'] ?? '',
    'slug' => $specialty['slug'] ?? '',
    'code' => $specialty['code'] ?? '',
    'degree' => $specialty['degree'] ?? 'bachelor',
    'study_form' => $specialty['study_form'] ?? 'full_time',
    'duration' => $specialty['duration'] ?? '',
    'description' => $specialty['description'] ?? '',
    'status' => $specialty['status'] ?? 'active',
    'sort_order' => (string)($specialty['sort_order'] ?? '0'),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['title'] = trim($_POST['title'] ?? '');
    $form['slug'] = trim($_POST['slug'] ?? '');
    $form['code'] = trim($_POST['code'] ?? '');
    $form['degree'] = trim($_POST['degree'] ?? 'bachelor');
    $form['study_form'] = trim($_POST['study_form'] ?? 'full_time');
    $form['duration'] = trim($_POST['duration'] ?? '');
    $form['description'] = trim($_POST['description'] ?? '');
    $form['status'] = trim($_POST['status'] ?? 'active');
    $form['sort_order'] = trim($_POST['sort_order'] ?? '0');

    if ($form['title'] === '') {
        $errors[] = 'Введите название специальности.';
    }

    if ($form['slug'] === '') {
        $form['slug'] = specialtyMakeSlug($form['title']);
    } else {
        $form['slug'] = specialtyMakeSlug($form['slug']);
    }

    if (specialtySlugExists($pdo, $form['slug'], $id)) {
        $errors[] = 'Такой slug уже существует.';
    }

    if (!in_array($form['degree'], ['bachelor', 'master', 'phd', 'other'], true)) {
        $errors[] = 'Некорректный уровень обучения.';
    }

    if (!in_array($form['study_form'], ['full_time', 'part_time', 'distance', 'other'], true)) {
        $errors[] = 'Некорректная форма обучения.';
    }

    if (!in_array($form['status'], ['active', 'inactive'], true)) {
        $errors[] = 'Некорректный статус.';
    }

    if (!is_numeric($form['sort_order'])) {
        $errors[] = 'Сортировка должна быть числом.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE specialties
            SET
                title = :title,
                slug = :slug,
                code = :code,
                degree = :degree,
                study_form = :study_form,
                duration = :duration,
                description = :description,
                status = :status,
                sort_order = :sort_order
            WHERE id = :id
        ");

        $stmt->execute([
            'title' => $form['title'],
            'slug' => $form['slug'],
            'code' => $form['code'] !== '' ? $form['code'] : null,
            'degree' => $form['degree'],
            'study_form' => $form['study_form'],
            'duration' => $form['duration'] !== '' ? $form['duration'] : null,
            'description' => $form['description'] !== '' ? $form['description'] : null,
            'status' => $form['status'],
            'sort_order' => (int)$form['sort_order'],
            'id' => $id,
        ]);

        adminSetFlash('success', 'Специальность успешно обновлена.');

        header('Location: ' . appUrl('admin/specialties/index.php'));
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Редактирование специальности</h2>
            <p>ID специальности: <?= (int)$id ?></p>
        </div>

        <a href="<?= appUrl('admin/specialties/index.php') ?>" class="btn-admin btn-light-admin">
            Назад
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="admin-form">
        <div class="form-grid">
            <div class="form-group">
                <label for="title">Название специальности *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="<?= e($form['title']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="slug">Slug</label>
                <input
                    type="text"
                    id="slug"
                    name="slug"
                    value="<?= e($form['slug']) ?>"
                >
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="code">Код специальности</label>
                <input
                    type="text"
                    id="code"
                    name="code"
                    value="<?= e($form['code']) ?>"
                >
            </div>

            <div class="form-group">
                <label for="duration">Срок обучения</label>
                <input
                    type="text"
                    id="duration"
                    name="duration"
                    value="<?= e($form['duration']) ?>"
                >
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="degree">Уровень обучения</label>
                <select id="degree" name="degree">
                    <option value="bachelor" <?= $form['degree'] === 'bachelor' ? 'selected' : '' ?>>Бакалавриат</option>
                    <option value="master" <?= $form['degree'] === 'master' ? 'selected' : '' ?>>Магистратура</option>
                    <option value="phd" <?= $form['degree'] === 'phd' ? 'selected' : '' ?>>PhD / Докторантура</option>
                    <option value="other" <?= $form['degree'] === 'other' ? 'selected' : '' ?>>Другое</option>
                </select>
            </div>

            <div class="form-group">
                <label for="study_form">Форма обучения</label>
                <select id="study_form" name="study_form">
                    <option value="full_time" <?= $form['study_form'] === 'full_time' ? 'selected' : '' ?>>Очная</option>
                    <option value="part_time" <?= $form['study_form'] === 'part_time' ? 'selected' : '' ?>>Заочная</option>
                    <option value="distance" <?= $form['study_form'] === 'distance' ? 'selected' : '' ?>>Дистанционная</option>
                    <option value="other" <?= $form['study_form'] === 'other' ? 'selected' : '' ?>>Другое</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Описание</label>
            <textarea id="description" name="description" rows="8"><?= e($form['description']) ?></textarea>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="status">Статус</label>
                <select id="status" name="status">
                    <option value="active" <?= $form['status'] === 'active' ? 'selected' : '' ?>>Активна</option>
                    <option value="inactive" <?= $form['status'] === 'inactive' ? 'selected' : '' ?>>Отключена</option>
                </select>
            </div>

            <div class="form-group">
                <label for="sort_order">Сортировка</label>
                <input
                    type="number"
                    id="sort_order"
                    name="sort_order"
                    value="<?= e($form['sort_order']) ?>"
                >
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-admin btn-primary-admin">
                Сохранить изменения
            </button>

            <a href="<?= appUrl('admin/specialties/index.php') ?>" class="btn-admin btn-light-admin">
                Отмена
            </a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>