<?php
// PUBLIC_HOME_MULTILANG_V1

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/language.php';

$pageTitle = t('home');

function homeTableExists(PDO $pdo, string $table): bool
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

function homeFetchAll(PDO $pdo, string $sql): array
{
    try {
        return $pdo->query($sql)->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

function homeCount(PDO $pdo, string $table, string $where = ''): int
{
    if (!homeTableExists($pdo, $table)) {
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

function homeSetting(PDO $pdo): array
{
    if (!homeTableExists($pdo, 'settings')) {
        return [];
    }

    try {
        $stmt = $pdo->query("SELECT * FROM settings WHERE id = 1 LIMIT 1");
        return $stmt->fetch() ?: [];
    } catch (Throwable $e) {
        return [];
    }
}

function homeDegreeLabel(?string $value): string
{
    return match ((string)$value) {
        'bachelor' => t('bachelor'),
        'master' => t('master'),
        'phd' => t('phd'),
        'other' => t('other'),
        default => t('not_specified'),
    };
}

function homeStudyFormLabel(?string $value): string
{
    return match ((string)$value) {
        'full_time' => t('full_time'),
        'part_time' => t('part_time'),
        'distance' => t('distance'),
        'other' => t('other'),
        default => t('not_specified'),
    };
}

$settings = homeSetting($pdo);

$siteName = $settings['site_name'] ?? 'Сайт вуза';
$siteDescription = $settings['site_description'] ?? 'Официальный сайт высшего учебного заведения';

$specialties = homeTableExists($pdo, 'specialties')
    ? homeFetchAll($pdo, "
        SELECT
            id,
            title,
            slug,
            code,
            degree,
            study_form,
            duration,
            description
        FROM specialties
        WHERE status = 'active'
        ORDER BY sort_order ASC, id DESC
        LIMIT 6
    ")
    : [];

$latestNews = homeTableExists($pdo, 'news')
    ? homeFetchAll($pdo, "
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
        ORDER BY id DESC
        LIMIT 3
    ")
    : [];

$latestArticles = homeTableExists($pdo, 'articles')
    ? homeFetchAll($pdo, "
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
        ORDER BY id DESC
        LIMIT 3
    ")
    : [];

$announcements = homeTableExists($pdo, 'announcements')
    ? homeFetchAll($pdo, "
        SELECT
            id,
            title,
            slug,
            short_description,
            is_important,
            start_date,
            end_date
        FROM announcements
        WHERE status = 'published'
        ORDER BY is_important DESC, id DESC
        LIMIT 4
    ")
    : [];

$stats = [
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
                <p class="hero-label"><?= e(t('official_site')) ?></p>

                <h1><?= e($siteName) ?></h1>

                <p><?= e($siteDescription) ?></p>

                <div class="hero-actions">
                    <a href="<?= appUrl('pages/specialties.php') ?>" class="btn btn-primary">
                        <?= e(t('specialties')) ?>
                    </a>

                    <a href="<?= appUrl('pages/page.php?slug=pravila-priema') ?>" class="btn btn-outline">
                        <?= e(t('admission_rules')) ?>
                    </a>
                </div>
            </div>

            <div class="home-hero-card">
                <h3><?= e(t('quick_access')) ?></h3>

                <div class="quick-link-grid">
                    <a href="<?= appUrl('pages/news.php') ?>"><?= e(t('news')) ?></a>
                    <a href="<?= appUrl('pages/articles.php') ?>"><?= e(t('articles')) ?></a>
                    <a href="<?= appUrl('pages/announcements.php') ?>"><?= e(t('announcements')) ?></a>
                    <a href="<?= appUrl('pages/specialties.php') ?>"><?= e(t('specialties')) ?></a>
                    <a href="<?= appUrl('pages/gallery.php') ?>"><?= e(t('gallery')) ?></a>
                    <a href="<?= appUrl('pages/contact.php') ?>"><?= e(t('contacts')) ?></a>
                </div>
            </div>
        </div>
    </section>

    <section class="home-stats-section">
        <div class="container">
            <div class="home-stats-grid home-stats-grid-four">
                <div class="home-stat-card">
                    <strong><?= (int)$stats['specialties'] ?></strong>
                    <span><?= e(t('specialties')) ?></span>
                </div>

                <div class="home-stat-card">
                    <strong><?= (int)$stats['news'] ?></strong>
                    <span><?= e(t('news')) ?></span>
                </div>

                <div class="home-stat-card">
                    <strong><?= (int)$stats['articles'] ?></strong>
                    <span><?= e(t('articles')) ?></span>
                </div>

                <div class="home-stat-card">
                    <strong><?= (int)$stats['announcements'] ?></strong>
                    <span><?= e(t('announcements')) ?></span>
                </div>
            </div>
        </div>
    </section>

    <section class="home-section">
        <div class="container">
            <div class="home-section-header">
                <div>
                    <p class="section-label"><?= e(t('for_applicants')) ?></p>
                    <h2><?= e(t('specialties')) ?></h2>
                    <p><?= e(t('educational_programs')) ?></p>
                </div>

                <a href="<?= appUrl('pages/specialties.php') ?>" class="section-more-link">
                    <?= e(t('all_specialties')) ?>
                </a>
            </div>

            <?php if (empty($specialties)): ?>
                <div class="empty-public-box">
                    <?= e(t('no_specialties')) ?>
                </div>
            <?php else: ?>
                <div class="home-specialty-list">
                    <?php foreach ($specialties as $specialty): ?>
                        <article class="home-specialty-item">
                            <div class="home-specialty-code">
                                <?= !empty($specialty['code']) ? e($specialty['code']) : e(t('no_code')) ?>
                            </div>

                            <h4>
                                <a href="<?= appUrl('pages/specialty-details.php?slug=' . urlencode($specialty['slug'])) ?>">
                                    <?= e($specialty['title']) ?>
                                </a>
                            </h4>

                            <div class="home-specialty-meta">
                                <span><?= e(homeDegreeLabel($specialty['degree'] ?? null)) ?></span>
                                <span><?= e(homeStudyFormLabel($specialty['study_form'] ?? null)) ?></span>

                                <?php if (!empty($specialty['duration'])): ?>
                                    <span><?= e($specialty['duration']) ?></span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($specialty['description'])): ?>
                                <p><?= e(mb_substr(strip_tags($specialty['description']), 0, 140)) ?>...</p>
                            <?php endif; ?>

                            <a href="<?= appUrl('pages/specialty-details.php?slug=' . urlencode($specialty['slug'])) ?>" class="read-more">
                                <?= e(t('details')) ?>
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
                    <p class="section-label"><?= e(t('news')) ?></p>
                    <h2><?= e(t('latest_news')) ?></h2>
                    <p><?= e(t('latest_news_description')) ?></p>
                </div>

                <a href="<?= appUrl('pages/news.php') ?>" class="section-more-link">
                    <?= e(t('all_news')) ?>
                </a>
            </div>

            <?php if (empty($latestNews)): ?>
                <div class="empty-public-box">
                    <?= e(t('no_news')) ?>
                </div>
            <?php else: ?>
                <div class="news-grid">
                    <?php foreach ($latestNews as $item): ?>
                        <article class="news-card">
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
                                    <?= e(t('read_more')) ?>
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
                    <p class="section-label"><?= e(t('announcements')) ?></p>
                    <h2><?= e(t('important_announcements')) ?></h2>
                    <p><?= e(t('announcements_description')) ?></p>
                </div>

                <a href="<?= appUrl('pages/announcements.php') ?>" class="section-more-link">
                    <?= e(t('all_announcements')) ?>
                </a>
            </div>

            <?php if (empty($announcements)): ?>
                <div class="empty-public-box">
                    <?= e(t('no_announcements')) ?>
                </div>
            <?php else: ?>
                <div class="home-announcement-grid">
                    <?php foreach ($announcements as $item): ?>
                        <article class="home-announcement-card">
                            <h3>
                                <a href="<?= appUrl('pages/announcement-details.php?slug=' . urlencode($item['slug'])) ?>">
                                    <?= e($item['title']) ?>
                                </a>
                            </h3>

                            <?php if (!empty($item['short_description'])): ?>
                                <p><?= e($item['short_description']) ?></p>
                            <?php endif; ?>

                            <a href="<?= appUrl('pages/announcement-details.php?slug=' . urlencode($item['slug'])) ?>" class="read-more">
                                <?= e(t('details')) ?>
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
                    <p class="section-label"><?= e(t('articles')) ?></p>
                    <h2><?= e(t('latest_articles')) ?></h2>
                    <p><?= e(t('articles_description')) ?></p>
                </div>

                <a href="<?= appUrl('pages/articles.php') ?>" class="section-more-link">
                    <?= e(t('all_articles')) ?>
                </a>
            </div>

            <?php if (empty($latestArticles)): ?>
                <div class="empty-public-box">
                    <?= e(t('no_articles')) ?>
                </div>
            <?php else: ?>
                <div class="news-grid">
                    <?php foreach ($latestArticles as $item): ?>
                        <article class="news-card">
                            <div class="news-card-body">
                                <div class="news-meta">
                                    <span><?= e($item['published_at'] ? date('d.m.Y', strtotime($item['published_at'])) : '') ?></span>
                                    <span><?= (int)$item['views'] ?> просмотров</span>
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
                                    <?= e(t('read_more')) ?>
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