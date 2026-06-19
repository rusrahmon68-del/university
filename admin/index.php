<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$pageTitle = 'Панель управления';

require_once __DIR__ . '/includes/header.php';

function adminSafeCount(PDO $pdo, string $table): int
{
    $allowedTables = [
        'pages',
        'menus',
        'menu_items',
        'users',
        'news',
        'articles',
        'announcements',
        'faculties',
        'departments',
        'specialties',
    ];

    if (!in_array($table, $allowedTables, true)) {
        return 0;
    }

    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM {$table}");
        return (int)$stmt->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}

$stats = [
    'pages' => adminSafeCount($pdo, 'pages'),
    'menus' => adminSafeCount($pdo, 'menus'),
    'menu_items' => adminSafeCount($pdo, 'menu_items'),
    'users' => adminSafeCount($pdo, 'users'),
    'news' => adminSafeCount($pdo, 'news'),
    'articles' => adminSafeCount($pdo, 'articles'),
    'announcements' => adminSafeCount($pdo, 'announcements'),
    'faculties' => adminSafeCount($pdo, 'faculties'),
    'departments' => adminSafeCount($pdo, 'departments'),
    'specialties' => adminSafeCount($pdo, 'specialties'),
];
?>

<div class="dashboard-grid">
    <div class="stat-card">
        <span>Страницы</span>
        <strong><?= $stats['pages'] ?></strong>
    </div>

    <div class="stat-card">
        <span>Новости</span>
        <strong><?= $stats['news'] ?></strong>
    </div>

    <div class="stat-card">
        <span>Статьи</span>
        <strong><?= $stats['articles'] ?></strong>
    </div>

    <div class="stat-card">
        <span>Объявления</span>
        <strong><?= $stats['announcements'] ?></strong>
    </div>

    <div class="stat-card">
        <span>Специальности</span>
        <strong><?= $stats['specialties'] ?></strong>
    </div>

    <div class="stat-card">
        <span>Пользователи</span>
        <strong><?= $stats['users'] ?></strong>
    </div>
</div>

<section class="admin-panel-card">
    <h2>Панель управления сайтом</h2>
    <p>
        Здесь находится основное управление сайтом вуза: страницы, новости,
        статьи, объявления, меню, специальности и настройки.
    </p>

    <div class="quick-actions">
        <a href="<?= appUrl('admin/pages/index.php') ?>" class="btn-admin btn-primary-admin">Страницы</a>
        <a href="<?= appUrl('admin/news/index.php') ?>" class="btn-admin btn-secondary-admin">Новости</a>
        <a href="<?= appUrl('admin/articles/index.php') ?>" class="btn-admin btn-secondary-admin">Статьи</a>
        <a href="<?= appUrl('admin/announcements/index.php') ?>" class="btn-admin btn-secondary-admin">Объявления</a>
        <a href="<?= appUrl('admin/specialties/index.php') ?>" class="btn-admin btn-secondary-admin">Специальности</a>
        <a href="/web/admin/leadership/index.php">Руководство</a>
        <a href="<?= appUrl('admin/menu-items/index.php') ?>" class="btn-admin btn-light-admin">Пункты меню</a>
        <a href="<?= appUrl('admin/settings/index.php') ?>" class="btn-admin btn-light-admin">Настройки</a>
        <a href="<?= appUrl() ?>" class="btn-admin btn-light-admin" target="_blank">Открыть сайт</a>
        <a href="home-images.php" class="admin-menu-link">
    Фото главной
</a>
    </div>
</section>

<section class="admin-panel-card admin-module-panel">
    <div class="admin-section-header">
        <div>
            <h2>Специальности</h2>
            <p>Быстрое управление специальностями.</p>
        </div>
    </div>

    <div class="admin-module-grid">

        <a href="<?= appUrl('admin/specialties/index.php') ?>" class="admin-module-card">
            <strong>Специальности</strong>
            <a href="leadership/index.php" class="btn btn-dark">Руководство</a>
            <span>Образовательные программы и формы обучения</span>
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>