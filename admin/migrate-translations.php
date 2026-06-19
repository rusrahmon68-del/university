<?php
// MIGRATE_TRANSLATION_COLUMNS_V1

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$tables = [
    'menu_items' => ['title'],
    'pages' => ['title', 'short_description', 'content', 'meta_title', 'meta_description'],
    'news' => ['title', 'short_description', 'content'],
    'articles' => ['title', 'short_description', 'content'],
    'announcements' => ['title', 'short_description', 'content'],
    'specialties' => ['title', 'description'],
    'documents' => ['title', 'description'],
];

$languages = ['tg', 'ru', 'en'];

function mtTableExists(PDO $pdo, string $table): bool
{
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM INFORMATION_SCHEMA.TABLES
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = :table_name
    ");

    $stmt->execute(['table_name' => $table]);

    return (int)$stmt->fetchColumn() > 0;
}

function mtColumnExists(PDO $pdo, string $table, string $column): bool
{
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
}

function mtColumnType(PDO $pdo, string $table, string $column): string
{
    $stmt = $pdo->prepare("
        SELECT DATA_TYPE
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = :table_name
          AND COLUMN_NAME = :column_name
        LIMIT 1
    ");

    $stmt->execute([
        'table_name' => $table,
        'column_name' => $column,
    ]);

    return strtolower((string)$stmt->fetchColumn());
}

$results = [];

foreach ($tables as $table => $fields) {
    if (!mtTableExists($pdo, $table)) {
        $results[] = [$table, '-', 'ERROR', 'Таблица не найдена'];
        continue;
    }

    foreach ($fields as $field) {
        if (!mtColumnExists($pdo, $table, $field)) {
            $results[] = [$table, $field, 'SKIP', 'Базовая колонка не найдена'];
            continue;
        }

        $baseType = mtColumnType($pdo, $table, $field);
        $sqlType = in_array($baseType, ['text', 'mediumtext', 'longtext'], true)
            ? 'LONGTEXT NULL'
            : 'VARCHAR(255) NULL';

        foreach ($languages as $lang) {
            $langColumn = $field . '_' . $lang;

            if (mtColumnExists($pdo, $table, $langColumn)) {
                $results[] = [$table, $langColumn, 'OK', 'Колонка уже существует'];
                continue;
            }

            try {
                $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `{$langColumn}` {$sqlType}");
                $results[] = [$table, $langColumn, 'OK', 'Колонка добавлена'];
            } catch (Throwable $e) {
                $results[] = [$table, $langColumn, 'ERROR', $e->getMessage()];
            }
        }
    }
}

function h(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Миграция переводов</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f4; margin: 0; color: #24323a; }
        .wrap { max-width: 1000px; margin: 40px auto; background: white; border-radius: 14px; padding: 24px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        th { background: #24323a; color: white; }
        .OK { color: #047857; font-weight: 900; }
        .ERROR { color: #b91c1c; font-weight: 900; }
        .SKIP { color: #9a7a3f; font-weight: 900; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Миграция переводов</h1>

    <table>
        <thead>
        <tr>
            <th>Таблица</th>
            <th>Колонка</th>
            <th>Статус</th>
            <th>Сообщение</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($results as $row): ?>
            <tr>
                <td><?= h((string)$row[0]) ?></td>
                <td><?= h((string)$row[1]) ?></td>
                <td class="<?= h((string)$row[2]) ?>"><?= h((string)$row[2]) ?></td>
                <td><?= h((string)$row[3]) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <p><a href="index.php">Назад в админку</a></p>
</div>
</body>
</html>