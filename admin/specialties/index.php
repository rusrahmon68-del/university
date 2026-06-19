<?php
// SPECIALTIES_STANDALONE_INDEX_V1

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Специальности';

function degreeLabel(?string $value): string
{
    return match ((string)$value) {
        'bachelor' => 'Бакалавриат',
        'master' => 'Магистратура',
        'phd' => 'PhD / Докторантура',
        'other' => 'Другое',
        default => '—',
    };
}

function studyFormLabel(?string $value): string
{
    return match ((string)$value) {
        'full_time' => 'Очная',
        'part_time' => 'Заочная',
        'distance' => 'Дистанционная',
        'other' => 'Другое',
        default => '—',
    };
}

function statusLabel(?string $value): string
{
    return match ((string)$value) {
        'active' => 'Активна',
        'inactive' => 'Отключена',
        default => '—',
    };
}

$specialties = [];

try {
    $stmt = $pdo->query("
        SELECT
            id,
            title,
            slug,
            code,
            degree,
            study_form,
            duration,
            description,
            status,
            sort_order
        FROM specialties
        ORDER BY sort_order ASC, id DESC
    ");

    $specialties = $stmt->fetchAll();
} catch (Throwable $e) {
    $specialties = [];
}

$flash = function_exists('adminGetFlash') ? adminGetFlash() : null;

require_once __DIR__ . '/../includes/header.php';
?>

<?php if ($flash): ?>
    <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-danger' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Специальности</h2>
            <p>Управление образовательными программами без факультетов и кафедр.</p>
        </div>

        <a href="<?= appUrl('admin/specialties/create.php') ?>" class="btn-admin btn-primary-admin">
            Добавить специальность
        </a>
    </div>

    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Специальность</th>
                    <th>Код</th>
                    <th>Уровень</th>
                    <th>Форма</th>
                    <th>Срок</th>
                    <th>Статус</th>
                    <th>Сорт.</th>
                    <th>Действия</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($specialties)): ?>
                    <tr>
                        <td colspan="9" class="empty-table">
                            Специальности пока не добавлены.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($specialties as $item): ?>
                    <tr>
                        <td><?= (int)$item['id'] ?></td>

                        <td>
                            <strong><?= e($item['title']) ?></strong>
                            <div><code><?= e($item['slug']) ?></code></div>

                            <?php if (!empty($item['description'])): ?>
                                <div class="table-muted">
                                    <?= e(mb_substr(strip_tags($item['description']), 0, 120)) ?>...
                                </div>
                            <?php endif; ?>
                        </td>

                        <td><?= e($item['code'] ?? '—') ?></td>
                        <td><?= e(degreeLabel($item['degree'] ?? null)) ?></td>
                        <td><?= e(studyFormLabel($item['study_form'] ?? null)) ?></td>
                        <td><?= e($item['duration'] ?? '—') ?></td>

                        <td>
                            <span class="status-badge status-<?= e($item['status'] ?? 'active') ?>">
                                <?= e(statusLabel($item['status'] ?? null)) ?>
                            </span>
                        </td>

                        <td><?= (int)($item['sort_order'] ?? 0) ?></td>

                        <td>
                            <div class="table-actions">
                                <a
                                    href="<?= appUrl('pages/specialty-details.php?slug=' . urlencode($item['slug'])) ?>"
                                    class="btn-small btn-view"
                                    target="_blank"
                                >
                                    Смотреть
                                </a>

                                <a
                                    href="<?= appUrl('admin/specialties/edit.php?id=' . (int)$item['id']) ?>"
                                    class="btn-small btn-edit"
                                >
                                    Изменить
                                </a>

                                <form
                                    method="post"
                                    action="<?= appUrl('admin/specialties/delete.php') ?>"
                                    onsubmit="return confirm('Удалить эту специальность?');"
                                >
                                    <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">

                                    <button type="submit" class="btn-small btn-delete">
                                        Удалить
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
