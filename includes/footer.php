<?php
// PUBLIC_FOOTER_DESIGN_V2_MENU_UPDATED

declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/language.php';

if (!function_exists('footerV2Text')) {
    function footerV2Text(string $key): string
    {
        $lang = function_exists('currentLanguage') ? currentLanguage() : 'ru';

        $texts = [
            'official_site' => [
                'tg' => 'Сомонаи расмии институт',
                'ru' => 'Официальный сайт института',
                'en' => 'Official website of the institute',
            ],
            'quick_links' => [
                'tg' => 'Истинодҳои зуд',
                'ru' => 'Быстрые ссылки',
                'en' => 'Quick links',
            ],
            'contacts' => [
                'tg' => 'Тамос',
                'ru' => 'Контакты',
                'en' => 'Contacts',
            ],
            'social_networks' => [
                'tg' => 'Шабакаҳои иҷтимоӣ',
                'ru' => 'Социальные сети',
                'en' => 'Social networks',
            ],
            'social_not_set' => [
                'tg' => 'Шабакаҳои иҷтимоӣ нишон дода нашудаанд',
                'ru' => 'Социальные сети не указаны',
                'en' => 'Social networks are not specified',
            ],
            'home' => [
                'tg' => 'Асосӣ',
                'ru' => 'Главная',
                'en' => 'Home',
            ],
            'about' => [
                'tg' => 'Дар бораи институт',
                'ru' => 'Об институте',
                'en' => 'About',
            ],
            'education' => [
                'tg' => 'Таҳсилот',
                'ru' => 'Образование',
                'en' => 'Education',
            ],
            'news' => [
                'tg' => 'Хабарҳо',
                'ru' => 'Новости',
                'en' => 'News',
            ],
            'articles' => [
                'tg' => 'Мақолаҳо',
                'ru' => 'Статьи',
                'en' => 'Articles',
            ],
            'announcements' => [
                'tg' => 'Эълонҳо',
                'ru' => 'Объявления',
                'en' => 'Announcements',
            ],
            'documents' => [
                'tg' => 'Ҳуҷҷатҳо',
                'ru' => 'Документы',
                'en' => 'Documents',
            ],
            'gallery' => [
                'tg' => 'Галерея',
                'ru' => 'Галерея',
                'en' => 'Gallery',
            ],
            'search' => [
                'tg' => 'Ҷустуҷӯ',
                'ru' => 'Поиск',
                'en' => 'Search',
            ],
            'phone' => [
                'tg' => 'Телефон',
                'ru' => 'Телефон',
                'en' => 'Phone',
            ],
            'email' => [
                'tg' => 'Email',
                'ru' => 'Email',
                'en' => 'Email',
            ],
            'address' => [
                'tg' => 'Суроға',
                'ru' => 'Адрес',
                'en' => 'Address',
            ],
            'rights' => [
                'tg' => 'Ҳамаи ҳуқуқҳо ҳифз шудаанд.',
                'ru' => 'Все права защищены.',
                'en' => 'All rights reserved.',
            ],
        ];

        return $texts[$key][$lang] ?? $texts[$key]['ru'] ?? $key;
    }
}

if (!function_exists('footerV2TableExists')) {
    function footerV2TableExists(PDO $pdo, string $table): bool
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

if (!function_exists('footerV2Pick')) {
    function footerV2Pick(array $data, array $keys, string $default = ''): string
    {
        foreach ($keys as $key) {
            if (isset($data[$key]) && trim((string)$data[$key]) !== '') {
                return trim((string)$data[$key]);
            }
        }

        return $default;
    }
}

$currentLang = function_exists('currentLanguage') ? currentLanguage() : 'ru';

$footerSettings = [];

if (isset($pdo) && $pdo instanceof PDO && footerV2TableExists($pdo, 'settings')) {
    try {
        $stmt = $pdo->query("SELECT * FROM `settings` WHERE `id` = 1 LIMIT 1");
        $footerSettings = $stmt->fetch() ?: [];
    } catch (Throwable $e) {
        $footerSettings = [];
    }
}

$siteName = footerV2Pick(
    $footerSettings,
    ['site_name', 'title', 'name'],
    'Пажӯҳишгоҳи илмӣ-тадқиқотии молия'
);

$siteDescription = footerV2Pick(
    $footerSettings,
    ['site_description', 'description'],
    footerV2Text('official_site')
);

$sitePhone = footerV2Pick(
    $footerSettings,
    ['phone', 'site_phone', 'contact_phone'],
    '+992 400 444484'
);

$siteEmail = footerV2Pick(
    $footerSettings,
    ['email', 'site_email', 'contact_email'],
    'info@example.com'
);

$siteAddress = footerV2Pick(
    $footerSettings,
    ['address', 'site_address', 'contact_address'],
    'Республика Таджикистан, город Душанбе'
);

$socialLinks = footerV2Pick(
    $footerSettings,
    ['social_links', 'social_networks'],
    ''
);

$footerLinks = [
    [
        'label' => footerV2Text('home'),
        'url' => appUrl('?lang=' . urlencode($currentLang)),
    ],
    [
        'label' => footerV2Text('about'),
        'url' => appUrl('pages/page.php?slug=about&lang=' . urlencode($currentLang)),
    ],
    [
        'label' => footerV2Text('education'),
        'url' => appUrl('pages/specialties.php?lang=' . urlencode($currentLang)),
    ],
    [
        'label' => footerV2Text('news'),
        'url' => appUrl('pages/news.php?lang=' . urlencode($currentLang)),
    ],
    [
        'label' => footerV2Text('articles'),
        'url' => appUrl('pages/articles.php?lang=' . urlencode($currentLang)),
    ],
    [
        'label' => footerV2Text('announcements'),
        'url' => appUrl('pages/announcements.php?lang=' . urlencode($currentLang)),
    ],
    [
        'label' => footerV2Text('documents'),
        'url' => appUrl('pages/documents.php?lang=' . urlencode($currentLang)),
    ],
    [
        'label' => footerV2Text('gallery'),
        'url' => appUrl('pages/gallery.php?lang=' . urlencode($currentLang)),
    ],
    [
        'label' => footerV2Text('search'),
        'url' => appUrl('pages/search.php?lang=' . urlencode($currentLang)),
    ],
];
?>

<footer class="public-footer-v2">
    <div class="container public-footer-grid">
        <div class="public-footer-brand">
            <div class="public-footer-logo">◔</div>

            <div>
                <h2><?= e($siteName) ?></h2>
                <p><?= e($siteDescription) ?></p>
            </div>
        </div>

        <!-- <div class="public-footer-column">
            <h3><?= e(footerV2Text('quick_links')) ?></h3>

            <nav class="public-footer-links">
                <?php foreach ($footerLinks as $link): ?>
                    <a href="<?= e($link['url']) ?>">
                        <?= e($link['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div> -->

        <div class="public-footer-column">
            <h3><?= e(footerV2Text('contacts')) ?></h3>

            <div class="public-footer-contact-list">
                <p>
                    <strong><?= e(footerV2Text('phone')) ?>:</strong>
                    <span><?= e($sitePhone) ?></span>
                </p>

                <p>
                    <strong><?= e(footerV2Text('email')) ?>:</strong>
                    <span><?= e($siteEmail) ?></span>
                </p>

                <p>
                    <strong><?= e(footerV2Text('address')) ?>:</strong>
                    <span><?= e($siteAddress) ?></span>
                </p>
            </div>
        </div>

        <div class="public-footer-column">
            <h3><?= e(footerV2Text('social_networks')) ?></h3>

            <?php if ($socialLinks !== ''): ?>
                <div class="public-footer-social">
                    <?= nl2br(e($socialLinks)) ?>
                </div>
            <?php else: ?>
                <div class="public-footer-social-empty">
                    <?= e(footerV2Text('social_not_set')) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="public-footer-bottom">
        <div class="container">
            © <?= date('Y') ?> <?= e($siteName) ?>. <?= e(footerV2Text('rights')) ?>
        </div>
    </div>
</footer>

</body>
</html>