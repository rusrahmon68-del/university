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

function uploadLeadershipImage(): string
{
    if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }

    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        return '';
    }

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $original = (string)$_FILES['image']['name'];
    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed, true)) {
        return '';
    }

    $dir = __DIR__ . '/../../assets/uploads/leadership/';

    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $fileName = 'leader_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $target = $dir . $fileName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        return '';
    }

    return $fileName;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim((string)($_POST['full_name'] ?? ''));
    $position = trim((string)($_POST['position'] ?? ''));
    $degree = trim((string)($_POST['degree'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $biography = trim((string)($_POST['biography'] ?? ''));
    $awards = trim((string)($_POST['awards'] ?? ''));
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $status = trim((string)($_POST['status'] ?? 'active'));

    if ($fullName === '') {
        $error = 'Введите ФИО руководителя.';
    } else {
        $image = uploadLeadershipImage();

        $stmt = $pdo->prepare("
            INSERT INTO leadership (
                full_name,
                full_name_tg,
                full_name_ru,
                full_name_en,
                position,
                position_tg,
                position_ru,
                position_en,
                degree,
                degree_tg,
                degree_ru,
                degree_en,
                email,
                phone,
                biography,
                biography_tg,
                biography_ru,
                biography_en,
                awards,
                awards_tg,
                awards_ru,
                awards_en,
                image,
                sort_order,
                status
            ) VALUES (
                :full_name,
                :full_name_tg,
                :full_name_ru,
                :full_name_en,
                :position,
                :position_tg,
                :position_ru,
                :position_en,
                :degree,
                :degree_tg,
                :degree_ru,
                :degree_en,
                :email,
                :phone,
                :biography,
                :biography_tg,
                :biography_ru,
                :biography_en,
                :awards,
                :awards_tg,
                :awards_ru,
                :awards_en,
                :image,
                :sort_order,
                :status
            )
        ");

        $stmt->execute([
            'full_name' => $fullName,
            'full_name_tg' => trim((string)($_POST['full_name_tg'] ?? $fullName)),
            'full_name_ru' => trim((string)($_POST['full_name_ru'] ?? $fullName)),
            'full_name_en' => trim((string)($_POST['full_name_en'] ?? $fullName)),

            'position' => $position,
            'position_tg' => trim((string)($_POST['position_tg'] ?? $position)),
            'position_ru' => trim((string)($_POST['position_ru'] ?? $position)),
            'position_en' => trim((string)($_POST['position_en'] ?? $position)),

            'degree' => $degree,
            'degree_tg' => trim((string)($_POST['degree_tg'] ?? $degree)),
            'degree_ru' => trim((string)($_POST['degree_ru'] ?? $degree)),
            'degree_en' => trim((string)($_POST['degree_en'] ?? $degree)),

            'email' => $email,
            'phone' => $phone,

            'biography' => $biography,
            'biography_tg' => trim((string)($_POST['biography_tg'] ?? $biography)),
            'biography_ru' => trim((string)($_POST['biography_ru'] ?? $biography)),
            'biography_en' => trim((string)($_POST['biography_en'] ?? $biography)),

            'awards' => $awards,
            'awards_tg' => trim((string)($_POST['awards_tg'] ?? $awards)),
            'awards_ru' => trim((string)($_POST['awards_ru'] ?? $awards)),
            'awards_en' => trim((string)($_POST['awards_en'] ?? $awards)),

            'image' => $image,
            'sort_order' => $sortOrder,
            'status' => in_array($status, ['active', 'inactive'], true) ? $status : 'active',
        ]);

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить руководителя</title>
    <style>
        body { margin:0; background:#f3f6fb; font-family:Arial,sans-serif; color:#0f172a; }
        .wrap { max-width:1100px; margin:30px auto; background:#fff; border:1px solid #dbe3ef; border-radius:16px; padding:22px; }
        h1 { margin:0 0 18px; }
        .grid { display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px; }
        label { display:grid; gap:6px; font-weight:900; font-size:13px; }
        input, textarea, select { width:100%; border:1px solid #cbd5e1; border-radius:10px; padding:10px; font:inherit; }
        textarea { min-height:110px; resize:vertical; }
        .wide { grid-column:1 / -1; }
        .error { background:#fee2e2; color:#991b1b; padding:12px; border-radius:10px; margin-bottom:14px; font-weight:900; }
        .actions { margin-top:18px; display:flex; gap:10px; }
        .btn { padding:11px 16px; border-radius:10px; border:0; font-weight:900; cursor:pointer; text-decoration:none; display:inline-flex; }
        .save { background:#2563eb; color:white; }
        .back { background:#0f172a; color:white; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Добавить руководителя</h1>

    <?php if ($error !== ''): ?>
        <div class="error"><?= h($error) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="grid">
            <label>ФИО асосӣ
                <input name="full_name" required>
            </label>

            <label>ФИО TJ
                <input name="full_name_tg">
            </label>

            <label>ФИО RU
                <input name="full_name_ru">
            </label>

            <label>ФИО EN
                <input name="full_name_en">
            </label>

            <label>Должность асосӣ
                <input name="position">
            </label>

            <label>Должность TJ
                <input name="position_tg">
            </label>

            <label>Должность RU
                <input name="position_ru">
            </label>

            <label>Должность EN
                <input name="position_en">
            </label>

            <label>Ученая степень асосӣ
                <input name="degree">
            </label>

            <label>Ученая степень TJ
                <input name="degree_tg">
            </label>

            <label>Ученая степень RU
                <input name="degree_ru">
            </label>

            <label>Ученая степень EN
                <input name="degree_en">
            </label>

            <label>Email
                <input name="email" type="email">
            </label>

            <label>Телефон
                <input name="phone">
            </label>

            <label>Порядок
                <input name="sort_order" type="number" value="0">
            </label>

            <label>Статус
                <select name="status">
                    <option value="active">active</option>
                    <option value="inactive">inactive</option>
                </select>
            </label>

            <label>Фото
                <input name="image" type="file" accept=".jpg,.jpeg,.png,.webp">
            </label>

            <label class="wide">Биография асосӣ
                <textarea name="biography"></textarea>
            </label>

            <label class="wide">Биография TJ
                <textarea name="biography_tg"></textarea>
            </label>

            <label class="wide">Биография RU
                <textarea name="biography_ru"></textarea>
            </label>

            <label class="wide">Биография EN
                <textarea name="biography_en"></textarea>
            </label>

            <label class="wide">Награды асосӣ
                <textarea name="awards"></textarea>
            </label>

            <label class="wide">Награды TJ
                <textarea name="awards_tg"></textarea>
            </label>

            <label class="wide">Награды RU
                <textarea name="awards_ru"></textarea>
            </label>

            <label class="wide">Награды EN
                <textarea name="awards_en"></textarea>
            </label>
        </div>

        <div class="actions">
            <button class="btn save" type="submit">Сохранить</button>
            <a class="btn back" href="index.php">Назад</a>
        </div>
    </form>
</div>
</body>
</html>