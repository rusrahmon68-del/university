<?php
// ADMIN_HOME_IMAGES_MANAGER_V1

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$uploadDir = __DIR__ . '/../assets/images/home/';
$uploadUrl = '../assets/images/home/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
$maxFileSize = 5 * 1024 * 1024; // 5 MB

$items = [
    'research' => [
        'title' => 'Карточка Research',
        'description' => 'Фото для первой карточки на главной',
    ],
    'events' => [
        'title' => 'Карточка Events',
        'description' => 'Фото для второй карточки на главной',
    ],
    'budget' => [
        'title' => 'Карточка Interactive Budget',
        'description' => 'Фото для третьей карточки на главной',
    ],
    'journal' => [
        'title' => 'Карточка Журнал',
        'description' => 'Фото для четвёртой карточки на главной',
    ],
    'doctor' => [
        'title' => 'Главная новость',
        'description' => 'Фото в большом блоке новости',
    ],
    'hero-map' => [
        'title' => 'Карта / баннер',
        'description' => 'Дополнительная картинка для верхнего баннера',
    ],
    'aspire' => [
        'title' => 'ASPIRE',
        'description' => 'Фото или иллюстрация для правого блока ASPIRE',
    ],
];

function adminHomeImageFind(string $baseName, string $uploadDir, array $allowedExtensions): string
{
    foreach ($allowedExtensions as $extension) {
        $filePath = $uploadDir . $baseName . '.' . $extension;

        if (is_file($filePath)) {
            return $baseName . '.' . $extension;
        }
    }

    return '';
}

function adminHomeImageDeleteOld(string $baseName, string $uploadDir, array $allowedExtensions): void
{
    foreach ($allowedExtensions as $extension) {
        $filePath = $uploadDir . $baseName . '.' . $extension;

        if (is_file($filePath)) {
            unlink($filePath);
        }
    }
}

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imageKey = trim((string)($_POST['image_key'] ?? ''));

    if (!isset($items[$imageKey])) {
        $errorMessage = 'Неверный тип изображения.';
    } elseif (!isset($_FILES['image']) || !is_array($_FILES['image'])) {
        $errorMessage = 'Файл не выбран.';
    } else {
        $file = $_FILES['image'];

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $errorMessage = 'Ошибка загрузки файла.';
        } elseif ((int)$file['size'] > $maxFileSize) {
            $errorMessage = 'Файл слишком большой. Максимум 5 MB.';
        } else {
            $originalName = (string)($file['name'] ?? '');
            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            if (!in_array($extension, $allowedExtensions, true)) {
                $errorMessage = 'Разрешены только: jpg, jpeg, png, webp.';
            } else {
                $tmpName = (string)($file['tmp_name'] ?? '');

                if ($tmpName === '' || !is_uploaded_file($tmpName)) {
                    $errorMessage = 'Временный файл не найден.';
                } else {
                    adminHomeImageDeleteOld($imageKey, $uploadDir, $allowedExtensions);

                    $newFileName = $imageKey . '.' . $extension;
                    $targetPath = $uploadDir . $newFileName;

                    if (move_uploaded_file($tmpName, $targetPath)) {
                        $successMessage = 'Изображение успешно обновлено.';
                    } else {
                        $errorMessage = 'Не удалось сохранить файл.';
                    }
                }
            }
        }
    }
}

if (isset($_GET['delete'])) {
    $deleteKey = trim((string)$_GET['delete']);

    if (isset($items[$deleteKey])) {
        adminHomeImageDeleteOld($deleteKey, $uploadDir, $allowedExtensions);
        $successMessage = 'Изображение удалено.';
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
    <title>Фото главной страницы</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #edf1f2;
            color: #24323a;
            font-family: Arial, Helvetica, sans-serif;
        }

        .admin-wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 30px 18px;
        }

        .admin-header {
            background: #ffffff;
            border: 1px solid #d9dee7;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
        }

        .admin-header h1 {
            margin: 0 0 8px;
            font-size: 32px;
            color: #24323a;
        }

        .admin-header p {
            margin: 0;
            color: #64748b;
            line-height: 1.6;
        }

        .alert {
            border-radius: 12px;
            padding: 14px 16px;
            font-weight: 900;
            margin-bottom: 18px;
        }

        .alert.success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #bbf7d0;
        }

        .alert.error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .card {
            background: #ffffff;
            border: 1px solid #d9dee7;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
        }

        .preview {
            height: 190px;
            background: linear-gradient(135deg, #24323a, #9a7a3f);
            display: grid;
            place-items: center;
            color: #ffffff;
            font-size: 46px;
            font-weight: 950;
        }

        .preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-body {
            padding: 18px;
        }

        .card-body h2 {
            margin: 0 0 8px;
            font-size: 21px;
            color: #24323a;
        }

        .card-body p {
            margin: 0 0 14px;
            color: #64748b;
            line-height: 1.5;
        }

        .file-name {
            display: inline-flex;
            margin-bottom: 14px;
            padding: 6px 10px;
            background: #f7f8f6;
            border: 1px solid #e5eaf2;
            border-radius: 999px;
            color: #334155;
            font-size: 12px;
            font-weight: 900;
        }

        form {
            display: grid;
            gap: 12px;
        }

        input[type="file"] {
            width: 100%;
            border: 1px solid #d9dee7;
            border-radius: 10px;
            padding: 10px;
            background: #ffffff;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        button,
        .delete-link,
        .view-link {
            min-height: 38px;
            padding: 0 14px;
            border-radius: 8px;
            border: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-weight: 900;
            cursor: pointer;
            font-size: 13px;
        }

        button {
            background: #9a7a3f;
            color: #ffffff;
        }

        .delete-link {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .view-link {
            background: #f7f8f6;
            color: #24323a;
            border: 1px solid #d9dee7;
        }

        .top-actions {
            margin-top: 14px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        @media (max-width: 1000px) {
            .grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="admin-wrap">
        <section class="admin-header">
            <h1>Фото главной страницы</h1>
            <p>Здесь можно добавить или заменить изображения главной страницы. Разрешены форматы: JPG, JPEG, PNG, WEBP.</p>

            <div class="top-actions">
                <a class="view-link" href="../?lang=ru" target="_blank">Открыть главную</a>
                <a class="view-link" href="index.php">Назад в админку</a>
            </div>
        </section>

        <?php if ($successMessage !== ''): ?>
            <div class="alert success"><?= h($successMessage) ?></div>
        <?php endif; ?>

        <?php if ($errorMessage !== ''): ?>
            <div class="alert error"><?= h($errorMessage) ?></div>
        <?php endif; ?>

        <section class="grid">
            <?php foreach ($items as $key => $item): ?>
                <?php
                $fileName = adminHomeImageFind($key, $uploadDir, $allowedExtensions);
                $imageUrl = $fileName !== '' ? $uploadUrl . $fileName . '?v=' . time() : '';
                ?>
                <article class="card">
                    <div class="preview">
                        <?php if ($imageUrl !== ''): ?>
                            <img src="<?= h($imageUrl) ?>" alt="<?= h($item['title']) ?>">
                        <?php else: ?>
                            <?= h(strtoupper(substr($key, 0, 1))) ?>
                        <?php endif; ?>
                    </div>

                    <div class="card-body">
                        <h2><?= h($item['title']) ?></h2>
                        <p><?= h($item['description']) ?></p>

                        <div class="file-name">
                            <?= $fileName !== '' ? h($fileName) : 'Файл не добавлен' ?>
                        </div>

                        <form method="post" enctype="multipart/form-data">
                            <input type="hidden" name="image_key" value="<?= h($key) ?>">
                            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required>

                            <div class="actions">
                                <button type="submit">Сохранить</button>

                                <?php if ($fileName !== ''): ?>
                                    <a
                                        class="delete-link"
                                        href="?delete=<?= h($key) ?>"
                                        onclick="return confirm('Удалить изображение?')"
                                    >
                                        Удалить
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>