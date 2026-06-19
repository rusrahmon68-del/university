<?php
// PUBLIC_404_V2_STABLE

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/language.php';

http_response_code(404);

$currentLang = currentLanguage();

if (!function_exists('notFoundV2Text')) {
    function notFoundV2Text(string $key): string
    {
        $lang = currentLanguage();

        $texts = [
            'page_title' => [
                'tg' => 'Саҳифа ёфт нашуд',
                'ru' => 'Страница не найдена',
                'en' => 'Page not found',
            ],
            'label' => [
                'tg' => 'Хатои 404',
                'ru' => 'Ошибка 404',
                'en' => 'Error 404',
            ],
            'title' => [
                'tg' => 'Саҳифаи дархостшуда ёфт нашуд',
                'ru' => 'Запрошенная страница не найдена',
                'en' => 'The requested page was not found',
            ],
            'description' => [
                'tg' => 'Эҳтимол саҳифа нест карда шудааст, суроға нодуруст ворид шудааст ё мавод ҳоло нашр нашудааст.',
                'ru' => 'Возможно, страница была удалена, адрес введён неправильно или материал пока не опубликован.',
                'en' => 'The page may have been removed, the address may be incorrect, or the content has not been published yet.',
            ],
            'home' => [
                'tg' => 'Ба саҳифаи асосӣ',
                'ru' => 'На главную',
                'en' => 'Back to home',
            ],
            'search' => [
                'tg' => 'Ҷустуҷӯ дар сомона',
                'ru' => 'Поиск по сайту',
                'en' => 'Search the site',
            ],
            'quick_links' => [
                'tg' => 'Истинодҳои зуд',
                'ru' => 'Быстрые ссылки',
                'en' => 'Quick links',
            ],
            'news' => [
                'tg' => 'Хабарҳо',
                'ru' => 'Новости',
                'en' => 'News',
            ],
            'education' => [
                'tg' => 'Таҳсилот',
                'ru' => 'Образование',
                'en' => 'Education',
            ],
            'documents' => [
                'tg' => 'Ҳуҷҷатҳо',
                'ru' => 'Документы',
                'en' => 'Documents',
            ],
            'contacts' => [
                'tg' => 'Тамос',
                'ru' => 'Контакты',
                'en' => 'Contacts',
            ],
        ];

        return $texts[$key][$lang] ?? $texts[$key]['ru'] ?? $key;
    }
}

$pageTitle = notFoundV2Text('page_title');

require_once __DIR__ . '/includes/header.php';
?>

<style>
.not-found-v2 {
    background: #edf1f2;
    padding: 44px 0 56px;
}

.not-found-v2-card {
    background:
        radial-gradient(circle at 82% 20%, rgba(154, 122, 63, 0.16), transparent 28%),
        linear-gradient(135deg, #ffffff 0%, #f7f8f6 100%);
    border: 1px solid #d9dee7;
    border-radius: 18px;
    padding: 44px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.not-found-v2-label {
    display: inline-flex;
    padding: 8px 14px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 13px;
    font-weight: 950;
    margin-bottom: 18px;
}

.not-found-v2-code {
    margin: 0 0 10px;
    color: #9a7a3f;
    font-size: clamp(72px, 12vw, 140px);
    line-height: 0.95;
    font-weight: 950;
    letter-spacing: -4px;
}

.not-found-v2-card h1 {
    max-width: 780px;
    margin: 0 0 16px;
    color: #24323a;
    font-size: clamp(34px, 4vw, 56px);
    line-height: 1.05;
    font-weight: 950;
}

.not-found-v2-card p {
    max-width: 760px;
    margin: 0 0 26px;
    color: #4b5d67;
    font-size: 17px;
    line-height: 1.75;
}

.not-found-v2-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 28px;
}

.not-found-v2-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 0 22px;
    border-radius: 9px;
    background: #9a7a3f;
    color: #ffffff !important;
    text-decoration: none !important;
    font-weight: 950;
    text-transform: uppercase;
    font-size: 13px;
}

.not-found-v2-btn.light {
    background: #ffffff;
    color: #765c32 !important;
    border: 1px solid #9a7a3f;
}

.not-found-v2-links {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 20px;
}

.not-found-v2-links h2 {
    margin: 0 0 14px;
    color: #24323a;
    font-size: 22px;
    font-weight: 950;
}

.not-found-v2-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 10px;
}

.not-found-v2-grid a {
    min-height: 44px;
    padding: 0 14px;
    border-radius: 10px;
    border: 1px solid #e5eaf2;
    background: #f7f8f6;
    color: #24323a !important;
    text-decoration: none !important;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-weight: 900;
}

.not-found-v2-grid a::after {
    content: '›';
    color: #9a7a3f;
    font-size: 24px;
}

@media (max-width: 760px) {
    .not-found-v2-card {
        padding: 28px;
    }

    .not-found-v2-grid {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 480px) {
    .not-found-v2-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<main class="not-found-v2">
    <div class="container">
        <section class="not-found-v2-card">
            <span class="not-found-v2-label">
                <?= e(notFoundV2Text('label')) ?>
            </span>

            <div class="not-found-v2-code">404</div>

            <h1><?= e(notFoundV2Text('title')) ?></h1>

            <p><?= e(notFoundV2Text('description')) ?></p>

            <div class="not-found-v2-actions">
                <a href="<?= appUrl('?lang=' . urlencode($currentLang)) ?>" class="not-found-v2-btn">
                    <?= e(notFoundV2Text('home')) ?>
                </a>

                <a href="<?= appUrl('pages/search.php?lang=' . urlencode($currentLang)) ?>" class="not-found-v2-btn light">
                    <?= e(notFoundV2Text('search')) ?>
                </a>
            </div>

            <div class="not-found-v2-links">
                <h2><?= e(notFoundV2Text('quick_links')) ?></h2>

                <div class="not-found-v2-grid">
                    <a href="<?= appUrl('pages/news.php?lang=' . urlencode($currentLang)) ?>">
                        <?= e(notFoundV2Text('news')) ?>
                    </a>

                    <a href="<?= appUrl('pages/specialties.php?lang=' . urlencode($currentLang)) ?>">
                        <?= e(notFoundV2Text('education')) ?>
                    </a>

                    <a href="<?= appUrl('pages/documents.php?lang=' . urlencode($currentLang)) ?>">
                        <?= e(notFoundV2Text('documents')) ?>
                    </a>

                    <a href="<?= appUrl('pages/contact.php?lang=' . urlencode($currentLang)) ?>">
                        <?= e(notFoundV2Text('contacts')) ?>
                    </a>
                </div>
            </div>
        </section>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>