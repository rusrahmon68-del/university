<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function leadershipImageUrl(?string $image): string
{
    $image = basename(trim((string)$image));

    if ($image === '') {
        return '';
    }

    $filePath = __DIR__ . '/../../assets/uploads/leadership/' . $image;

    if (!is_file($filePath)) {
        return '';
    }

    return '/web/assets/uploads/leadership/' . $image;
}

$stmt = $pdo->query("
    SELECT 
        id,
        full_name,
        position,
        email,
        image,
        sort_order,
        status
    FROM leadership
    ORDER BY sort_order ASC, id DESC
");

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Руководство — Админка</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f3f6fb;
            color: #0f172a;
            font-family: Arial, Helvetica, sans-serif;
        }

        .admin-layout {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 230px 1fr;
        }

        .sidebar {
            background: #0f172a;
            color: #ffffff;
            padding: 18px 14px;
        }

        .sidebar-title {
            font-size: 18px;
            font-weight: 900;
            margin-bottom: 24px;
        }

        .sidebar a {
            display: block;
            padding: 10px 12px;
            border-radius: 10px;
            color: #dbeafe;
            text-decoration: none;
            font-weight: 800;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: #ffffff;
        }

        .content {
            padding: 24px;
        }

        .page-header {
            background: #ffffff;
            border: 1px solid #dbe3ef;
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .page-header h1 {
            margin: 0 0 6px;
            font-size: 28px;
            font-weight: 900;
        }

        .page-header p {
            margin: 0;
            color: #64748b;
            font-weight: 700;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 0 14px;
            border-radius: 10px;
            text-decoration: none;
            border: 1px solid #dbe3ef;
            background: #ffffff;
            color: #0f172a;
            font-weight: 900;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        .btn-danger {
            background: #fee2e2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        .btn-dark {
            background: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }

        .card {
            background: #ffffff;
            border: 1px solid #dbe3ef;
            border-radius: 16px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            color: #334155;
            text-align: left;
            padding: 14px;
            font-size: 13px;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
            font-size: 14px;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .photo {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid #dbe3ef;
            background: #f8fafc;
        }

        .no-photo {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            background: #f1f5f9;
            display: grid;
            place-items: center;
            color: #94a3b8;
            font-weight: 900;
            border: 1px solid #dbe3ef;
        }

        .status {
            display: inline-flex;
            align-items: center;
            min-height: 26px;
            padding: 0 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 900;
        }

        .status.active {
            background: #dcfce7;
            color: #047857;
        }

        .status.inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .empty {
            padding: 28px;
            text-align: center;
            color: #64748b;
            font-weight: 800;
        }

        @media (max-width: 900px) {
            .admin-layout {
                grid-template-columns: 1fr;
            }

            .sidebar {
                display: none;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .card {
                overflow-x: auto;
            }

            table {
                min-width: 850px;
            }
        }
    </style>
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-title">Админка</div>

        <a href="/web/admin/index.php">Панель управления</a>
        <a href="/web/admin/pages/index.php">Страницы</a>
        <a href="/web/admin/news/index.php">Новости</a>
        <a href="/web/admin/articles/index.php">Статьи</a>
        <a href="/web/admin/announcements/index.php">Объявления</a>
        <a href="/web/admin/documents/index.php">Документы</a>
        <a href="/web/admin/specialties/index.php">Специальности</a>
        <a href="/web/admin/leadership/index.php" class="active">Руководство</a>
        <a href="/web/admin/logout.php">Выйти</a>
    </aside>

    <main class="content">
        <section class="page-header">
            <div>
                <h1>Руководство</h1>
                <p>Здесь можно добавить несколько руководителей института.</p>
            </div>

            <div class="actions">
                <a href="/web/admin/index.php" class="btn btn-dark">Назад</a>
                <a href="create.php" class="btn btn-primary">Добавить руководителя</a>
            </div>
        </section>

        <section class="card">
            <?php if (empty($items)): ?>
                <div class="empty">
                    Пока нет записей. Нажмите “Добавить руководителя”.
                </div>
            <?php else: ?>
                <table>
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Фото</th>
                        <th>ФИО</th>
                        <th>Должность</th>
                        <th>Email</th>
                        <th>Порядок</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php foreach ($items as $item): ?>
                        <?php
                        $imageUrl = leadershipImageUrl($item['image'] ?? '');
                        $status = (string)($item['status'] ?? 'inactive');
                        ?>
                        <tr>
                            <td><?= (int)$item['id'] ?></td>

                            <td>
                                <?php if ($imageUrl !== ''): ?>
                                    <img src="<?= h($imageUrl) ?>" class="photo" alt="">
                                <?php else: ?>
                                    <div class="no-photo">—</div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <strong><?= h((string)$item['full_name']) ?></strong>
                            </td>

                            <td><?= h((string)($item['position'] ?? '')) ?></td>
                            <td><?= h((string)($item['email'] ?? '')) ?></td>
                            <td><?= (int)($item['sort_order'] ?? 0) ?></td>

                            <td>
                                <span class="status <?= h($status) ?>">
                                    <?= h($status) ?>
                                </span>
                            </td>

                            <td>
                                <div class="actions">
                                    <a href="edit.php?id=<?= (int)$item['id'] ?>" class="btn">
                                        Изменить
                                    </a>

                                    <a
                                        href="delete.php?id=<?= (int)$item['id'] ?>"
                                        class="btn btn-danger"
                                        onclick="return confirm('Удалить запись?')"
                                    >
                                        Удалить
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>