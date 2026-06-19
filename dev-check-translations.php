<?php
// DEV_CHECK_TRANSLATIONS_V2

declare(strict_types=1);

require_once __DIR__ . '/includes/language.php';

$scanDirs = [
    __DIR__,
    __DIR__ . '/pages',
    __DIR__ . '/includes',
];

$ignoredFileParts = [
    'backup',
    '.bak',
    'dev-check-translations.php',
];

$translationKeys = [];

function shouldIgnoreFile(string $path, array $ignoredFileParts): bool
{
    foreach ($ignoredFileParts as $part) {
        if (str_contains($path, $part)) {
            return true;
        }
    }

    return false;
}

function scanPhpFileForTranslationKeys(string $filePath, array &$translationKeys): void
{
    $content = file_get_contents($filePath);

    if ($content === false) {
        return;
    }

    preg_match_all("/t\(\s*['\"]([a-zA-Z0-9_]+)['\"]\s*\)/", $content, $matches);

    foreach ($matches[1] ?? [] as $key) {
        $translationKeys[$key][] = $filePath;
    }
}

function scanDirectoryForPhpFiles(string $dir, array &$translationKeys, array $ignoredFileParts): void
{
    if (!is_dir($dir)) {
        return;
    }

    $items = scandir($dir);

    if ($items === false) {
        return;
    }

    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }

        $path = $dir . DIRECTORY_SEPARATOR . $item;

        if (is_dir($path)) {
            scanDirectoryForPhpFiles($path, $translationKeys, $ignoredFileParts);
            continue;
        }

        if (pathinfo($path, PATHINFO_EXTENSION) !== 'php') {
            continue;
        }

        if (shouldIgnoreFile($path, $ignoredFileParts)) {
            continue;
        }

        scanPhpFileForTranslationKeys($path, $translationKeys);
    }
}

foreach ($scanDirs as $dir) {
    scanDirectoryForPhpFiles($dir, $translationKeys, $ignoredFileParts);
}

ksort($translationKeys);

$languages = ['tg', 'ru', 'en'];
$missing = [];

foreach ($translationKeys as $key => $files) {
    foreach ($languages as $lang) {
        $_GET['lang'] = $lang;
        $_COOKIE['site_lang'] = $lang;

        if (t($key) === $key) {
            $missing[$key][] = $lang;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Проверка переводов</title>
    <style>
        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
        }

        .box {
            max-width: 1200px;
            margin: 0 auto;
        }

        h1 {
            margin-top: 0;
        }

        .ok,
        .bad {
            padding: 16px 18px;
            border-radius: 14px;
            font-weight: 700;
            margin: 18px 0;
        }

        .ok {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #bbf7d0;
        }

        .bad {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
        }

        th,
        td {
            padding: 12px 14px;
            border-bottom: 1px solid #e5eaf2;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #0f172a;
            color: #ffffff;
        }

        code {
            display: inline-block;
            background: #f1f5f9;
            padding: 4px 7px;
            border-radius: 7px;
            font-weight: 700;
        }

        .files {
            color: #475569;
            font-size: 13px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
<div class="box">
    <h1>Проверка переводов сайта</h1>

    <p>
        Найдено ключей перевода:
        <strong><?= count($translationKeys) ?></strong>
    </p>

    <?php if (empty($missing)): ?>
        <div class="ok">
            Отлично. Все найденные ключи имеют переводы для TG / RU / EN.
        </div>
    <?php else: ?>
        <div class="bad">
            Найдены отсутствующие переводы: <?= count($missing) ?>
        </div>

        <table>
            <thead>
            <tr>
                <th>Ключ</th>
                <th>Нет языка</th>
                <th>Где используется</th>
            </tr>
            </thead>

            <tbody>
            <?php foreach ($missing as $key => $langs): ?>
                <tr>
                    <td>
                        <code><?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?></code>
                    </td>

                    <td>
                        <?= htmlspecialchars(implode(', ', $langs), ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td class="files">
                        <?php foreach (array_unique($translationKeys[$key]) as $file): ?>
                            <?= htmlspecialchars(str_replace(__DIR__ . DIRECTORY_SEPARATOR, '', $file), ENT_QUOTES, 'UTF-8') ?><br>
                        <?php endforeach; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>