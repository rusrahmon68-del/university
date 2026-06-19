<?php
// PUBLIC_HOME_PHOTO_STYLE_KEYFRAME_FINAL_V1

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/language.php';
require_once __DIR__ . '/includes/header.php';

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

        $sql .= " LIMIT 4";

        try {
            return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return [];
        }
    }
}

if (!function_exists('photoHomeDate')) {
    function photoHomeDate(?string $date): string
    {
        $date = trim((string)$date);

        if ($date === '') {
            return '';
        }

        $time = strtotime($date);

        if ($time === false) {
            return $date;
        }

        return date('d.m.Y', $time);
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

        /* HOME_HERO_NEWS_CAROUSEL_V1 */

        .hero-carousel {
            margin: 18px 18px 16px;
            min-height: 360px;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #d7dfe2;
            position: relative;
            background:
                linear-gradient(90deg, rgba(244,247,247,0.98), rgba(244,247,247,0.85)),
                repeating-linear-gradient(
                    45deg,
                    rgba(138, 158, 160, 0.12) 0,
                    rgba(138, 158, 160, 0.12) 3px,
                    transparent 3px,
                    transparent 16px
                );
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .hero-slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: top right;
            background-repeat: no-repeat;
            opacity: 0;
            visibility: hidden;
            transform: scale(1.02);
            transition:
                opacity 700ms ease,
                visibility 700ms ease,
                transform 1200ms ease;
            display: flex;
            align-items: center;
        }

        .hero-slide.active {
            opacity: 1;
            visibility: visible;
            transform: scale(1);
            z-index: 2;
        }

        .hero-slide-content {
            width: min(560px, 60%);
            padding: 46px 42px;
            position: relative;
            z-index: 3;
        }

        .hero-slide-date {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            padding: 0 12px;
            border-radius: 999px;
            background: rgba(154, 122, 63, 0.12);
            color: #9a7a3f;
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 14px;
        }

        .hero-slide h1 {
            margin: 0 0 15px;
            color: #9a7a3f;
            font-size: 46px;
            line-height: 1.05;
            font-weight: 900;
            text-transform: uppercase;
        }

        .hero-slide p {
            margin: 0 0 22px;
            max-width: 460px;
            color: #31464f;
            font-size: 17px;
            line-height: 1.45;
            font-weight: 700;
        }

        .hero-carousel-controls {
            position: absolute;
            left: 250px;
            bottom: 10px;
            z-index: 5;
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .hero-arrow {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            border: 1px solid rgba(154, 122, 63, 0.35);
            background: rgba(255,255,255,0.82);
            color: #9a7a3f;
            font-size: 25px;
            line-height: 1;
            font-weight: 900;
            cursor: pointer;
        }

        .hero-arrow:hover {
            background: #9a7a3f;
            color: #ffffff;
        }

        .hero-dots {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .hero-dots button {
            width: 9px;
            height: 9px;
            padding: 0;
            border-radius: 999px;
            border: 0;
            background: rgba(154, 122, 63, 0.35);
            cursor: pointer;
        }

        .hero-dots button.active {
            width: 24px;
            background: #9a7a3f;
        }

        @media (max-width: 1100px) {
            .hero-carousel {
                min-height: 330px;
            }

            .hero-slide-content {
                width: min(620px, 78%);
                padding: 38px 34px;
            }

            .hero-slide h1 {
                font-size: 40px;
            }
        }

        @media (max-width: 650px) {
            .hero-carousel {
                margin: 10px 10px 12px;
                min-height: 390px;
            }

            .hero-slide {
                background-position: center;
            }

            .hero-slide::after {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(180deg, rgba(244,247,247,0.96), rgba(244,247,247,0.70));
                z-index: 1;
            }

            .hero-slide-content {
                width: 100%;
                padding: 28px 22px 76px;
            }

            .hero-slide h1 {
                font-size: 29px;
            }

            .hero-slide p {
                font-size: 15px;
            }

            .hero-carousel-controls {
                left: 500px;
                bottom: 10px;
            }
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
            /* animation-duration: 18s;
            animation-timing-function: ease-in-out;
            animation-iteration-count: infinite; */
        }

        /* .feature-row:hover .feature-card {
            animation-play-state: paused;
        } */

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
      

        <main>
            
        <?php
            $heroSlides = array_slice($news, 0, 4);

            if (empty($heroSlides)) {
                $heroSlides = [
                    [
                        'title' => photoHomeText('hero_title'),
                        'short_description' => photoHomeText('hero_text'),
                        'content' => '',
                        'image' => '',
                        'slug' => '',
                        'published_at' => '',
                    ],
                ];
            }
            ?>

            <section class="hero-carousel" id="homeHeroCarousel">
                <?php foreach ($heroSlides as $slideIndex => $slide): ?>
                    <?php
                    $slideTitle = photoHomeValue($slide, 'title');
                    $slideText = photoHomeValue($slide, 'short_description');

                    if ($slideText === '') {
                        $slideText = photoHomeValue($slide, 'content');
                    }

                    if ($slideTitle === '') {
                        $slideTitle = photoHomeText('hero_title');
                    }

                    if ($slideText === '') {
                        $slideText = photoHomeText('hero_text');
                    }

                    $slideSlug = trim((string)($slide['slug'] ?? ''));
                    $slideUrl = $slideSlug !== ''
                        ? appUrl('pages/news-details.php?slug=' . urlencode($slideSlug) . '&lang=' . urlencode($currentLang))
                        : appUrl('pages/news.php?lang=' . urlencode($currentLang));

                    $slideImage = photoUploadedImage('news', $slide['image'] ?? '');

                    if ($slideImage === '') {
                        $slideImage = photoHomeImage('hero-map');
                    }

                    $slideDate = photoHomeDate($slide['published_at'] ?? $slide['created_at'] ?? '');
                    ?>

                    <article
                        class="hero-slide <?= $slideIndex === 0 ? 'active' : '' ?>"
                        data-slide="<?= (int)$slideIndex ?>"
                        <?php if ($slideImage !== ''): ?>
                            style="background-image:
                                linear-gradient(90deg, rgba(244,247,247,0.96) 0%, rgba(244,247,247,0.88) 48%, rgba(244,247,247,0.30) 100%),
                                url('<?= e($slideImage) ?>');"
                        <?php endif; ?>
                    >
                        <div class="hero-slide-content">
                            <?php if ($slideDate !== ''): ?>
                                <div class="hero-slide-date">
                                    <?= e($slideDate) ?>
                                </div>
                            <?php endif; ?>

                            <h1><?= e($slideTitle) ?></h1>

                            <p><?= e(photoHomeShort($slideText, 190)) ?></p>

                            <a href="<?= e($slideUrl) ?>" class="gold-btn">
                                <?= e(photoHomeText('more')) ?>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>

                <div class="hero-carousel-controls">
                    <button type="button" class="hero-arrow" data-direction="prev">‹</button>

                    <div class="hero-dots">
                        <?php foreach ($heroSlides as $slideIndex => $slide): ?>
                            <button
                                type="button"
                                class="<?= $slideIndex === 0 ? 'active' : '' ?>"
                                data-dot="<?= (int)$slideIndex ?>"
                                aria-label="Slide <?= (int)$slideIndex + 1 ?>"
                            ></button>
                        <?php endforeach; ?>
                    </div>

                    <button type="button" class="hero-arrow" data-direction="next">›</button>
                </div>
            </section>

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
  
<script>
    (function () {
        const carousel = document.getElementById('homeHeroCarousel');

        if (!carousel) {
            return;
        }

        const slides = Array.from(carousel.querySelectorAll('.hero-slide'));
        const dots = Array.from(carousel.querySelectorAll('[data-dot]'));
        const arrows = Array.from(carousel.querySelectorAll('[data-direction]'));

        if (slides.length <= 1) {
            return;
        }

        let currentIndex = 0;
        let timer = null;
        const intervalMs = 5500;

        function showSlide(index) {
            currentIndex = (index + slides.length) % slides.length;

            slides.forEach(function (slide, slideIndex) {
                slide.classList.toggle('active', slideIndex === currentIndex);
            });

            dots.forEach(function (dot, dotIndex) {
                dot.classList.toggle('active', dotIndex === currentIndex);
            });
        }

        function nextSlide() {
            showSlide(currentIndex + 1);
        }

        function prevSlide() {
            showSlide(currentIndex - 1);
        }

        function startTimer() {
            stopTimer();
            timer = window.setInterval(nextSlide, intervalMs);
        }

        function stopTimer() {
            if (timer !== null) {
                window.clearInterval(timer);
                timer = null;
            }
        }

        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                const index = Number(dot.getAttribute('data-dot') || 0);
                showSlide(index);
                startTimer();
            });
        });

        arrows.forEach(function (arrow) {
            arrow.addEventListener('click', function () {
                const direction = arrow.getAttribute('data-direction');

                if (direction === 'prev') {
                    prevSlide();
                } else {
                    nextSlide();
                }

                startTimer();
            });
        });

        carousel.addEventListener('mouseenter', stopTimer);
        carousel.addEventListener('mouseleave', startTimer);

        startTimer();
    })();
</script>
  <?php require_once __DIR__ . '/includes/footer.php'; ?>