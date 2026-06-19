<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

function homeSpecialtyDegreeLabel(string $degree): string
{
    return match ($degree) {
        'bachelor' => 'Бакалавриат',
        'master' => 'Магистратура',
        'phd' => 'PhD / Докторантура',
        default => $degree,
    };
}

function homeSpecialtyStudyFormLabel(string $form): string
{
    return match ($form) {
        'full_time' => 'Очная',
        'part_time' => 'Заочная',
        'distance' => 'Дистанционная',
        default => $form,
    };
}

function homeFetchAll(PDO $pdo, string $sql): array
{
    try {
        return $pdo->query($sql)->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

function homeFetchOne(PDO $pdo, string $sql): array
{
    try {
        $row = $pdo->query($sql)->fetch();
        return $row ?: [];
    } catch (Throwable $e) {
        return [];
    }
}

function homeCount(PDO $pdo, string $table, string $where = ''): int
{
    $allowedTables = [
        'faculties',
        'departments',
        'specialties',
        'news',
        'articles',
        'announcements',
    ];

    if (!in_array($table, $allowedTables, true)) {
        return 0;
    }

    try {
        $sql = "SELECT COUNT(*) FROM {$table}";

        if ($where !== '') {
            $sql .= " WHERE {$where}";
        }

        return (int)$pdo->query($sql)->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}

$settings = homeFetchOne($pdo, "
    SELECT *
    FROM settings
    WHERE id = 1
    LIMIT 1
");

$pageTitle = $settings['site_name'] ?? 'Сайт вуза';
$metaDescription = $settings['site_description'] ?? 'Официальный сайт высшего учебного заведения';

$latestNews = homeFetchAll($pdo, "
    SELECT
        id,
        title,
        slug,
        short_description,
        image,
        views,
        published_at
    FROM news
    WHERE status = 'published'
      AND (published_at IS NULL OR published_at <= NOW())
    ORDER BY published_at DESC, id DESC
    LIMIT 3
");

$latestArticles = homeFetchAll($pdo, "
    SELECT
        id,
        title,
        slug,
        short_description,
        image,
        author_name,
        views,
        published_at
    FROM articles
    WHERE status = 'published'
      AND (published_at IS NULL OR published_at <= NOW())
    ORDER BY published_at DESC, id DESC
    LIMIT 3
");

$importantAnnouncements = homeFetchAll($pdo, "
    SELECT
        id,
        title,
        slug,
        short_description,
        is_important,
        start_date,
        end_date,
        views
    FROM announcements
    WHERE status = 'published'
      AND (start_date IS NULL OR start_date <= CURDATE())
      AND (end_date IS NULL OR end_date >= CURDATE())
    ORDER BY is_important DESC, start_date DESC, id DESC
    LIMIT 5
");

$faculties = homeFetchAll($pdo, "
    SELECT
        id,
        title,
        slug,
        description,
        image,
        dean_name
    FROM faculties
    WHERE status = 'active'
    ORDER BY id DESC
    LIMIT 3
");

$departments = homeFetchAll($pdo, "
    SELECT
        d.id,
        d.title,
        d.slug,
        d.description,
        d.head_name,
        f.title AS faculty_title,
        f.slug AS faculty_slug
    FROM departments d
    INNER JOIN faculties f ON f.id = d.faculty_id
    WHERE d.status = 'active'
      AND f.status = 'active'
    ORDER BY d.id DESC
    LIMIT 4
");

$specialties = homeFetchAll($pdo, "
    SELECT
        s.id,
        s.title,
        s.slug,
        s.code,
        s.degree,
        s.study_form,
        s.duration,
        s.description,
        f.title AS faculty_title,
        f.slug AS faculty_slug,
        d.title AS department_title,
        d.slug AS department_slug
    FROM specialties s
    INNER JOIN faculties f ON f.id = s.faculty_id
    LEFT JOIN departments d ON d.id = s.department_id
    WHERE s.status = 'active'
      AND f.status = 'active'
    ORDER BY s.id DESC
    LIMIT 4
");

$stats = [
    'faculties' => homeCount($pdo, 'faculties', "status = 'active'"),
    'departments' => homeCount($pdo, 'departments', "status = 'active'"),
    'specialties' => homeCount($pdo, 'specialties', "status = 'active'"),
    'news' => homeCount($pdo, 'news', "status = 'published'"),
    'articles' => homeCount($pdo, 'articles', "status = 'published'"),
    'announcements' => homeCount($pdo, 'announcements', "status = 'published'"),
];

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="home-hero">
        <div class="container home-hero-inner">
            <div class="home-hero-content">
                <p class="hero-label">Официальный сайт вуза</p>

                <h1>
                    <?= e($settings['site_name'] ?? 'Сайт высшего учебного заведения') ?>
                </h1>

                <p>
                    <?= e($settings['site_description'] ?? 'Новости, статьи, объявления, страницы о вузе, факультеты, кафедры, специальности и информация для абитуриентов.') ?>
                </p>

                <div class="hero-actions">
                    <a href="<?= appUrl('pages/specialties.php') ?>" class="btn btn-primary">
                        Выбрать специальность
                    </a>

                    <a href="<?= appUrl('pages/faculties.php') ?>" class="btn btn-outline">
                        Факультеты
                    </a>
                </div>
            </div>

            <div class="home-hero-card">
                <h3>Быстрый доступ</h3>

                <div class="quick-link-grid">
                    <a href="<?= appUrl('pages/news.php') ?>">Новости</a>
                    <a href="<?= appUrl('pages/articles.php') ?>">Статьи</a>
                    <a href="<?= appUrl('pages/announcements.php') ?>">Объявления</a>
                    <a href="<?= appUrl('pages/faculties.php') ?>">Факультеты</a>
                    <a href="<?= appUrl('pages/departments.php') ?>">Кафедры</a>
                    <a href="<?= appUrl('pages/specialties.php') ?>">Специальности</a>
                </div>
            </div>
        </div>
    </section>

    <section class="home-stats-section">
        <div class="container">
            <div class="home-stats-grid home-stats-grid-six">
                <div class="home-stat-card">
                    <strong><?= (int)$stats['faculties'] ?></strong>
                    <span>Факультетов</span>
                </div>

                <div class="home-stat-card">
                    <strong><?= (int)$stats['departments'] ?></strong>
                    <span>Кафедр</span>
                </div>

                <div class="home-stat-card">
                    <strong><?= (int)$stats['specialties'] ?></strong>
                    <span>Специальностей</span>
                </div>

                <div class="home-stat-card">
                    <strong><?= (int)$stats['news'] ?></strong>
                    <span>Новостей</span>
                </div>

                <div class="home-stat-card">
                    <strong><?= (int)$stats['articles'] ?></strong>
                    <span>Статей</span>
                </div>

                <div class="home-stat-card">
                    <strong><?= (int)$stats['announcements'] ?></strong>
                    <span>Объявлений</span>
                </div>
            </div>
        </div>
    </section>

    <section class="home-section home-academic-section">
        <div class="container">
            <div class="home-section-header">
                <div>
                    <p class="section-label">Структура вуза</p>
                    <h2>Факультеты университета</h2>
                    <p>Основные факультеты, направления подготовки и учебная структура.</p>
                </div>

                <a href="<?= appUrl('pages/faculties.php') ?>" class="section-more-link">
                    Все факультеты
                </a>
            </div>

            <?php if (empty($faculties)): ?>
                <div class="empty-public-box">
                    Факультеты пока не добавлены.
                </div>
            <?php else: ?>
                <div class="home-faculty-grid">
                    <?php foreach ($faculties as $faculty): ?>
                        <article class="home-faculty-card">
                            <a href="<?= appUrl('pages/faculty-details.php?slug=' . urlencode($faculty['slug'])) ?>" class="home-faculty-image">
                                <?php if (!empty($faculty['image'])): ?>
                                    <img
                                        src="<?= appUrl('assets/uploads/faculties/' . $faculty['image']) ?>"
                                        alt="<?= e($faculty['title']) ?>"
                                    >
                                <?php else: ?>
                                    <div class="home-faculty-placeholder">F</div>
                                <?php endif; ?>
                            </a>

                            <div class="home-faculty-body">
                                <h3>
                                    <a href="<?= appUrl('pages/faculty-details.php?slug=' . urlencode($faculty['slug'])) ?>">
                                        <?= e($faculty['title']) ?>
                                    </a>
                                </h3>

                                <?php if (!empty($faculty['dean_name'])): ?>
                                    <div class="home-faculty-dean">
                                        Декан: <?= e($faculty['dean_name']) ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($faculty['description'])): ?>
                                    <p>
                                        <?= e(mb_substr(strip_tags($faculty['description']), 0, 150)) ?>...
                                    </p>
                                <?php endif; ?>

                                <a href="<?= appUrl('pages/faculty-details.php?slug=' . urlencode($faculty['slug'])) ?>" class="read-more">
                                    Подробнее
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="home-section">
        <div class="container">
            <div class="home-section-header">
                <div>
                    <p class="section-label">Кафедры и специальности</p>
                    <h2>Учебные подразделения</h2>
                    <p>Кафедры и образовательные программы, доступные для поступающих.</p>
                </div>

                <div class="home-section-actions">
                    <a href="<?= appUrl('pages/departments.php') ?>" class="section-more-link">
                        Все кафедры
                    </a>

                    <a href="<?= appUrl('pages/specialties.php') ?>" class="section-more-link">
                        Все специальности
                    </a>
                </div>
            </div>

            <div class="home-structure-grid">
                <div class="home-structure-column">
                    <h3>Кафедры</h3>

                    <?php if (empty($departments)): ?>
                        <div class="empty-public-box">
                            Кафедры пока не добавлены.
                        </div>
                    <?php else: ?>
                        <div class="home-department-list">
                            <?php foreach ($departments as $department): ?>
                                <article class="home-department-item">
                                    <div>
                                        <span><?= e($department['faculty_title']) ?></span>

                                        <h4>
                                            <a href="<?= appUrl('pages/department-details.php?slug=' . urlencode($department['slug'])) ?>">
                                                <?= e($department['title']) ?>
                                            </a>
                                        </h4>

                                        <?php if (!empty($department['head_name'])): ?>
                                            <p>Заведующий: <?= e($department['head_name']) ?></p>
                                        <?php endif; ?>
                                    </div>

                                    <a href="<?= appUrl('pages/department-details.php?slug=' . urlencode($department['slug'])) ?>" class="mini-link">
                                        →
                                    </a>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="home-structure-column">
                    <h3>Специальности</h3>

                    <?php if (empty($specialties)): ?>
                        <div class="empty-public-box">
                            Специальности пока не добавлены.
                        </div>
                    <?php else: ?>
                        <div class="home-specialty-list">
                            <?php foreach ($specialties as $specialty): ?>
                                <article class="home-specialty-item">
                                    <div class="home-specialty-code">
                                        <?= !empty($specialty['code']) ? e($specialty['code']) : 'Без кода' ?>
                                    </div>

                                    <h4>
                                        <a href="<?= appUrl('pages/specialty-details.php?slug=' . urlencode($specialty['slug'])) ?>">
                                            <?= e($specialty['title']) ?>
                                        </a>
                                    </h4>

                                    <div class="home-specialty-meta">
                                        <span><?= e(homeSpecialtyDegreeLabel($specialty['degree'])) ?></span>
                                        <span><?= e(homeSpecialtyStudyFormLabel($specialty['study_form'])) ?></span>

                                        <?php if (!empty($specialty['duration'])): ?>
                                            <span><?= e($specialty['duration']) ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <p><?= e($specialty['faculty_title']) ?></p>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="home-section home-light-section">
        <div class="container">
            <div class="home-section-header">
                <div>
                    <p class="section-label">Новости</p>
                    <h2>Последние новости</h2>
                    <p>Актуальные события и материалы из жизни университета.</p>
                </div>

                <a href="<?= appUrl('pages/news.php') ?>" class="section-more-link">
                    Все новости
                </a>
            </div>

            <?php if (empty($latestNews)): ?>
                <div class="empty-public-box">
                    Новости пока не опубликованы.
                </div>
            <?php else: ?>
                <div class="news-grid">
                    <?php foreach ($latestNews as $item): ?>
                        <article class="news-card">
                            <a href="<?= appUrl('pages/news-details.php?slug=' . urlencode($item['slug'])) ?>" class="news-image-link">
                                <?php if (!empty($item['image'])): ?>
                                    <img
                                        src="<?= appUrl('assets/uploads/news/' . $item['image']) ?>"
                                        alt="<?= e($item['title']) ?>"
                                    >
                                <?php else: ?>
                                    <div class="news-placeholder">U</div>
                                <?php endif; ?>
                            </a>

                            <div class="news-card-body">
                                <div class="news-meta">
                                    <span><?= e($item['published_at'] ? date('d.m.Y', strtotime($item['published_at'])) : '') ?></span>
                                    <span><?= (int)$item['views'] ?> просмотров</span>
                                </div>

                                <h2>
                                    <a href="<?= appUrl('pages/news-details.php?slug=' . urlencode($item['slug'])) ?>">
                                        <?= e($item['title']) ?>
                                    </a>
                                </h2>

                                <?php if (!empty($item['short_description'])): ?>
                                    <p><?= e($item['short_description']) ?></p>
                                <?php endif; ?>

                                <a href="<?= appUrl('pages/news-details.php?slug=' . urlencode($item['slug'])) ?>" class="read-more">
                                    Читать далее
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="home-section">
        <div class="container">
            <div class="home-section-header">
                <div>
                    <p class="section-label">Объявления</p>
                    <h2>Важные объявления</h2>
                    <p>Информация для студентов, преподавателей, сотрудников и абитуриентов.</p>
                </div>

                <a href="<?= appUrl('pages/announcements.php') ?>" class="section-more-link">
                    Все объявления
                </a>
            </div>

            <?php if (empty($importantAnnouncements)): ?>
                <div class="empty-public-box">
                    Объявления пока не опубликованы.
                </div>
            <?php else: ?>
                <div class="home-announcement-grid">
                    <?php foreach ($importantAnnouncements as $item): ?>
                        <article class="home-announcement-card <?= (int)$item['is_important'] === 1 ? 'is-important' : '' ?>">
                            <div class="announcement-meta">
                                <?php if ((int)$item['is_important'] === 1): ?>
                                    <span class="important-public-badge">Важное</span>
                                <?php endif; ?>

                                <?php if (!empty($item['start_date'])): ?>
                                    <span>С <?= e(date('d.m.Y', strtotime($item['start_date']))) ?></span>
                                <?php endif; ?>

                                <?php if (!empty($item['end_date'])): ?>
                                    <span>До <?= e(date('d.m.Y', strtotime($item['end_date']))) ?></span>
                                <?php endif; ?>
                            </div>

                            <h3>
                                <a href="<?= appUrl('pages/announcement-details.php?slug=' . urlencode($item['slug'])) ?>">
                                    <?= e($item['title']) ?>
                                </a>
                            </h3>

                            <?php if (!empty($item['short_description'])): ?>
                                <p><?= e($item['short_description']) ?></p>
                            <?php endif; ?>

                            <a href="<?= appUrl('pages/announcement-details.php?slug=' . urlencode($item['slug'])) ?>" class="read-more">
                                Подробнее
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="home-section home-light-section">
        <div class="container">
            <div class="home-section-header">
                <div>
                    <p class="section-label">Статьи</p>
                    <h2>Последние статьи</h2>
                    <p>Полезные материалы, аналитика и публикации университета.</p>
                </div>

                <a href="<?= appUrl('pages/articles.php') ?>" class="section-more-link">
                    Все статьи
                </a>
            </div>

            <?php if (empty($latestArticles)): ?>
                <div class="empty-public-box">
                    Статьи пока не опубликованы.
                </div>
            <?php else: ?>
                <div class="news-grid">
                    <?php foreach ($latestArticles as $item): ?>
                        <article class="news-card">
                            <a href="<?= appUrl('pages/article-details.php?slug=' . urlencode($item['slug'])) ?>" class="news-image-link">
                                <?php if (!empty($item['image'])): ?>
                                    <img
                                        src="<?= appUrl('assets/uploads/articles/' . $item['image']) ?>"
                                        alt="<?= e($item['title']) ?>"
                                    >
                                <?php else: ?>
                                    <div class="news-placeholder">A</div>
                                <?php endif; ?>
                            </a>

                            <div class="news-card-body">
                                <div class="news-meta">
                                    <span><?= e($item['published_at'] ? date('d.m.Y', strtotime($item['published_at'])) : '') ?></span>
                                    <span><?= (int)$item['views'] ?> просмотров</span>

                                    <?php if (!empty($item['author_name'])): ?>
                                        <span><?= e($item['author_name']) ?></span>
                                    <?php endif; ?>
                                </div>

                                <h2>
                                    <a href="<?= appUrl('pages/article-details.php?slug=' . urlencode($item['slug'])) ?>">
                                        <?= e($item['title']) ?>
                                    </a>
                                </h2>

                                <?php if (!empty($item['short_description'])): ?>
                                    <p><?= e($item['short_description']) ?></p>
                                <?php endif; ?>

                                <a href="<?= appUrl('pages/article-details.php?slug=' . urlencode($item['slug'])) ?>" class="read-more">
                                    Читать далее
                                </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>