<?php
// PUBLIC_HEADER_WITH_LANGUAGE_V1

declare(strict_types=1);

require_once __DIR__ . '/language.php';

$currentLang = currentLanguage();

$headerSettings = [];

if (isset($pdo) && $pdo instanceof PDO) {
    try {
        $stmt = $pdo->query("SELECT * FROM settings WHERE id = 1 LIMIT 1");
        $headerSettings = $stmt->fetch() ?: [];
    } catch (Throwable $e) {
        $headerSettings = [];
    }
}

$siteName = $headerSettings['site_name'] ?? 'Сайт вуза';
$siteDescription = $headerSettings['site_description'] ?? 'Официальный сайт высшего учебного заведения';
$siteLogo = $headerSettings['site_logo'] ?? '';

if (!isset($pageTitle) || trim((string)$pageTitle) === '') {
    $pageTitle = $siteName;
}

if (!isset($metaDescription) || trim((string)$metaDescription) === '') {
    $metaDescription = $siteDescription;
}
?>
<!DOCTYPE html>
<html lang="<?= e($currentLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — <?= e($siteName) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">

    <link rel="stylesheet" href="<?= appUrl('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= appUrl('assets/css/responsive.css') ?>">
    <link rel="stylesheet" href="<?= appUrl('assets/css/header-fix.css?v=1') ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= appUrl() ?>" class="site-logo">
            <?php if (!empty($siteLogo)): ?>
                <img src="<?= appUrl('assets/uploads/settings/' . $siteLogo) ?>" alt="<?= e($siteName) ?>">
            <?php else: ?>
                <span class="site-logo-mark">U</span>
            <?php endif; ?>

            <span class="site-logo-text">
                <?= e($siteName) ?>
            </span>
        </a>

       <nav class="site-nav">
    <a href="<?= appUrl() ?>"><?= e(t('home')) ?></a>
    <a href="<?= appUrl('pages/page.php?slug=about') ?>"><?= e(t('about')) ?></a>
    <a href="<?= appUrl('pages/news.php') ?>"><?= e(t('news')) ?></a>
    <a href="<?= appUrl('pages/articles.php') ?>"><?= e(t('articles')) ?></a>
    <a href="<?= appUrl('pages/announcements.php') ?>"><?= e(t('announcements')) ?></a>
    <a href="<?= appUrl('pages/specialties.php') ?>"><?= e(t('applicants')) ?></a>
    <a href="<?= appUrl('pages/contact.php') ?>"><?= e(t('contacts')) ?></a>
</nav>

        <div class="language-switcher">
            <span class="language-switcher-label"><?= e(t('language')) ?>:</span>

            <?php foreach ($availableLanguages as $code => $language): ?>
                <a
                    href="<?= e(languageUrl($code)) ?>"
                    class="language-link <?= $currentLang === $code ? 'active' : '' ?>"
                >
                    <?= e($language['label']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</header>
