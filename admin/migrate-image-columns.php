<?php
// ADMIN_MIGRATE_IMAGE_COLUMNS_V1

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$tables = [
    'pages' => 'slug',
    'news' => 'slug',
    'articles' => 'slug',
    'announcements' => 'slug',
    'specialties' => 'slug',
    'documents' => 'title',
];

function columnExists(PDO $pdo, string $table, string $column): bool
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

function tableExists(PDO $pdo, string $table): bool
{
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
}

$results = [];

foreach ($tables as $table => $afterColumn) {
    try {
        if (!tableExists($pdo, $table)) {
            $results[] = [
                'table' => $table,
                'status' => 'error',
                'message' => 'Таблица не найдена',
            ];
            continue;
        }

        if (columnExists($pdo, $table, 'image')) {
            $results[] = [
                'table' => $table,
                'status' => 'ok',
                'message' => 'Колонка image уже существует',
            ];
            continue;
        }

        if (columnExists($pdo, $table, $afterColumn)) {
            $sql = "ALTER TABLE `{$table}` ADD COLUMN `image` VARCHAR(255) NULL AFTER `{$afterColumn}`";
        } else {
            $sql = "ALTER TABLE `{$table}` ADD COLUMN `image` VARCHAR(255) NULL";
        }

        $pdo->exec($sql);

        $results[] = [
            'table' => $table,
            'status' => 'ok',
            'message' => 'Колонка image добавлена',
        ];
    } catch (Throwable $e) {
        $results[] = [
            'table' => $table,
            'status' => 'error',
            'message' => $e->getMessage(),
        ];
    }
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Миграция image</title>
    <style>
        body {
            margin: 0;
            background: #edf1f2;
            color: #24323a;
            font-family: Arial, sans-serif;
        }

        .wrap {
            max-width: 900px;
            margin: 40px auto;
            background: #ffffff;
            border: 1px solid #d9dee7;
            border-radius: 16px;
            padding: 26px;
        }

        h1 {
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #e5eaf2;
            text-align: left;
        }

        th {
            background: #24323a;
            color: #ffffff;
        }

        .ok {
            color: #047857;
            font-weight: 900;
        }

        .error {
            color: #b91c1c;
            font-weight: 900;
        }

        a {
            color: #9a7a3f;
            font-weight: 900;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Миграция поля image</h1>

        <table>
            <thead>
                <tr>
                    <th>Таблица</th>
                    <th>Статус</th>
                    <th>Сообщение</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $result): ?>
                    <tr>
                        <td><?= h($result['table']) ?></td>
                        <td class="<?= h($result['status']) ?>"><?= h(strtoupper($result['status'])) ?></td>
                        <td><?= h($result['message']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p>
            <a href="index.php">Назад в админку</a>
        </p>
    </div>
</body>
</html>