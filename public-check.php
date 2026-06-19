<?php
// PUBLIC_PAGES_CHECKER_V2_FIXED

declare(strict_types=1);

$pages = [
    ['title' => 'Главная', 'file' => 'index.php', 'url' => './?lang=ru'],
    ['title' => 'Об институте', 'file' => 'pages/page.php', 'url' => './pages/page.php?slug=about&lang=ru'],
    ['title' => 'Образование / Специальности', 'file' => 'pages/specialties.php', 'url' => './pages/specialties.php?lang=ru'],
    ['title' => 'Детальная специальность', 'file' => 'pages/specialty-details.php', 'url' => './pages/specialty-details.php?slug=test&lang=ru'],
    ['title' => 'Новости', 'file' => 'pages/news.php', 'url' => './pages/news.php?lang=ru'],
    ['title' => 'Детальная новость', 'file' => 'pages/news-details.php', 'url' => './pages/news-details.php?slug=test&lang=ru'],
    ['title' => 'Статьи', 'file' => 'pages/articles.php', 'url' => './pages/articles.php?lang=ru'],
    ['title' => 'Детальная статья', 'file' => 'pages/article-details.php', 'url' => './pages/article-details.php?slug=test&lang=ru'],
    ['title' => 'Объявления', 'file' => 'pages/announcements.php', 'url' => './pages/announcements.php?lang=ru'],
    ['title' => 'Детальное объявление', 'file' => 'pages/announcement-details.php', 'url' => './pages/announcement-details.php?slug=test&lang=ru'],
    ['title' => 'Документы', 'file' => 'pages/documents.php', 'url' => './pages/documents.php?lang=ru'],
    ['title' => 'Галерея', 'file' => 'pages/gallery.php', 'url' => './pages/gallery.php?lang=ru'],
    ['title' => 'Контакты', 'file' => 'pages/contact.php', 'url' => './pages/contact.php?lang=ru'],
    ['title' => 'Поиск', 'file' => 'pages/search.php', 'url' => './pages/search.php?lang=ru'],
    ['title' => 'Header', 'file' => 'includes/header.php', 'url' => ''],
    ['title' => 'Footer', 'file' => 'includes/footer.php', 'url' => ''],
];

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function checkPhpSyntax(string $filePath): array
{
    $filePath = trim($filePath);

    if ($filePath === '' || !file_exists($filePath)) {
        return [
            'status' => 'missing',
            'message' => 'Файл не найден',
        ];
    }

    if (!function_exists('shell_exec')) {
        return [
            'status' => 'unknown',
            'message' => 'shell_exec отключён в настройках PHP',
        ];
    }

    $phpBinary = 'C:\\xampp\\php\\php.exe';

    if (!file_exists($phpBinary)) {
        return [
            'status' => 'unknown',
            'message' => 'Не найден PHP CLI: ' . $phpBinary,
        ];
    }

    $command = '"' . $phpBinary . '" -l "' . $filePath . '" 2>&1';
    $output = trim((string)shell_exec($command));

    if (stripos($output, 'No syntax errors detected') !== false) {
        return [
            'status' => 'ok',
            'message' => 'Синтаксис OK',
        ];
    }

    return [
        'status' => 'error',
        'message' => $output !== '' ? $output : 'Ошибка проверки',
    ];
}

$results = [];

foreach ($pages as $page) {
    $relativeFile = (string)$page['file'];

    $absolutePath = __DIR__ . DIRECTORY_SEPARATOR . str_replace(
        ['/', '\\'],
        DIRECTORY_SEPARATOR,
        $relativeFile
    );

    $exists = file_exists($absolutePath);

    if ($exists) {
        $syntax = checkPhpSyntax($absolutePath);
    } else {
        $syntax = [
            'status' => 'missing',
            'message' => 'Файл не найден',
        ];
    }

    $results[] = [
        'title' => (string)$page['title'],
        'file' => $relativeFile,
        'url' => (string)$page['url'],
        'exists' => $exists,
        'syntax' => $syntax,
    ];
}

$okCount = 0;
$errorCount = 0;

foreach ($results as $result) {
    if ($result['exists'] && $result['syntax']['status'] === 'ok') {
        $okCount++;
    } else {
        $errorCount++;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Проверка публичных страниц</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            background: #edf1f2;
            color: #24323a;
            font-family: Arial, sans-serif;
        }

        .wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 32px 18px;
        }

        .hero {
            background: #ffffff;
            border: 1px solid #d9dee7;
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 20px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
        }

        h1 {
            margin: 0 0 10px;
            font-size: 34px;
        }

        .summary {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            min-height: 34px;
            padding: 0 14px;
            border-radius: 999px;
            font-weight: 900;
        }

        .badge.ok {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #bbf7d0;
        }

        .badge.error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border: 1px solid #d9dee7;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
        }

        th,
        td {
            padding: 14px 16px;
            border-bottom: 1px solid #e5eaf2;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #24323a;
            color: #ffffff;
            font-size: 13px;
            text-transform: uppercase;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .status {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            padding: 0 10px;
            border-radius: 999px;
            font-weight: 900;
            font-size: 12px;
            white-space: nowrap;
        }

        .status.ok {
            background: #ecfdf5;
            color: #047857;
        }

        .status.error,
        .status.missing {
            background: #fef2f2;
            color: #b91c1c;
        }

        .status.unknown {
            background: #fff7ed;
            color: #c2410c;
        }

        a {
            color: #765c32;
            font-weight: 900;
            text-decoration: none;
        }

        code {
            background: #f7f8f6;
            padding: 3px 6px;
            border-radius: 6px;
            color: #334155;
        }

        .message {
            max-width: 520px;
            white-space: pre-wrap;
            font-size: 13px;
            color: #475569;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <section class="hero">
            <h1>Проверка публичных страниц</h1>
            <p>Эта страница проверяет существование файлов и PHP-синтаксис.</p>

            <div class="summary">
                <span class="badge ok">OK: <?= (int)$okCount ?></span>
                <span class="badge error">Проблемы: <?= (int)$errorCount ?></span>
            </div>
        </section>

        <table>
            <thead>
                <tr>
                    <th>Страница</th>
                    <th>Файл</th>
                    <th>Состояние</th>
                    <th>Сообщение</th>
                    <th>Открыть</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $result): ?>
                    <?php
                    $status = (string)$result['syntax']['status'];
                    ?>
                    <tr>
                        <td><?= h($result['title']) ?></td>
                        <td><code><?= h($result['file']) ?></code></td>
                        <td>
                            <span class="status <?= h($status) ?>">
                                <?= h(strtoupper($status)) ?>
                            </span>
                        </td>
                        <td>
                            <div class="message">
                                <?= h((string)$result['syntax']['message']) ?>
                            </div>
                        </td>
                        <td>
                            <?php if ($result['url'] !== ''): ?>
                                <a href="<?= h($result['url']) ?>" target="_blank">Открыть</a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>