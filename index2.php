<?php
// PUBLIC_HOME_PHOTO_STYLE_KEYFRAME_FINAL_V1

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/language.php';

$currentLang = currentLanguage();

if (!function_exists('photoHomeText')) {
    function photoHomeText(string $key): string
    {
        $lang = currentLanguage();

        $texts = [
            'home' => [
                'tg' => 'АСОСӢ',
                'ru' => 'ГЛАВНАЯ',
                'en' => 'HOME',
            ],
            'about_menu' => [
                'tg' => 'ДАР БОРАИ ИНСТИТУТ',
                'ru' => 'ОБ ИНСТИТУТЕ',
                'en' => 'ABOUT',
            ],
            'articles_menu' => [
                'tg' => 'МАҚОЛАҲО',
                'ru' => 'СТАТЬИ',
                'en' => 'ARTICLES',
            ],
            'news_menu' => [
                'tg' => 'ХАБАРҲО',
                'ru' => 'НОВОСТИ',
                'en' => 'NEWS',
            ],
            'announcements_menu' => [
                'tg' => 'ЭЪЛОНҲО',
                'ru' => 'ОБЪЯВЛЕНИЯ',
                'en' => 'ANNOUNCEMENTS',
            ],
            'documents_menu' => [
                'tg' => 'ҲУҶҶАТҲО',
                'ru' => 'ДОКУМЕНТЫ',
                'en' => 'DOCUMENTS',
            ],
            'education_menu' => [
                'tg' => 'ТАҲСИЛОТ',
                'ru' => 'ОБРАЗОВАНИЕ',
                'en' => 'EDUCATION',
            ],
            'contacts_menu' => [
                'tg' => 'ТАМОС',
                'ru' => 'КОНТАКТЫ',
                'en' => 'CONTACTS',
            ],
            'search_menu' => [
                'tg' => 'ҶУСТУҶӮ',
                'ru' => 'ПОИСК',
                'en' => 'SEARCH',
            ],
            'site_name' => [
                'tg' => 'ПАЖӮҲИШГОҲИ ИЛМИЮ ТАДҚИҚОТИИ МОЛИЯ',
                'ru' => 'НАУЧНО-ИССЛЕДОВАТЕЛЬСКИЙ ИНСТИТУТ ФИНАНСОВ',
                'en' => 'RESEARCH INSTITUTE OF FINANCE',
            ],
            'country' => [
                'tg' => 'ТОҶИКИСТОН',
                'ru' => 'ТАДЖИКИСТАН',
                'en' => 'TAJIKISTAN',
            ],
            'hero_title' => [
                'tg' => 'ИНДЕКСИ ОШКОРБАЁНИИ БУҶЕТИ ТОҶИКИСТОН',
                'ru' => 'ИНДЕКС ОТКРЫТОСТИ БЮДЖЕТА ТАДЖИКИСТАНА',
                'en' => 'TAJIKISTAN OPEN BUDGET INDEX',
            ],
            'hero_text' => [
                'tg' => 'Нишондиҳандаи асосӣ оид ба шаффофияти буҷет ва дастрасии маълумоти молиявӣ дар Ҷумҳурии Тоҷикистон.',
                'ru' => 'Основной показатель прозрачности бюджета и доступности финансовой информации в Республике Таджикистан.',
                'en' => 'A key indicator of budget transparency and access to financial information in Tajikistan.',
            ],
            'more' => [
                'tg' => 'ПОДРОБНЕЕ',
                'ru' => 'ПОДРОБНЕЕ',
                'en' => 'READ MORE',
            ],
            'research_card' => [
                'tg' => 'RESEARCH ТАДҚИҚОТИ НАВ',
                'ru' => 'RESEARCH НОВЫЕ ИССЛЕДОВАНИЯ',
                'en' => 'RESEARCH NEW STUDIES',
            ],
            'events_card' => [
                'tg' => 'EVENTS ЧОРАБИНИҲО',
                'ru' => 'EVENTS МЕРОПРИЯТИЯ',
                'en' => 'EVENTS',
            ],
            'interactive_card' => [
                'tg' => 'INTERACTIVE БУҶЕТ',
                'ru' => 'INTERACTIVE БЮДЖЕТ',
                'en' => 'INTERACTIVE BUDGET',
            ],
            'journal' => [
                'tg' => 'ЖУРНАЛИ ИНСТИТУТ',
                'ru' => 'ЖУРНАЛ ИНСТИТУТА',
                'en' => 'INSTITUTE JOURNAL',
            ],
            'research_text' => [
                'tg' => 'Таҳлилу таҳқиқоти нав дар самти молия ва иқтисод.',
                'ru' => 'Новые исследования в сфере финансов и экономики.',
                'en' => 'New research in finance and economics.',
            ],
            'events_text' => [
                'tg' => 'Ҳисобот ва маводи конфронсҳо, семинарҳо ва чорабиниҳо.',
                'ru' => 'Материалы конференций, семинаров и мероприятий.',
                'en' => 'Conference, seminar and event materials.',
            ],
            'budget_text' => [
                'tg' => 'Воситаҳои рақамӣ барои таҳлили маълумоти буҷетӣ.',
                'ru' => 'Цифровые инструменты для анализа бюджетных данных.',
                'en' => 'Digital tools for budget data analysis.',
            ],
            'journal_text' => [
                'tg' => 'О журнале',
                'ru' => 'О журнале',
                'en' => 'About journal',
            ],
            'all_news' => [
                'tg' => 'Все новости',
                'ru' => 'Все новости',
                'en' => 'All news',
            ],
            'quick_links' => [
                'tg' => 'QUICK LINKS',
                'ru' => 'QUICK LINKS',
                'en' => 'QUICK LINKS',
            ],
            'strategy' => [
                'tg' => 'СТРАТЕГИЯ',
                'ru' => 'СТРАТЕГИЯ',
                'en' => 'STRATEGY',
            ],
            'education' => [
                'tg' => 'ОБРАЗОВАНИЕ',
                'ru' => 'ОБРАЗОВАНИЕ',
                'en' => 'EDUCATION',
            ],
            'environment' => [
                'tg' => 'ОКРУЖАЮЩАЯ СРЕДА',
                'ru' => 'ОКРУЖАЮЩАЯ СРЕДА',
                'en' => 'ENVIRONMENT',
            ],
            'read_start' => [
                'tg' => 'ТАҲСИЛ ОҒОЗ КУНЕД',
                'ru' => 'НАЧАТЬ ЧТЕНИЕ',
                'en' => 'START READING',
            ],
            'no_news' => [
                'tg' => 'Хабарҳо ҳоло илова нашудаанд.',
                'ru' => 'Новости пока не добавлены.',
                'en' => 'No news yet.',
            ],
        ];

        return $texts[$key][$lang] ?? $texts[$key]['ru'] ?? $key;
    }
}

if (!function_exists('photoHomeLangUrl')) {
    function photoHomeLangUrl(string $lang): string
    {
        return appUrl('?lang=' . urlencode($lang));
    }
}

if (!function_exists('photoHomeTableExists')) {
    function photoHomeTableExists(PDO $pdo, string $table): bool
    {
        try {
            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM INFORMATION_SCHEMA.TABLES
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = :table_name
            ");
            $stmt->execute(['table_name' => $table]);

            return (int)$stmt->fetchColumn() > 0;
        } catch (Throwable $e) {
            return false;
        }
    }
}

if (!function_exists('photoHomeColumnExists')) {
    function photoHomeColumnExists(PDO $pdo, string $table, string $column): bool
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

if (!function_exists('photoHomeValue')) {
    function photoHomeValue(array $row, string $field): string
    {
        $lang = currentLanguage();
        $localized = $field . '_' . $lang;

        if (isset($row[$localized]) && trim((string)$row[$localized]) !== '') {
            return trim((string)$row[$localized]);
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

if (!function_exists('photoHomeShort')) {
    function photoHomeShort(string $text, int $limit = 220): string
    {
        $text = trim(strip_tags($text));

        if ($text === '') {
            return '';
        }

        if (function_exists('mb_strlen') && function_exists('mb_substr')) {
            return mb_strlen($text) > $limit ? mb_substr($text, 0, $limit) . '...' : $text;
        }

        return strlen($text) > $limit ? substr($text, 0, $limit) . '...' : $text;
    }
}

if (!function_exists('photoHomeImage')) {
    function photoHomeImage(string $imageName): string
    {
        $imageName = trim($imageName);

        if ($imageName === '') {
            return '';
        }

        $imageName = str_replace('\\', '/', $imageName);
        $imageName = basename($imageName);

        $pathInfo = pathinfo($imageName);
        $baseName = $pathInfo['filename'] ?? '';

        if ($baseName === '') {
            return '';
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

        foreach ($allowedExtensions as $extension) {
            $fileName = $baseName . '.' . $extension;
            $filePath = __DIR__ . '/assets/images/home/' . $fileName;

            if (is_file($filePath)) {
                return appUrl('assets/images/home/' . $fileName);
            }
        }

        return '';
    }
}

if (!function_exists('photoUploadedImage')) {
    function photoUploadedImage(string $module, ?string $fileName): string
    {
        $module = trim($module);
        $fileName = basename(trim((string)$fileName));

        if ($module === '' || $fileName === '') {
            return '';
        }

        $allowedModules = ['news', 'articles', 'announcements', 'pages', 'specialties', 'documents'];

        if (!in_array($module, $allowedModules, true)) {
            return '';
        }

        $filePath = __DIR__ . '/assets/uploads/' . $module . '/' . $fileName;

        if (!is_file($filePath)) {
            return '';
        }

        return appUrl('assets/uploads/' . $module . '/' . $fileName);
    }
}

if (!function_exists('photoHomeNews')) {
    function photoHomeNews(PDO $pdo): array
    {
        if (!photoHomeTableExists($pdo, 'news')) {
            return [];
        }

        $columns = ['id'];

        foreach ([
            'title', 'title_tg', 'title_ru', 'title_en',
            'image',
            'short_description', 'short_description_tg', 'short_description_ru', 'short_description_en',
            'content', 'content_tg', 'content_ru', 'content_en',
            'slug', 'status', 'published_at', 'created_at'
        ] as $column) {
            if (photoHomeColumnExists($pdo, 'news', $column)) {
                $columns[] = $column;
            }
        }

        $sql = "SELECT `" . implode('`, `', $columns) . "` FROM `news`";

        if (photoHomeColumnExists($pdo, 'news', 'status')) {
            $sql .= " WHERE (
                `status` = 'published'
                OR `status` = 'active'
                OR `status` = 'Опубликовано'
                OR `status` = 'опубликовано'
            )";
        }

        if (photoHomeColumnExists($pdo, 'news', 'published_at')) {
            $sql .= " ORDER BY `published_at` DESC, `id` DESC";
        } else {
            $sql .= " ORDER BY `id` DESC";
        }

        $sql .= " LIMIT 3";

        try {
            return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return [];
        }
    }
}

$pageTitle = photoHomeText('site_name');
$news = photoHomeNews($pdo);

$researchImage = photoHomeImage('research');
$eventsImage = photoHomeImage('events');
$budgetImage = photoHomeImage('budget');
$journalImage = photoHomeImage('journal');
$heroMapImage = photoHomeImage('hero-map');
$aspireImage = photoHomeImage('aspire');
?>
<!DOCTYPE html>
<html lang="<?= e($currentLang) ?>">
<head>
    <meta charset="UTF-8">
    <title><?= e($pageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #e9eef0;
            color: #21313a;
            font-family: Arial, Helvetica, sans-serif;
        }

        a {
            color: inherit;
        }

        
        .sl-nav {
            position: fixed;
            top: 50%;

            box-sizing: border-box;
            width: 50px;
            height: 50px;
            line-height: 50px;
            color: #62615f;
            font-size: 15px;
            text-align: center;
            background: transparent;
            z-index: 1;
        }

        .sl-prev, 
        .sl-next {
            margin-top: -25px;
            font-size: 40px;
            cursor: pointer;
        }

        .sl-prev:before, 
        .sl-next:before {
            font-family: 'Monday';
            color: #fff;
        }

        .sl-prev:before {
            content: '\e902';
        }

        .sl-next:before {
            content: '\e901';
        }

        .sl-prev {
            left: 5%;
        }

        .sl-next {
            right: 5%;
        }
        
        .gallery-modal-title {
        height: 100px;
        }

        .gallery-modal-title a {
            color: inherit;
        }

        .gallery-modal-date > span {
            display: inline-block;
            padding: 4px 10px;
            font-size: 16px;
            background-color: #009447;
            color: #fff;
        }

        .gallery-modal-gialog > .uk-grid {
            position: relative;
            left: 21px;
            top: 35px;
            margin-left: 0;
            padding-bottom: 30px;
        }

        .gallery-modal-gialog > .uk-grid > div {
            padding: 0 0 25px;
        }

        .gallery-modal-gialog > .uk-grid > div,
        .gallery-modal-gialog > .uk-grid > div > div {
            padding-left: 0;
        }

        .gallery-modal-gialog .uk-modal-header {
            margin-bottom: 0;
            padding: 15px 30px 15px 25px;
            text-transform: uppercase;
        }

        .gallery-modal-gialog > .uk-grid .uk-panel-body {
            padding-top: 0;
        }

        .gallery-modal-badge {
            text-transform: uppercase;
            padding-bottom: 15px;
        }

        .gallery-modal-gialog > .uk-close:first-child {
            margin: 0;
        }

        .gallery-modal-content {
            height: 70px;
            overflow: hidden;
        }

        .gallery-modal-content,
        .gallery-modal-content-full {
            margin-top: 15px;
        }
        
        .gallery-modal-content .fulltext,
        .gallery-modal-content-full .introtext {
            display: none;
        }
        
        .news-permalink {
            float: right;
        }


        .page {
            width: min(1180px, calc(100% - 48px));
            margin: 0 auto;
            background: #f3f6f6;
            min-height: 100vh;
            box-shadow: 0 0 24px rgba(0, 0, 0, 0.12);
        }

        .top-header {
            background:
                linear-gradient(90deg, rgba(255,255,255,0.94), rgba(242,245,244,0.92)),
                repeating-linear-gradient(
                    45deg,
                    rgba(155, 134, 87, 0.08) 0,
                    rgba(155, 134, 87, 0.08) 2px,
                    transparent 2px,
                    transparent 13px
                );
            padding: 12px 18px 10px;
            display: grid;
            grid-template-columns: 70px 1fr auto;
            align-items: center;
            gap: 14px;
            border-bottom: 1px solid #cfd8dc;
        }

        .logo-mark {
            width: 64px;
            height: 52px;
            position: relative;
            display: block;
            text-decoration: none;
        }

        .logo-book {
            width: 58px;
            height: 32px;
            border: 4px solid #263d46;
            border-top: 0;
            border-radius: 0 0 30px 30px;
            position: absolute;
            bottom: 0;
            left: 3px;
        }

        .logo-sun {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #a98d52;
            position: absolute;
            left: 15px;
            top: 0;
            box-shadow: 0 0 0 4px rgba(169, 141, 82, 0.22);
        }

        .site-title {
            color: #263d46;
            text-decoration: none;
        }

        .site-title strong {
            display: block;
            color: #263d46;
            font-size: 21px;
            line-height: 1.06;
            font-weight: 900;
            text-transform: uppercase;
        }

        .site-title span {
            display: block;
            margin-top: 3px;
            color: #263d46;
            font-size: 17px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .lang {
            color: #6d7174;
            font-size: 14px;
            font-weight: 800;
            white-space: nowrap;
        }

        .lang a {
            text-decoration: none;
            color: #6d7174;
        }

        .lang a.active {
            color: #1d333d;
        }

        .main-nav {
            height: 48px;
            background: #f7f8f8;
            border-top: 1px solid #d3dbdf;
            border-bottom: 1px solid #d3dbdf;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 24px;
            padding: 0 14px;
            overflow-x: auto;
            white-space: nowrap;
        }

        .main-nav a {
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #1f2e35;
            text-decoration: none;
            font-size: 13px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            border-bottom: 3px solid transparent;
            padding: 0 2px;
            white-space: nowrap;
        }

        .main-nav a:hover,
        .main-nav a.active {
            border-bottom-color: #9a7a3f;
            color: #1f2e35;
        }

        .hero {
            margin: 18px 18px 16px;
            min-height: 360px;
            border-radius: 8px;
            overflow: hidden;
            background:
                linear-gradient(90deg, rgba(244,247,247,0.98) 0%, rgba(244,247,247,0.92) 52%, rgba(244,247,247,0.82) 100%),
                repeating-linear-gradient(
                    45deg,
                    rgba(138, 158, 160, 0.12) 0,
                    rgba(138, 158, 160, 0.12) 3px,
                    transparent 3px,
                    transparent 16px
                );
            display: grid;
            grid-template-columns: 1fr 1fr;
            border: 1px solid #d7dfe2;
        }

        .hero-text {
            padding: 46px 42px;
        }

        .hero h1 {
            margin: 0 0 15px;
            color: #9a7a3f;
            font-size: 46px;
            line-height: 1.05;
            font-weight: 900;
            text-transform: uppercase;
        }

        .hero p {
            margin: 0 0 22px;
            max-width: 440px;
            color: #31464f;
            font-size: 17px;
            line-height: 1.45;
            font-weight: 700;
        }

        .gold-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 39px;
            padding: 0 24px;
            border-radius: 7px;
            background: #a4874d;
            color: #ffffff !important;
            text-decoration: none;
            font-weight: 900;
            font-size: 14px;
            text-transform: uppercase;
            box-shadow: inset 0 -2px 0 rgba(0,0,0,0.16);
        }

        .hero-map {
            position: relative;
            display: grid;
            place-items: center;
            padding: 20px;
            background-size: contain;
            background-position: center;
            background-repeat: no-repeat;
        }

        .hero-map.has-image .map-box {
            display: none;
        }

        .map-box {
            width: 360px;
            height: 210px;
            position: relative;
        }

        .map-shape {
            width: 330px;
            height: 150px;
            border: 4px solid #31464f;
            border-radius: 48% 36% 42% 34%;
            transform: rotate(-5deg);
            opacity: 0.9;
            position: absolute;
            top: 25px;
            left: 10px;
            clip-path: polygon(5% 45%, 18% 22%, 36% 30%, 47% 10%, 62% 27%, 86% 22%, 96% 44%, 80% 63%, 92% 84%, 63% 78%, 48% 96%, 34% 75%, 12% 82%);
        }

        .map-dot {
            position: absolute;
            top: 105px;
            left: 145px;
            width: 8px;
            height: 8px;
            background: #1f2e35;
            border-radius: 50%;
        }

        .map-label {
            position: absolute;
            top: 98px;
            left: 162px;
            color: #1f2e35;
            font-size: 14px;
            font-weight: 900;
        }

        .slider-dots {
            text-align: center;
            margin-top: -4px;
            margin-bottom: 13px;
            color: #9a7a3f;
            letter-spacing: 7px;
            font-size: 18px;
        }

        .feature-row {
            --swap-gap: 16px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: var(--swap-gap);
            margin: 0 18px 20px;
            position: relative;
        }

        .feature-card {
            background: #ffffff;
            border: 1px solid #d4dcdf;
            border-radius: 7px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            min-height: 255px;
            display: flex;
            flex-direction: column;
            position: relative;
            will-change: transform;
            animation-duration: 18s;
            animation-timing-function: ease-in-out;
            animation-iteration-count: infinite;
        }

        .feature-row:hover .feature-card {
            animation-play-state: paused;
        }

        .feature-card:nth-child(1) {
            animation-name: homeCardSwap1;
            z-index: 4;
        }

        .feature-card:nth-child(2) {
            animation-name: homeCardSwap2;
            z-index: 3;
        }

        .feature-card:nth-child(3) {
            animation-name: homeCardSwap3;
            z-index: 2;
        }

        .feature-card:nth-child(4) {
            animation-name: homeCardSwap4;
            z-index: 1;
        }

        @keyframes homeCardSwap1 {
            0%, 20% {
                transform: translateX(0);
            }

            25%, 45% {
                transform: translateX(calc(100% + var(--swap-gap)));
            }

            50%, 70% {
                transform: translateX(calc((100% + var(--swap-gap)) * 2));
            }

            75%, 95% {
                transform: translateX(calc((100% + var(--swap-gap)) * 3));
            }

            100% {
                transform: translateX(0);
            }
        }

        @keyframes homeCardSwap2 {
            0%, 20% {
                transform: translateX(0);
            }

            25%, 45% {
                transform: translateX(calc(100% + var(--swap-gap)));
            }

            50%, 70% {
                transform: translateX(calc((100% + var(--swap-gap)) * 2));
            }

            75%, 95% {
                transform: translateX(calc((100% + var(--swap-gap)) * -1));
            }

            100% {
                transform: translateX(0);
            }
        }

        @keyframes homeCardSwap3 {
            0%, 20% {
                transform: translateX(0);
            }

            25%, 45% {
                transform: translateX(calc(100% + var(--swap-gap)));
            }

            50%, 70% {
                transform: translateX(calc((100% + var(--swap-gap)) * -2));
            }

            75%, 95% {
                transform: translateX(calc((100% + var(--swap-gap)) * -1));
            }

            100% {
                transform: translateX(0);
            }
        }

        @keyframes homeCardSwap4 {
            0%, 20% {
                transform: translateX(0);
            }

            25%, 45% {
                transform: translateX(calc((100% + var(--swap-gap)) * -3));
            }

            50%, 70% {
                transform: translateX(calc((100% + var(--swap-gap)) * -2));
            }

            75%, 95% {
                transform: translateX(calc((100% + var(--swap-gap)) * -1));
            }

            100% {
                transform: translateX(0);
            }
        }

        .feature-img {
            height: 120px;
            background: #e7ecee;
            background-size: cover;
            background-position: center;
            display: grid;
            place-items: center;
            color: #7f8d92;
            font-size: 42px;
            font-weight: 900;
            position: relative;
        }

        .feature-img.has-image {
            color: transparent;
        }

        .feature-img.has-image::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(255,255,255,0.08), rgba(255,255,255,0.18));
        }

        .feature-img.research {
            background-color: #dfe8eb;
        }

        .feature-img.events {
            background-color: #e2eaed;
        }

        .feature-img.budget {
            background-color: #e8eef0;
        }

        .feature-img.journal {
            background-color: #24323a;
            color: #ffffff;
        }

        .feature-img.journal.has-image {
            color: transparent;
        }

        .feature-body {
            padding: 15px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .feature-body h2 {
            margin: 0 0 10px;
            color: #263d46;
            font-size: 22px;
            line-height: 1.05;
            font-weight: 900;
            text-transform: uppercase;
        }

        .feature-body p {
            margin: 0 0 16px;
            color: #263d46;
            font-size: 14px;
            line-height: 1.35;
            font-weight: 700;
        }

        .feature-body .gold-btn {
            margin-top: auto;
            width: fit-content;
            min-height: 32px;
            font-size: 12px;
            padding: 0 15px;
        }

        .news-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 250px;
            gap: 16px;
            margin: 0 18px 24px;
        }

        .news-main {
            min-width: 0;
        }

        .section-title {
            height: 54px;
            background: #ffffff;
            border: 1px solid #d4dcdf;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #263d46;
            font-size: 28px;
            font-weight: 500;
            margin-bottom: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .big-news {
            display: grid;
            grid-template-columns: 320px 1fr;
            background: #ffffff;
            border-radius: 7px;
            border: 1px solid #d4dcdf;
            overflow: hidden;
            min-height: 280px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .doctor-card {
            background:
                linear-gradient(180deg, rgba(255,255,255,0.2), rgba(255,255,255,0.95)),
                #d9e2e5;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding: 20px;
            position: relative;
        }

        .doctor-card.has-image .person-placeholder {
            display: none;
        }

        .person-placeholder {
            width: 170px;
            height: 210px;
            background: linear-gradient(180deg, #f7f2eb, #b8c2c7);
            border-radius: 90px 90px 10px 10px;
            position: relative;
        }

        .person-placeholder::before {
            content: '';
            position: absolute;
            top: 18px;
            left: 58px;
            width: 54px;
            height: 54px;
            background: #f0d3b5;
            border-radius: 50%;
        }

        .doctor-name {
            position: absolute;
            left: 35px;
            bottom: 18px;
            background: #b49a5e;
            color: #1f2e35;
            padding: 9px 18px;
            font-size: 11px;
            font-weight: 900;
            border-radius: 5px;
        }

        .big-news-body {
            padding: 38px 28px 24px;
            position: relative;
        }

        .big-news-body h2 {
            margin: 0 0 16px;
            color: #263d46;
            font-size: 25px;
            line-height: 1.12;
            font-weight: 900;
        }

        .big-news-body p {
            margin: 0 0 20px;
            color: #263d46;
            line-height: 1.4;
            font-weight: 700;
        }

        .arrows {
            position: absolute;
            top: 18px;
            right: 18px;
            color: #7f8d92;
            font-size: 22px;
            letter-spacing: 12px;
        }

        .side-box {
            background: #ffffff;
            border: 1px solid #d4dcdf;
            border-radius: 7px;
            overflow: hidden;
            margin-bottom: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .side-box h3 {
            margin: 0;
            padding: 12px 16px;
            background: #e8eef0;
            color: #263d46;
            font-size: 18px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .quick-list {
            padding: 12px 16px 14px;
            display: grid;
            gap: 13px;
        }

        .quick-list a {
            display: flex;
            gap: 10px;
            align-items: center;
            color: #263d46;
            text-decoration: none;
            font-size: 15px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .quick-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #efe8d8;
            display: grid;
            place-items: center;
            color: #9a7a3f;
            font-weight: 900;
            flex: 0 0 auto;
        }

        .aspire {
            min-height: 210px;
            background:
                linear-gradient(180deg, rgba(255,255,255,.9), rgba(255,255,255,.7)),
                repeating-linear-gradient(
                    45deg,
                    rgba(154,122,63,.08) 0,
                    rgba(154,122,63,.08) 2px,
                    transparent 2px,
                    transparent 12px
                );
            background-size: cover;
            background-position: center;
            padding: 14px 16px;
        }

        .aspire.has-image .aspire-graphic {
            display: none;
        }

        .aspire h3 {
            margin: 0 0 14px;
            color: #263d46;
            font-size: 18px;
            font-weight: 900;
            text-transform: uppercase;
        }

        .aspire-graphic {
            height: 100px;
            border: 3px solid #9a7a3f;
            border-left: 0;
            border-bottom: 0;
            border-radius: 0 30px 0 0;
            margin: 20px;
            position: relative;
        }

        .aspire-graphic::before,
        .aspire-graphic::after {
            content: '';
            position: absolute;
            width: 15px;
            height: 15px;
            background: #ffffff;
            border: 3px solid #9a7a3f;
            border-radius: 50%;
        }

        .aspire-graphic::before {
            left: 20px;
            top: 30px;
        }

        .aspire-graphic::after {
            right: 15px;
            top: -9px;
        }

        @media (max-width: 1100px) {
            .page {
                width: 100%;
                max-width: 100%;
            }

            .top-header {
                grid-template-columns: 64px 1fr auto;
                padding: 12px 16px;
            }

            .site-title strong {
                font-size: 19px;
            }

            .site-title span {
                font-size: 15px;
            }

            .main-nav {
                justify-content: flex-start;
                gap: 22px;
            }

            .hero {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .hero-text {
                padding: 38px 34px;
            }

            .hero h1 {
                font-size: 40px;
            }

            .hero-map {
                min-height: 230px;
            }

            .feature-row {
                grid-template-columns: repeat(2, 1fr);
            }

            .feature-card {
                animation: none !important;
                transform: none !important;
            }

            .news-layout {
                grid-template-columns: 1fr;
            }

            .big-news {
                grid-template-columns: 300px 1fr;
            }
        }

        @media (max-width: 650px) {
            body {
                background: #f3f6f6;
            }

            .page {
                width: 100%;
                box-shadow: none;
            }

            .top-header {
                grid-template-columns: 52px 1fr;
                gap: 10px;
                padding: 10px 12px;
            }

            .logo-mark {
                width: 52px;
                height: 44px;
            }

            .logo-book {
                width: 48px;
                height: 27px;
                border-width: 3px;
            }

            .logo-sun {
                width: 28px;
                height: 28px;
                left: 12px;
            }

            .site-title strong {
                font-size: 15px;
                line-height: 1.12;
            }

            .site-title span {
                font-size: 12px;
            }

            .lang {
                grid-column: 1 / -1;
                justify-self: end;
                font-size: 13px;
            }

            .main-nav {
                height: 46px;
                gap: 20px;
                padding: 0 14px;
            }

            .main-nav a {
                height: 46px;
                font-size: 12px;
            }

            .hero {
                margin: 10px 10px 12px;
                grid-template-columns: 1fr;
            }

            .hero-text {
                padding: 28px 22px;
            }

            .hero h1 {
                font-size: 29px;
            }

            .hero p {
                font-size: 15px;
            }

            .hero-map {
                min-height: 190px;
                padding: 10px;
            }

            .map-box {
                width: 280px;
                height: 170px;
                transform: scale(0.85);
            }

            .feature-row {
                grid-template-columns: 1fr;
                margin: 0 10px 14px;
                gap: 12px;
            }

            .feature-card {
                min-height: auto;
                animation: none !important;
                transform: none !important;
            }

            .feature-img {
                height: 110px;
            }

            .feature-body h2 {
                font-size: 20px;
            }

            .news-layout {
                grid-template-columns: 1fr;
                margin: 0 10px 16px;
            }

            .section-title {
                height: 48px;
                font-size: 22px;
            }

            .big-news {
                grid-template-columns: 1fr;
            }

            .doctor-card {
                min-height: 230px;
            }

            .big-news-body {
                padding: 24px 20px;
            }

            .big-news-body h2 {
                font-size: 21px;
            }

            .side-box h3 {
                font-size: 16px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .feature-card {
                animation: none !important;
                transform: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <header>
            <div class="top-header">
                <a href="<?= appUrl('?lang=' . urlencode($currentLang)) ?>" class="logo-mark" aria-label="Home">
                    <span class="logo-sun"></span>
                    <span class="logo-book"></span>
                </a>

                <a href="<?= appUrl('?lang=' . urlencode($currentLang)) ?>" class="site-title">
                    <strong><?= e(photoHomeText('site_name')) ?></strong>
                    <span><?= e(photoHomeText('country')) ?></span>
                </a>

                <div class="lang">
                    <a href="<?= e(photoHomeLangUrl('tg')) ?>" class="<?= $currentLang === 'tg' ? 'active' : '' ?>">TJ</a>
                    |
                    <a href="<?= e(photoHomeLangUrl('ru')) ?>" class="<?= $currentLang === 'ru' ? 'active' : '' ?>">RU</a>
                    |
                    <a href="<?= e(photoHomeLangUrl('en')) ?>" class="<?= $currentLang === 'en' ? 'active' : '' ?>">EN</a>
                </div>
            </div>

            <nav class="main-nav">
                <a href="<?= appUrl('?lang=' . urlencode($currentLang)) ?>" class="active">
                    <?= e(photoHomeText('home')) ?>
                </a>

                <a href="<?= appUrl('pages/page.php?slug=about&lang=' . urlencode($currentLang)) ?>">
                    <?= e(photoHomeText('about_menu')) ?>
                </a>

                <a href="<?= appUrl('pages/articles.php?lang=' . urlencode($currentLang)) ?>">
                    <?= e(photoHomeText('articles_menu')) ?>
                </a>

                <a href="<?= appUrl('pages/news.php?lang=' . urlencode($currentLang)) ?>">
                    <?= e(photoHomeText('news_menu')) ?>
                </a>

                <a href="<?= appUrl('pages/announcements.php?lang=' . urlencode($currentLang)) ?>">
                    <?= e(photoHomeText('announcements_menu')) ?>
                </a>

                <a href="<?= appUrl('pages/documents.php?lang=' . urlencode($currentLang)) ?>">
                    <?= e(photoHomeText('documents_menu')) ?>
                </a>

                <a href="<?= appUrl('pages/specialties.php?lang=' . urlencode($currentLang)) ?>">
                    <?= e(photoHomeText('education_menu')) ?>
                </a>

                <a href="<?= appUrl('pages/contact.php?lang=' . urlencode($currentLang)) ?>">
                    <?= e(photoHomeText('contacts_menu')) ?>
                </a>

                <a href="<?= appUrl('pages/search.php?lang=' . urlencode($currentLang)) ?>">
                    <?= e(photoHomeText('search_menu')) ?>
                </a>
            </nav>
        </header>

        <main>
            <div class="uk-container uk-container-center">

                        <section id="tm-top-a" class="tm-top-a uk-grid" data-uk-grid-match="{target:'&gt; div &gt; .uk-panel'}" data-uk-grid-margin=""><div class="uk-width-1-1 uk-row-first">
	<div class="uk-panel uk-panel-box uk-padding-remove">
	<div id="home-tab-teaser">
<div class="hidden-bg-small slidenav-dark" data-uk-slideset="{autoplay: true ,autoplayInterval: 3000,default: 1}" style="">

    
    <div class="uk-slidenav-position uk-margin">

        <ul class="uk-slideset uk-grid uk-grid-match uk-flex-center uk-grid-width-1-1">
        
            <li style="display: none;" class="">

                <div class="uk-panel uk-text-left">

                    
                    
                                        <div class="uk-text-center uk-panel-teaser"><img src="/assets/images/banners/14.png" alt="Оздоровление государственных финансов"></div>
                    
                    
                    
                                        <div class="uk-margin"><div class="uk-grid">
    <div class="uk-width-medium-2-5 uk-width-xlarge-1-3 uk-width-small-1-1 uk-margin-xlarge-left">
        <h3>Разработка методологии программ оздоровления государственных финансов субъектов РФ</h3>
		<p>С 2016 г. Департаментом межбюджетных отношений Минфина России осуществляется комплексная работа по подготовке предложений по оздоровлению государственных финансов субъектов РФ, в ходе которой специалисты НИФИ проводят анализ бюджетной системы субъектов РФ</p>
    </div>
</div></div>
                    
                    
                    
                    
                </div>

            </li>

        
            <li style="" class="uk-active">

                <div class="uk-panel uk-text-left">

                    
                    
                                        <div class="uk-text-center uk-panel-teaser"><img src="/assets/images/banners/4_1.png" alt="Рейтинг субъектов Российской Федерации по уровню открытости бюджетных данных"></div>
                    
                    
                    
                                        <div class="uk-margin"><div class="uk-grid">
    <div class="uk-width-medium-2-5 uk-width-xlarge-1-3 uk-width-small-1-1 uk-margin-xlarge-left">
        <h3>Рейтинг субъектов Российской Федерации по уровню открытости бюджетных данных</h3>
		<p>Рейтинг составлен по заказу Министерства финансов Российской Федерации. Результаты рейтинга позволяют оценить уровень прозрачности бюджетов различных субъектов РФ</p>
    </div>
</div></div>
                    
                    
                                        <p><a class="uk-button uk-button-link" href="/rating">Подробнее</a></p>
                    
                    
                </div>

            </li>

        
            <li style="display: none;" class="">

                <div class="uk-panel uk-text-left">

                    
                    
                                        <div class="uk-text-center uk-panel-teaser"><img src="/assets/images/banners/12.png" alt="Анализ системы социальной защиты"></div>
                    
                    
                    
                                        <div class="uk-margin"><div class="uk-grid">
    <div class="uk-width-medium-2-5 uk-width-xlarge-1-3 uk-width-small-1-1 uk-margin-xlarge-left">
        <h3>Детский бюджет в регионах Российской Федерации</h3>
		<p>НИФИ обеспечивает свод данных по всем затратам субъектов Российской Федерации на детей, их здоровье, образование, культурное и физическое развитие, в том числе на детей, которые по разным причинам остались без родительского попечения, затраты на социальную поддержку семей при рождении и воспитании детей, на поддержку материнства и рождаемости.</p>
    </div>
</div></div>
                    
                    
                                        <p><a class="uk-button uk-button-link" href="https://www.nifi.ru/ru/activity/research-projects/detskij-byudzhet">Подробнее</a></p>
                    
                    
                </div>

            </li>

        
            <li style="display: none;" class="">

                <div class="uk-panel uk-text-left">

                    
                    
                                        <div class="uk-text-center uk-panel-teaser"><img src="/assets/images/banners/15.png" alt="Инициативное бюджетирование"></div>
                    
                    
                    
                                        <div class="uk-margin"><div class="uk-grid">
    <div class="uk-width-medium-2-5 uk-width-xlarge-1-3 uk-width-small-1-1 uk-margin-xlarge-left">
        <h3>Развитие инициативного бюджетирования в Российской Федерации</h3>
		<p>Центр инициативного бюджетирования НИФИ с 2015 года осуществляет общую координацию развития инициативного бюджетирования в Российской Федерации. С этой целью ежегодно проводится мониторинг развития ИБ в субъектах России и на его основе готовится Доклад о лучших практиках ИБ.</p>
    </div>
</div></div>
                    
                    
                                        <p><a class="uk-button uk-button-link" href="/initsiativnoe-byudzhetirovanie">Подробнее</a></p>
                    
                    
                </div>

            </li>

                </ul>

                <a href="#" class="uk-slidenav uk-slidenav-contrast uk-slidenav-previous uk-hidden-touch" data-uk-slideset-item="previous"></a>
        <a href="#" class="uk-slidenav uk-slidenav-contrast uk-slidenav-next uk-hidden-touch" data-uk-slideset-item="next"></a>
        
    </div>

    
        <ul class="uk-slideset-nav uk-dotnav uk-flex-center uk-margin-bottom-remove"><li data-uk-slideset-item="0" class=""><a></a></li><li data-uk-slideset-item="1" class="uk-active"><a></a></li><li data-uk-slideset-item="2" class=""><a></a></li><li data-uk-slideset-item="3" class=""><a></a></li></ul>
    
    
</div>
</div></div></div>
</section>
        
        
        
        
                <div id="tm-main" class="uk-grid" data-uk-grid-match="" data-uk-grid-margin="">

                        <div class="tm-main uk-width-large-3-4 uk-flex-order-last uk-row-first" style="min-height: 1114px;">

                                <section id="tm-main-top" class="tm-main-top uk-grid" data-uk-grid-match="{target:'&gt; div &gt; .uk-panel'}" data-uk-grid-margin="">
<div class="uk-width-1-1 uk-row-first"><div class="uk-panel">
	<div id="home-news">

<div id="wk-gride51" class="uk-grid-width-1-1 uk-grid-width-small-1-2 uk-grid-width-medium-1-3 uk-grid uk-grid-match home-news" data-uk-grid-match="{target:'&gt; div &gt; .uk-panel', row:true}" data-uk-grid-margin="">


    
    <div class="uk-row-first">
    
<div class="uk-panel uk-panel-box" style="min-height: 447px;">

    <div class="uk-panel-teaser">

        <figure class="uk-overlay uk-overlay-hover ">

            <img src="/media/widgetkit/25-27.05.2026_ИБ-03d55ac65ee57adbddd136b4379ab4b4.jpg" alt="Минфин России, НИФИ и Правительство Калужской области провели II Всероссийскую конференцию по финансированию инициативного бюджетирования" width="800" height="500">
            
                        <div class="uk-overlay-panel uk-overlay-background uk-overlay-fade"></div>
            
                            <div class="uk-overlay-panel uk-overlay-icon uk-overlay-fade"></div>
            
                                                                        <a class="uk-position-cover" href="#wk-3e51" data-index="0" data-uk-modal="" title="Минфин России, НИФИ и Правительство Калужской области провели II Всероссийскую конференцию по финансированию инициативного бюджетирования"></a>
                                                
        </figure>

        <div class="tm-tag-border"></div>
    </div>

        <div class="uk-flex uk-flex-middle uk-flex-wrap uk-clearfix uk-margin" data-uk-margin="">

                    <span class="uk-badge">Новости НИФИ</span>
        
                <div class="uk-flex-item-auto uk-float-left uk-margin-small-top">

                        <div class="gallery-date uk-margin-bottom">
                <span>29.05.2026</span>
            </div>
            
                        <h3 class="gallery-modal-title uk-panel-title uk-margin-bottom-remove is-truncated" style="overflow-wrap: break-word;">
                <a href="#wk-3e51" data-index="0" data-uk-modal="" title="Минфин России, НИФИ и Правительство Калужской области провели II Всероссийскую конференцию по финансированию инициативного бюджетирования" style="display: inline;"> 
                    Минфин России, НИФИ и Правительство Калужской области провели II ...</a></h3>
            
            
        </div>
        
        <div class="uk-grid uk-grid-small uk-float-right uk-margin-small-top" data-uk-grid-margin="">

                        <!--<a class="tm-button-arrow" href="#wk-3e51" data-index="0" data-uk-modal title="Минфин России, НИФИ и Правительство Калужской области провели II Всероссийскую конференцию по финансированию инициативного бюджетирования">  </a>-->
            <div class="button__more uk-row-first"><a '="" .="" class="tm-button-arrow" href="#wk-3e51" data-index="0" data-uk-modal="" title="Минфин России, НИФИ и Правительство Калужской области провели II Всероссийскую конференцию по финансированию инициативного бюджетирования"></a></div>
            
            
        </div>

    </div>
    
</div>    </div>

    
    
    <div>
    
<div class="uk-panel uk-panel-box" style="min-height: 447px;">

    <div class="uk-panel-teaser">

        <figure class="uk-overlay uk-overlay-hover ">

            <img src="/media/widgetkit/18-22.05.26_ИБ-bb5067d4892e42f8fb159989262a2eae.jpg" alt="Россия получила еще 36 специалистов по инициативному бюджетированию" width="800" height="500">
            
                        <div class="uk-overlay-panel uk-overlay-background uk-overlay-fade"></div>
            
                            <div class="uk-overlay-panel uk-overlay-icon uk-overlay-fade"></div>
            
                                                                        <a class="uk-position-cover" href="#wk-3e51" data-index="1" data-uk-modal="" title="Россия получила еще 36 специалистов по инициативному бюджетированию"></a>
                                                
        </figure>

        <div class="tm-tag-border"></div>
    </div>

        <div class="uk-flex uk-flex-middle uk-flex-wrap uk-clearfix uk-margin" data-uk-margin="">

                    <span class="uk-badge">Новости НИФИ</span>
        
                <div class="uk-flex-item-auto uk-float-left uk-margin-small-top">

                        <div class="gallery-date uk-margin-bottom">
                <span>27.05.2026</span>
            </div>
            
                        <h3 class="gallery-modal-title uk-panel-title uk-margin-bottom-remove" style="overflow-wrap: break-word;">
                <a href="#wk-3e51" data-index="1" data-uk-modal="" title="Россия получила еще 36 специалистов по инициативному бюджетированию"> 
                    Россия получила еще 36 специалистов по инициативному бюджетированию                </a>
            </h3>
            
            
        </div>
        
        <div class="uk-grid uk-grid-small uk-float-right uk-margin-small-top" data-uk-grid-margin="">

                        <!--<a class="tm-button-arrow" href="#wk-3e51" data-index="1" data-uk-modal title="Россия получила еще 36 специалистов по инициативному бюджетированию">  </a>-->
            <div class="button__more uk-row-first"><a '="" .="" class="tm-button-arrow" href="#wk-3e51" data-index="1" data-uk-modal="" title="Россия получила еще 36 специалистов по инициативному бюджетированию"></a></div>
            
            
        </div>

    </div>
    
</div>    </div>

    
    
    <div>
    
<div class="uk-panel uk-panel-box" style="min-height: 447px;">

    <div class="uk-panel-teaser">

        <figure class="uk-overlay uk-overlay-hover ">

            <img src="/media/widgetkit/DSC06035-f00b1ae0cee68c5ee8d546b472a00c33.jpg" alt="Эксперты НИФИ представили свои предложения по развитию налоговой системы и оценке эффективности бюджетных расходов Республики Узбекистан" width="800" height="500">
            
                        <div class="uk-overlay-panel uk-overlay-background uk-overlay-fade"></div>
            
                            <div class="uk-overlay-panel uk-overlay-icon uk-overlay-fade"></div>
            
                                                                        <a class="uk-position-cover" href="#wk-3e51" data-index="2" data-uk-modal="" title="Эксперты НИФИ представили свои предложения по развитию налоговой системы и оценке эффективности бюджетных расходов Республики Узбекистан"></a>
                                                
        </figure>

        <div class="tm-tag-border"></div>
    </div>

        <div class="uk-flex uk-flex-middle uk-flex-wrap uk-clearfix uk-margin" data-uk-margin="">

                    <span class="uk-badge">Новости НИФИ</span>
        
                <div class="uk-flex-item-auto uk-float-left uk-margin-small-top">

                        <div class="gallery-date uk-margin-bottom">
                <span>25.05.2026</span>
            </div>
            
                        <h3 class="gallery-modal-title uk-panel-title uk-margin-bottom-remove is-truncated" style="overflow-wrap: break-word;">
                <a href="#wk-3e51" data-index="2" data-uk-modal="" title="Эксперты НИФИ представили свои предложения по развитию налоговой системы и оценке эффективности бюджетных расходов Республики Узбекистан" style="display: inline;"> 
                    Эксперты НИФИ представили свои предложения по развитию налоговой системы и оценке ...</a></h3>
            
            
        </div>
        
        <div class="uk-grid uk-grid-small uk-float-right uk-margin-small-top" data-uk-grid-margin="">

                        <!--<a class="tm-button-arrow" href="#wk-3e51" data-index="2" data-uk-modal title="Эксперты НИФИ представили свои предложения по развитию налоговой системы и оценке эффективности бюджетных расходов Республики Узбекистан">  </a>-->
            <div class="button__more uk-row-first"><a '="" .="" class="tm-button-arrow" href="#wk-3e51" data-index="2" data-uk-modal="" title="Эксперты НИФИ представили свои предложения по развитию налоговой системы и оценке эффективности бюджетных расходов Республики Узбекистан"></a></div>
            
            
        </div>

    </div>
    
</div>    </div>

    
</div>



<div id="wk-3e51" class="uk-modal">
    <span class="sl-nav sl-prev"></span>
    <span class="sl-nav sl-next"></span>

    <div class="uk-modal-dialog uk-modal-dialog-large gallery-modal-gialog">

        <button class="uk-modal-close uk-close" type="button"></button>

        <div class="uk-grid" data-uk-grid-margin="">

            <div class="uk-width-medium-1-1 uk-flex uk-flex-middle uk-flex-center uk-container-center uk-row-first">

                <div class="lightbox-content-inner uk-panel-body uk-width-1-1  uk-overflow-container" data-uk-slideshow="" data-uk-check-display="">
                    
                    <a style="display: none" href="#" class="uk-slidenav  uk-slidenav-previous uk-hidden-touch" data-uk-slideshow-item="previous"></a>
                    <a style="display: none" href="#" class="uk-slidenav  uk-slidenav-next uk-hidden-touch" data-uk-slideshow-item="next"></a>

                    <ul class="uk-slideshow" style="height: 0px;">
                                                <li data-slideshow-slide="html" aria-hidden="false" class="uk-active" style="height: 0px;">
                                                            <div class="gallery-modal-badge">
                                    Новости НИФИ                                </div>
                            
                            <a class="news-permalink" href="/ru/news/news-ru/novosti/2918-minfin-rossii-nifi-i-pravitelstvo-kaluzhskoj-oblasti-proveli-ii-vserossijskuyu-konferentsiyu-po-finansirovaniyu-initsiativnogo-byudzhetirovaniya" target="_blank"><i class="uk-icon-link"></i> Ссылка на новость</a>
                            
                                                        <div class="gallery-modal-date">
                                <span>29.05.2026</span>
                            </div>
                            
                                                        <h3 class="uk-h4">Минфин России, НИФИ и Правительство Калужской области провели II Всероссийскую конференцию по финансированию инициативного бюджетирования</h3>
                            
                                                        <div class="gallery-modal-content-full uk-margin-top "><p style="text-align: justify;"></p>

<p style="text-align: justify;">26-27 мая 2026 года в Калуге состоялась II Всероссийская конференция «Финансирование и софинансирование инициативного бюджетирования в Российской Федерации». Организаторами мероприятия выступили Правительство Калужской области, Министерство финансов РФ и <a href="http://www.nifi.ru">НИФИ Минфина России</a>.</p>
<p style="text-align: justify;">Конференция объединила более 100 представителей федеральных и региональных органов власти, экспертного сообщества, финансовых институтов, муниципалитетов и практиков инициативного бюджетирования из 28 регионов страны. В течение двух дней участники обсуждали ключевые вопросы развития инициативного бюджетирования в России, включая поиск баланса между государственным, муниципальным и частным финансированием, совершенствование проектного и программного подходов, а также внедрение современных цифровых и финансовых инструментов поддержки инициатив граждан.</p>
<p style="text-align: justify;">Одной из центральных тем обсуждения стали результаты развития инициативного бюджетирования в России. По данным Министерства финансов РФ, в 2025 году общая стоимость реализованных проектов инициативного бюджетирования достигла 67,7 млрд рублей, что почти на 13% превышает показатель 2024 года. Вместе с тем эксперты отметили снижение количества реализованных проектов – впервые за последние десять лет.</p>
<p style="text-align: justify;"><em>«Отраслевая структура реализованных проектов с применением инициативного бюджетирования сохраняет социально-практическую направленность. Наибольший интерес граждан по-прежнему сосредоточен на благоустройстве общественных пространств и дворовых территорий, ремонте дорог, создании детских площадок. Есть проекты в сферах культуры, образования и спорта»</em>, &shy;&shy;– отметил <strong>Николай Бегчин</strong>, заместитель министра финансов РФ.&nbsp;</p>
<p style="text-align: justify;">Особое внимание на конференции было уделено региональному опыту. Губернатор Калужской области <strong>Владислав Шапша</strong> отметил, что регион развивает инициативное бюджетирование с 2017 года. <em>«За это время в Калужской области реализовано порядка 1800 проектов на сумму более 2 млрд рублей. Но главный результат – это изменение отношения людей к происходящему вокруг, формирование чувства сопричастности и ответственности за развитие своих территорий»</em>, – отметил глава региона.</p>
<p style="text-align: justify;">Свои лучшие практики и подходы к развитию инициативного бюджетирования также представили делегации Санкт-Петербурга, Алтайского края, Новгородской области, Ямало-Ненецкого автономного округа и Республики Саха (Якутия).</p>
<p style="text-align: justify;">Значительный блок дискуссий был посвящен развитию современных финансовых и цифровых инструментов поддержки инициативного бюджетирования. Эксперты обсудили технологии, способные в ближайшие годы существенно изменить механизмы участия граждан в бюджетном процессе. Особое внимание было уделено технологиям искусственного интеллекта.</p>
<p style="text-align: justify;">По мнению участников конференции, использование ИИ в перспективе может снизить бюрократическую нагрузку до 70%, ускорить обработку заявок, повысить качество сопровождения проектов и расширить вовлеченность граждан. В числе наиболее перспективных инструментов также были названы возможности платформы «Госуслуги», включая цифровой профиль гражданина и единую биометрическую систему, а также применение системы быстрых платежей для поддержки гражданских инициатив.</p>
<p style="text-align: justify;">Во второй день конференции обсуждение современных технологий продолжилось в рамках специализированных секций, посвященных платформенным решениям, платежным инструментам и искусственному интеллекту.</p>
<p style="text-align: justify;">Руководитель Центра инициативного бюджетирования НИФИ Владимир Вагин рассказал о видении продукта на ИИ: «Это должно быть платформенное решение на основе искусственного интеллекта для инициативного бюджетирования, которое позволит сократить путь от идеи до реализованного проекта. Подчеркну – это должно быть решение, которое позволит каждому гражданину, который хотел бы сделать свой проект, создать его самостоятельно с помощью ИИ».</p>
<p style="text-align: justify;">Кроме того, экспертами были представлены ИИ-агент по инициативному бюджетированию, цифровая платформа с геоинформационными сервисами, а также краудфандинговые механизмы поддержки инициатив граждан.</p>
<p style="text-align: justify;">Практическая часть программы включала выезд в Дзержинский округ Калужской области, где участники ознакомились с успешно реализованными проектами инициативного бюджетирования и обсудили механизмы взаимодействия органов власти и местных сообществ.</p>
<p style="text-align: justify;">Участники конференции отметили, что инициативное бюджетирование продолжает оставаться одним из наиболее эффективных механизмов вовлечения граждан в принятие бюджетных решений, а дальнейшее развитие цифровых технологий и финансовых инструментов открывает новые возможности для масштабирования лучших региональных практик по всей стране.</p>
<p style="text-align: justify;">Запись первого дня конференции: <a href="https://vk.com/video-145525160_456239260"></a><a href="https://vk.com/video-145525160_456239260">https://vk.com/video-145525160_456239260</a></p>
<p style="text-align: justify;">Запись второго дня конференции: <a href="https://vk.com/video-145525160_456239263"></a><a href="https://vk.com/video-145525160_456239263">https://vk.com/video-145525160_456239263</a></p></div>
                            
                        </li>
                                            <li data-slideshow-slide="html" aria-hidden="true" style="height: 0px;">
                                                            <div class="gallery-modal-badge">
                                    Новости НИФИ                                </div>
                            
                            <a class="news-permalink" href="/ru/news/news-ru/novosti/2919-rossiya-poluchila-eshche-36-spetsialistov-po-initsiativnomu-byudzhetirovaniyu" target="_blank"><i class="uk-icon-link"></i> Ссылка на новость</a>
                            
                                                        <div class="gallery-modal-date">
                                <span>27.05.2026</span>
                            </div>
                            
                                                        <h3 class="uk-h4">Россия получила еще 36 специалистов по инициативному бюджетированию</h3>
                            
                                                        <div class="gallery-modal-content-full uk-margin-top "><p style="text-align: justify;">С 18 по 22 мая 2026 года в Москве прошла очередная программа повышения квалификации «Инициативное бюджетирование». Программа проводится <a href="http://www.nifi.ru">НИФИ Минфина России</a> в целях подготовки специалистов в области инициативного бюджетирования.</p>
<p style="text-align: justify;">Участниками программы стали 36 человек из 12 субъектов Российской Федерации: представители региональных и муниципальных органов власти, а также общественных организаций.</p>
<p style="text-align: justify;">В рамках программы слушатели узнали:</p>
<ul style="text-align: justify;">
<li>о месте инициативного бюджетирования в системе участия граждан в государственном и муниципальном управлении;</li>
<li>законодательном регулировании инструмента;</li>
<li>современных подходах к развитию практик;</li>
<li>формировании инфраструктуры сопровождения инициативного бюджетирования;</li>
<li>процессах цифровизации;</li>
<li>механизмах вовлечения школьников и молодежи в инициативное бюджетирование.</li>
</ul>
<p style="text-align: justify;">Также состоялись практические тренинги по подготовке документации проектов инициативного бюджетирования и основам модерации диалога.</p>
<p style="text-align: justify;">Объем курса обучения составил 44 часа. По итогам программы слушатели получили удостоверения, подтверждающие прохождение обучения.</p></div>
                            
                        </li>
                                            <li data-slideshow-slide="html" aria-hidden="true" style="height: 0px;">
                                                            <div class="gallery-modal-badge">
                                    Новости НИФИ                                </div>
                            
                            <a class="news-permalink" href="/ru/news/news-ru/novosti/2917-eksperty-nifi-predstavili-svoi-predlozheniya-po-razvitiyu-nalogovoj-sistemy-i-otsenke-effektivnosti-byudzhetnykh-raskhodov-respubliki-uzbekistan" target="_blank"><i class="uk-icon-link"></i> Ссылка на новость</a>
                            
                                                        <div class="gallery-modal-date">
                                <span>25.05.2026</span>
                            </div>
                            
                                                        <h3 class="uk-h4">Эксперты НИФИ представили свои предложения по развитию налоговой системы и оценке эффективности бюджетных расходов Республики Узбекистан</h3>
                            
                                                        <div class="gallery-modal-content-full uk-margin-top "><p>21 мая 2026 года в Институте&nbsp;сокращения доли теневой экономики, совершенствования налогового и таможенного администрирования, фискального анализа при Министерстве экономики и финансов Республики Узбекистан (далее - Институт) прошли семинары по направлениям Программы двустороннего сотрудничества между Министерством финансов Российской Федерации и Министерством экономики и финансов Республики Узбекистан.</p>
<p>В первой половине дня состоялся семинар&nbsp;в рамках направления&nbsp;<strong><em>«Подготовка рекомендаций по разработке налоговой политики Республики Узбекистан на среднесрочную перспективу в целях увеличения налоговых доходов бюджета и повышения прозрачности бизнеса».</em></strong></p>
<p>На семинаре присутствовали заместитель директора Института&nbsp;<strong>Дилшод&nbsp;</strong><strong>Султанов</strong>, начальник отдела анализа и разработки политики в области косвенных налогов, таможенных платежей, а также налоговых и таможенных льгот Минэкономфина&nbsp;<strong>Умиджон Султанов</strong>, главный специалист отдела&nbsp;<strong>Нодирбек Садуллаев</strong>, и другие сотрудники министерства и Института.</p>
<p>Эксперты Программы&nbsp;<strong>Сергей Шаталов, Миляуша Пинская, Надежда Вишневская,</strong>&nbsp;<strong>Юлия Стешенко и Родион Балакин&nbsp;</strong>представили партнерам ряд предложений и наработок по налоговой системе Республики Узбекистан. Так, были представлены предложения по совершенствованию режима налогообложения ИП и самозанятых граждан в Узбекистане, методологические подходы к оценке необходимости введения налога на цифровые услуги, а также представлен обзор системы&nbsp;налогообложения электронной коммерции в Республике Узбекистан. После семинара состоялась рабочая встреча&nbsp;<strong>Сергея Шаталова и Миляуши Пинской с Дилшодом Султановым,&nbsp;</strong>на которой обсуждались перспективы сотрудничества по вопросам совершенствования оценки эффективности налоговых льгот и налогообложения недвижимости.</p>
<p>В этот же день в стенах Института прошел семинар по направлению&nbsp;<strong><em>«Совершенствование системы оценки эффективности бюджетных расходов и внедрение инструмента бюджетных обзоров в Республике Узбекистан»</em></strong><strong><em>.</em></strong></p>
<p>Со стороны Республики Узбекистан в нем приняли участие первый заместитель директора Института&nbsp;<strong>Дилшод Пулатов</strong>, директор департамента комплексного развития регионов Минэкономфина Узбекистана&nbsp;<strong>Курбанмурат Тапаров&nbsp;</strong>и<strong>&nbsp;</strong>другие сотрудники департамента.</p>
<p>Вместе с российскими экспертами&nbsp;<strong>Алексеем Поповым, Александром Ковалевским, Сергеем Шориным и Денисом Догдановым</strong>&nbsp;стороны рассмотрели проблемы оценки эффективности финансирования программ, направленных на развитие махаллей и инфраструктуры в Республике Узбекистан, и запланировали этапы дальнейшей работы по совершенствованию подходов к рейтингованию местных инвестиционных проектов, использования моделей пространственного развития территорий, и доработке соответствующей нормативной базы.<br><br><img src="/images/FILES/DSC06035.jpg" width="300" alt="DSC06035">&nbsp;&nbsp;<img src="/images/FILES/DSC06076.jpg" width="300" alt="DSC06076"><br><br><img src="/images/FILES/DSC06053.jpg" width="300" alt="DSC06053">&nbsp;&nbsp;<img src="/images/FILES/DSC06224.jpg" width="300" alt="DSC06224"><br><br><br><img src="/images/FILES/DSC06329.jpg" width="300" alt="DSC06329">&nbsp;&nbsp;<img src="/images/FILES/DSC06372.jpg" width="300" alt="DSC06372"><br><br><img src="/images/FILES/DSC06276.jpg" width="300" alt="DSC06276">&nbsp;&nbsp;<img src="/images/FILES/DSC06379.jpg" width="300" height="200" alt="DSC06379"></p></div>
                            
                        </li>
                                        </ul>

                </div>

            </div>
        </div>

    </div>
</div>



</div>
<div id="home-all-news" class="uk-cover-background uk-position-relative uk-margin-large-top" style="height: 70px; background-image: url('/images/archive.png');">
	<div class="uk-position-cover uk-flex uk-flex-center uk-flex-middle">
		<h3 class="uk-text-center uk-margin-top"><a href="/news" style="font-size: 28px; font-family: 'LatoLight' !important;">Все новости</a></h3>
		<div>&nbsp;</div>
	</div>
</div></div></div>
                </section>
                
                                <main id="tm-content" class="tm-content">

                    
                    <div id="system-message-container">
</div>

<article class="uk-article tm-article  tm-article-box  ">

	<div class="tm-article-container ">

         

		    
        

					
		
		
		
		
		
		
		
	</div>

	
</article>

                </main>
                
                                <section id="tm-main-bottom" class="tm-main-bottom uk-grid" data-uk-grid-match="{target:'&gt; div &gt; .uk-panel'}" data-uk-grid-margin="">
                    
<div class="uk-width-1-1 uk-row-first"><div class="uk-panel">

<div id="home-training">
<div id="wk-f8d" class="tm-slideshow-panel-monday  ">
    <div class="uk-panel uk-panel-box uk-padding-remove">

                <div class="uk-grid uk-grid-collapse uk-grid-match uk-flex-middle" data-uk-grid-margin="">
            <div class="uk-width-small-3-5">
        
                <div data-uk-slideshow="{duration: 800,autoplay: true }">
                    <ul class="uk-slideshow " style="height: 499px;">
                        
                        
                        <li class="uk-active" data-slideshow-slide="html" aria-hidden="false" style="animation-duration: 800ms; opacity: 1; height: 499px;">

                            <div class="uk-panel-body uk-text-left">

                                
                                
                                                                <div class=" uk-margin-top"><p class="training-slide-heading">Дистанционное обучение</p>
<p>Приглашаем на курсы повышения квалификации:</p>
<p>
    </p><ul>
        <li>Экономия средств и времени, возможность обучения из любой точки страны</li>
        <li>Рассмотрение вопросов в сфере государственного (муниципального) управления</li>
        <li>Рассмотрение новых федеральных стандартов ведения бухгалтерского и
    бюджетного учета организаций государственного сектора</li>
	</ul>
<p>
<a class="uk-button uk-button-link uk-margin-small-top" href="/ru/activity/education" style="border: 1px solid #009447;">ПЕРЕЙТИ К СПИСКУ ПРОГРАММ</a>  

 

</p></div>
                                
                                
                            </div>

                        </li>

                    
                        
                        <li class="" data-slideshow-slide="html" aria-hidden="true" style="animation-duration: 800ms; opacity: 0; height: 499px;">

                            <div class="uk-panel-body uk-text-left">

                                
                                
                                                                <div class=" uk-margin-top"><p class="training-slide-heading">Программа повышения квалификации «Международные стандарты финансовой отчетности»</p>
<p>Применение новых федеральных стандартов бухгалтерского учета организаций государственного сектора:</p>
<p>
    </p><ul>
        <li>«Основные средства»</li>
        <li>«Концептуальные основы»</li>
        <li>«Представление бухгалтерской (финансовой) отчетности»</li>
        <li>«Аренда»</li>
        <li>«Обесценение активов»</li>
	</ul>
<p>
<a class="uk-button uk-button-link uk-margin-small-top" href="/ru/activity/education" style="border: 1px solid #009447;">ПЕРЕЙТИ К СПИСКУ ПРОГРАММ</a>  </p></div>
                                
                                
                            </div>

                        </li>

                    
                        
                        <li class="" data-slideshow-slide="html" aria-hidden="true" style="animation-duration: 800ms; opacity: 0; height: 499px;">

                            <div class="uk-panel-body uk-text-left">

                                
                                
                                                                <div class=" uk-margin-top"><p class="training-slide-heading">Программа повышения квалификации «Повышение эффективности управления региональными финансами»</p>
<p>Эффективное управление региональными финансами за счёт внедрения программ целевого бюджетного планирования, повышения налоговых доходов, оптимизации мер социальной поддержки, реализации программ поддержки местных инициатив.</p>
<a class="uk-button uk-button-link uk-margin-small-top" href="/ru/activity/education/educational-program1" style="border: 1px solid #009447;">ПЕРЕЙТИ К ОПИСАНИЮ ПРОГРАММЫ</a></div>
                                
                                
                            </div>

                        </li>

                    
                        
                        <li class="" data-slideshow-slide="html" aria-hidden="true" style="animation-duration: 800ms; opacity: 0; height: 499px;">

                            <div class="uk-panel-body uk-text-left">

                                
                                
                                                                <div class=" uk-margin-top"><p class="training-slide-heading">Информация предоставляется в удобном и современном формате</p>
<p>Современная платформа дистанционного обучения: взаимодействие сообщества обучающихся и преподавателей, проверка усвоения материала, интерактивные уроки на компьютере или мобильных устройствах, включающие материалы, видео-лекции и практические задания.</p>
<a class="uk-button uk-button-link uk-margin-small-top" href="/ru/activity/education" style="border: 1px solid #009447;">ПЕРЕЙТИ К СПИСКУ ПРОГРАММ</a></div>
                                
                                
                            </div>

                        </li>

                                        </ul>

                                        <div class="uk-position-top-right ">
                            <a href="#" class="uk-slidenav  uk-slidenav-previous" data-uk-slideshow-item="previous"></a>
                            <a href="#" class="uk-slidenav  uk-slidenav-next" data-uk-slideshow-item="next"></a>
                    </div>
                    
                </div>

                    </div>

            <div class="uk-width-small-2-5 uk-flex-order-first-small uk-text-center uk-row-first">
                
<div class="tm-slide-media uk-position-relative" data-uk-slideshow="{duration: 800,autoplay: true }">

    <ul class="uk-slideshow " style="height: 471px;">
        
            <li style="min-height: 471px; animation-duration: 800ms; opacity: 1; height: 471px;" data-slideshow-slide="img" aria-hidden="false" class="uk-active"><div class="uk-cover-background uk-position-cover" style="background-image: url(&quot;/images/training/3-3.jpg&quot;);"></div>
                <img src="/images/training/3-3.jpg" alt="Дистанционное обучение" style="width: 100%; height: auto; opacity: 0;">            </li>

        
            <li style="min-height: 471px; animation-duration: 800ms; opacity: 0; height: 471px;" data-slideshow-slide="img" aria-hidden="true" class=""><div class="uk-cover-background uk-position-cover" style="background-image: url(&quot;/images/training/URF.jpg&quot;);"></div>
                <img src="/images/training/URF.jpg" alt="Программа повышения квалификации «Международные стандарты финансовой отчетности»" style="width: 100%; height: auto; opacity: 0;">            </li>

        
            <li style="min-height: 471px; animation-duration: 800ms; opacity: 0; height: 471px;" data-slideshow-slide="img" aria-hidden="true" class=""><div class="uk-cover-background uk-position-cover" style="background-image: url(&quot;/images/training/FinOtchet.jpg&quot;);"></div>
                <img src="/images/training/FinOtchet.jpg" alt="Программа повышения квалификации «Повышение эффективности управления региональными финансами»" style="width: 100%; height: auto; opacity: 0;">            </li>

        
            <li style="min-height: 471px; animation-duration: 800ms; opacity: 0; height: 471px;" data-slideshow-slide="img" aria-hidden="true" class=""><div class="uk-cover-background uk-position-cover" style="background-image: url(&quot;/images/training/5-2.png&quot;);"></div>
                <img src="/images/training/5-2.png" alt="Информация  предоставляется  в удобном и современном  формате" style="width: 100%; height: auto; opacity: 0;">            </li>

            </ul>

</div>
            </div>
        </div>
        
    </div>
</div>


</div></div></div>
                </section>
                
            </div>
            
                                                            <aside class="tm-sidebar-a uk-width-large-1-4 uk-flex-order-last" style="min-height: 1114px;"><div class="uk-panel uk-panel-box uk-panel-header home-journal-sidebar" style="height: 419px;">
	<div class="uk-panel-teaser"><a href="/activity/journal"><img src="/images/home-journal_new.jpg" alt="Финансовый журнал"></a></div>
<div id="journal-links"><a href="/activity/journal#about"><span>О журнале</span><span class="journal-about"></span></a>

<a href="/activity/journal#subscribe"><span>Подписка</span><span class="journal-subscribe"></span></a></div>
<p><a href="http://www.finjournal-nifi.ru/ru/" target="_blank" rel="noopener"><span>Официальный сайт</span><span class="journal-subscribe"></span></a></p></div>
<div class="uk-panel uk-panel-box  uk-padding-remove minfin-link">
	<div><a class="sidebar_minfin" href="https://www.minfin.ru" target="_blank" rel="noopener">
<p class="sidebar_minfin-text"><b>Минфин России</b> <i>официальный сайт</i></p>
</a></div></div>
<div class="uk-panel uk-panel-box uk-padding-remove education-link">
	<div><a class="sidebar_education" href="http://www.nifi.ru/ru/about/educational-organization" target="_blank" rel="noopener">
<span class="sidebar_education-text">СВЕДЕНИЯ ОБ ОРГАНИЗАЦИИ, ОСУЩЕСТВЛЯЮЩЕЙ ОБУЧЕНИЕ</span>
</a></div></div>
<div class="uk-panel uk-panel-box uk-panel-header home-childbudg-sidebar">
	<div>
<h3 class="uk-panel-title">Детский бюджет в регионах России</h3>
<div class="blockimgtxt">
<div class="uk-vertical-align">
<div class="uk-vertical-align-middle"><a href="/ru/activity/research-projects/detskij-byudzhet"><img style="width: 231px; height: 100%;" src="/images/child_budget_new150322.svg" alt="Детский бюджет"></a></div>
</div>
</div>
</div></div>
<div class="uk-panel uk-panel-box uk-panel-header home-aspire-sidebar-new">
	<!--<div>
<h3 class="uk-panel-title">ASPIRE</h3>
<div class="uk-vertical-align" style="height: 220px;">
<div class="uk-vertical-align-middle" style="width: 216px;"><a href="http://aspire.nifi.ru"><img src="/images/ASPIRE.svg" alt="ASPIRE" style="width: 100%; height: 100%;" /></a></div>
</div>
<div class="uk-badge aspire-badge">Атлас индикаторов<br />социальной защиты</div>
</div> -->
<div>
<h3 class="uk-panel-title">ASPIRE</h3>
<div class="blockimgtxt">
<div class="uk-vertical-align">
<div class="uk-vertical-align-middle"><a href="http://aspire.nifi.ru"> <img src="/images/ASPIRE.svg" alt="ASPIRE" style="width: 200px; height: 100%;"> </a></div>
</div>
<div class="uk-badge aspire-badge">Атлас индикаторов социальной защиты</div>
</div>
</div></div>

</aside>
                        
        </div>
        
        
        
        
        
    </div>
        
        
        
        
        
        
        <section class="hero">
                <div class="hero-text">
                    <h1><?= e(photoHomeText('hero_title')) ?></h1>
                    <p><?= e(photoHomeText('hero_text')) ?></p>
                    <a href="<?= appUrl('pages/articles.php?lang=' . urlencode($currentLang)) ?>" class="gold-btn">
                        <?= e(photoHomeText('more')) ?>
                    </a>
                </div>

                <div
                    class="hero-map <?= $heroMapImage !== '' ? 'has-image' : '' ?>"
                    <?php if ($heroMapImage !== ''): ?>
                        style="background-image: url('<?= e($heroMapImage) ?>');"
                    <?php endif; ?>
                >
                    <div class="map-box">
                        <div class="map-shape"></div>
                        <div class="map-dot"></div>
                        <div class="map-label">Душанбе - Маркази молиявӣ</div>
                    </div>
                </div>
            </section>

            <div class="slider-dots">• • •</div>

            <section class="feature-row">
                <article class="feature-card">
                    <div
                        class="feature-img research <?= $researchImage !== '' ? 'has-image' : '' ?>"
                        <?php if ($researchImage !== ''): ?>
                            style="background-image: url('<?= e($researchImage) ?>');"
                        <?php endif; ?>
                    >
                        <?= $researchImage === '' ? '⌕' : '' ?>
                    </div>

                    <div class="feature-body">
                        <h2><?= e(photoHomeText('research_card')) ?></h2>
                        <p><?= e(photoHomeText('research_text')) ?></p>
                        <a href="<?= appUrl('pages/articles.php?lang=' . urlencode($currentLang)) ?>" class="gold-btn">
                            <?= e(photoHomeText('more')) ?>
                        </a>
                    </div>
                </article>

                <article class="feature-card">
                    <div
                        class="feature-img events <?= $eventsImage !== '' ? 'has-image' : '' ?>"
                        <?php if ($eventsImage !== ''): ?>
                            style="background-image: url('<?= e($eventsImage) ?>');"
                        <?php endif; ?>
                    >
                        <?= $eventsImage === '' ? '▣' : '' ?>
                    </div>

                    <div class="feature-body">
                        <h2><?= e(photoHomeText('events_card')) ?></h2>
                        <p><?= e(photoHomeText('events_text')) ?></p>
                        <a href="<?= appUrl('pages/news.php?lang=' . urlencode($currentLang)) ?>" class="gold-btn">
                            <?= e(photoHomeText('more')) ?>
                        </a>
                    </div>
                </article>

                <article class="feature-card">
                    <div
                        class="feature-img budget <?= $budgetImage !== '' ? 'has-image' : '' ?>"
                        <?php if ($budgetImage !== ''): ?>
                            style="background-image: url('<?= e($budgetImage) ?>');"
                        <?php endif; ?>
                    >
                        <?= $budgetImage === '' ? '▥' : '' ?>
                    </div>

                    <div class="feature-body">
                        <h2><?= e(photoHomeText('interactive_card')) ?></h2>
                        <p><?= e(photoHomeText('budget_text')) ?></p>
                        <a href="<?= appUrl('pages/documents.php?lang=' . urlencode($currentLang)) ?>" class="gold-btn">
                            <?= e(photoHomeText('more')) ?>
                        </a>
                    </div>
                </article>

                <article class="feature-card">
                    <div
                        class="feature-img journal <?= $journalImage !== '' ? 'has-image' : '' ?>"
                        <?php if ($journalImage !== ''): ?>
                            style="background-image: url('<?= e($journalImage) ?>');"
                        <?php endif; ?>
                    >
                        <?= $journalImage === '' ? 'Ж' : '' ?>
                    </div>

                    <div class="feature-body">
                        <h2><?= e(photoHomeText('journal')) ?></h2>
                        <p><?= e(photoHomeText('journal_text')) ?></p>
                        <a href="<?= appUrl('pages/documents.php?lang=' . urlencode($currentLang)) ?>" class="gold-btn">
                            <?= e(photoHomeText('more')) ?>
                        </a>
                    </div>
                </article>
            </section>

            <section class="news-layout">
                <div class="news-main">
                    <div class="section-title">
                        <?= e(photoHomeText('all_news')) ?>
                    </div>

                    <?php if (!empty($news)): ?>
                        <?php
                        $mainNews = $news[0];
                        $newsTitle = photoHomeValue($mainNews, 'title');
                        $newsText = photoHomeValue($mainNews, 'short_description');

                        if ($newsText === '') {
                            $newsText = photoHomeValue($mainNews, 'content');
                        }

                        $newsSlug = trim((string)($mainNews['slug'] ?? ''));
                        $newsUrl = $newsSlug !== ''
                            ? appUrl('pages/news-details.php?slug=' . urlencode($newsSlug) . '&lang=' . urlencode($currentLang))
                            : appUrl('pages/news.php?lang=' . urlencode($currentLang));

                        $newsImage = photoUploadedImage('news', $mainNews['image'] ?? '');
                        $doctorImage = $newsImage !== '' ? $newsImage : photoHomeImage('doctor');
                        ?>
                        <article class="big-news">
                            <div
                                class="doctor-card <?= $doctorImage !== '' ? 'has-image' : '' ?>"
                                <?php if ($doctorImage !== ''): ?>
                                    style="background-image: url('<?= e($doctorImage) ?>');"
                                <?php endif; ?>
                            >
                                <div class="person-placeholder"></div>
                                <div class="doctor-name">ИНСТИТУТ</div>
                            </div>

                            <div class="big-news-body">
                                <div class="arrows">‹ ›</div>
                                <h2><?= e($newsTitle) ?></h2>

                                <?php if ($newsText !== ''): ?>
                                    <p><?= e(photoHomeShort($newsText, 220)) ?></p>
                                <?php endif; ?>

                                <a href="<?= e($newsUrl) ?>" class="gold-btn">
                                    <?= e(photoHomeText('read_start')) ?>
                                </a>
                            </div>
                        </article>
                    <?php else: ?>
                        <?php $doctorImage = photoHomeImage('doctor'); ?>

                        <article class="big-news">
                            <div
                                class="doctor-card <?= $doctorImage !== '' ? 'has-image' : '' ?>"
                                <?php if ($doctorImage !== ''): ?>
                                    style="background-image: url('<?= e($doctorImage) ?>');"
                                <?php endif; ?>
                            >
                                <div class="person-placeholder"></div>
                                <div class="doctor-name">ИНСТИТУТ</div>
                            </div>

                            <div class="big-news-body">
                                <h2><?= e(photoHomeText('no_news')) ?></h2>
                                <p>Пас аз илова кардани хабарҳо дар админ-панел онҳо дар ин ҷо нишон дода мешаванд.</p>
                            </div>
                        </article>
                    <?php endif; ?>
                </div>

                <aside>
                    <div class="side-box">
                        <h3><?= e(photoHomeText('quick_links')) ?></h3>

                        <div class="quick-list">
                            <a href="<?= appUrl('pages/page.php?slug=about&lang=' . urlencode($currentLang)) ?>">
                                <span class="quick-icon">◎</span>
                                <?= e(photoHomeText('strategy')) ?>
                            </a>

                            <a href="<?= appUrl('pages/articles.php?lang=' . urlencode($currentLang)) ?>">
                                <span class="quick-icon">♙</span>
                                МОҲИЯТ ВА СТРАТЕГИЯ
                            </a>

                            <a href="<?= appUrl('pages/specialties.php?lang=' . urlencode($currentLang)) ?>">
                                <span class="quick-icon">▱</span>
                                <?= e(photoHomeText('education')) ?>
                            </a>

                            <a href="<?= appUrl('pages/documents.php?lang=' . urlencode($currentLang)) ?>">
                                <span class="quick-icon">♧</span>
                                <?= e(photoHomeText('environment')) ?>
                            </a>
                        </div>
                    </div>

                    <div
                        class="side-box aspire <?= $aspireImage !== '' ? 'has-image' : '' ?>"
                        <?php if ($aspireImage !== ''): ?>
                            style="background-image: url('<?= e($aspireImage) ?>');"
                        <?php endif; ?>
                    >
                        <h3>ASPIRE</h3>
                        <div class="aspire-graphic"></div>
                    </div>
                </aside>
            </section>
        </main>
    </div>
</body>
<script>

    (function($){
        var modal      = $('#wk-3e51'),
            container  = modal.prev(),
            slideshows = modal.find('[data-uk-slideshow]'),
            slideshow;

        container.on('click', '[href^="#wk-"][data-uk-modal]', function(e) {
            var slideHeader = slideshows.parents('.uk-modal-dialog').find('.uk-modal-header');
            var badgeText = $(this).parents('.uk-panel-box').find('.uk-badge').text();

            slideshows.each(function(){
                slideshow = $(this).data('slideshow');
                slideshow.show(parseInt(e.target.getAttribute('data-index'), 10));

                slideshow.off('swipeLeft swipeRight');
            });

            slideHeader.text(badgeText);
            $('.lightbox-content-inner').scrollTop(0);

        });

        $('.sl-prev').on('click', function() {
            $('.uk-slidenav-previous').trigger('click');    
            $('.lightbox-content-inner').scrollTop(0);
        });

        $('.sl-next').on('click', function() {
            $('.uk-slidenav-next').trigger('click');
            $('.lightbox-content-inner').scrollTop(0);
        });
 
        //$(".gallery-modal-gialog .lightbox-content-inner").on('display.uk.check', function(){
        //  slideshows = modal.find('[data-uk-slideshow]');
          //slideshows[0].offsetWidth = 1200;
          //console.log(slideshows[0].offsetHeight);
        // });

        /*
        modal.on('beforeshow.uk.slideshow', function(e, next) {
            slideshows.not(next.closest('[data-uk-slideshow]')[0]).data('slideshow').show(next.index());
        });
        */
      
    })(jQuery);


    (function($){

        var settings   = {"panel":"box","slidenav":"top-right","nav_contrast":false,"animation":"fade","slices":"15","duration":"800","autoplay":true,"interval":"3000","autoplay_pause":true,"kenburns":false,"kenburns_animation":"","kenburns_duration":"15","fullscreen":false,"min_height":"471","media":true,"image_width":"auto","image_height":"auto","media_align":"left","media_width":"2-5","media_breakpoint":"small","content_align":true,"title":false,"content":true,"title_size":"h2","content_size":"","text_align":"left","link":false,"link_style":"button-arrow","link_text":"","badge":true,"badge_style":"badge","link_target":false,"class":"","id":"f8d","tags":{"1":{"name":"\u0410\u043d\u043e\u043d\u0441\u044b","color":"tm-tag-1"},"2":{"name":"\u041a\u043e\u043c\u043c\u0435\u043d\u0442\u0430\u0440\u0438\u0438","color":"tm-tag-2"},"3":{"name":"\u041f\u043e\u0437\u0434\u0440\u0430\u0432\u043b\u0435\u043d\u0438\u044f","color":"tm-tag-3"},"4":{"name":"\u041d\u043e\u0432\u043e\u0441\u0442\u0438 \u041d\u0418\u0424\u0418","color":"tm-tag-4"},"5":{"name":"","color":"tm-tag-5"},"6":{"name":"","color":"tm-tag-6"},"7":{"name":"","color":"tm-tag-7"},"8":{"name":"","color":"tm-tag-8"},"9":{"name":"","color":"tm-tag-9"},"10":{"name":"","color":"tm-tag-10"}}},
            container  = $('#wk-f8d'),
            slideshows = container.find('[data-uk-slideshow]');

        if (slideshows.length > 1) {
            container.on('beforeshow.uk.slideshow', function(e, next) {
                slideshows.not(next.closest('[data-uk-slideshow]')[0]).data('slideshow').show(next.index());
            });
        }

        if (settings.autoplay && settings.autoplay_pause) {

            container.on({
                mouseenter: function() {
                    slideshows.each(function(){
                        $(this).data('slideshow').stop();
                    });
                },
                mouseleave: function() {
                    slideshows.each(function(){
                        $(this).data('slideshow').start();
                    });
                }
            });
        }

    })(jQuery);

</script>
</html>