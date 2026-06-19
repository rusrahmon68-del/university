<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Редактировать пользователя';

function userColumnExists(PDO $pdo, string $column): bool
{
    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = 'users'
          AND COLUMN_NAME = :column_name
    ");

    $stmt->execute([
        'column_name' => $column,
    ]);

    return (int)$stmt->fetchColumn() > 0;
}

function userPasswordColumn(PDO $pdo): string
{
    return userColumnExists($pdo, 'password_hash') ? 'password_hash' : 'password';
}

function usernameExists(PDO $pdo, string $username, ?int $exceptId = null): bool
{
    if ($exceptId !== null) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username AND id != :id");
        $stmt->execute([
            'username' => $username,
            'id' => $exceptId,
        ]);

        return (int)$stmt->fetchColumn() > 0;
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username");
    $stmt->execute([
        'username' => $username,
    ]);

    return (int)$stmt->fetchColumn() > 0;
}

function userEmailExists(PDO $pdo, string $email, ?int $exceptId = null): bool
{
    if ($email === '') {
        return false;
    }

    if ($exceptId !== null) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email AND id != :id");
        $stmt->execute([
            'email' => $email,
            'id' => $exceptId,
        ]);

        return (int)$stmt->fetchColumn() > 0;
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
    $stmt->execute([
        'email' => $email,
    ]);

    return (int)$stmt->fetchColumn() > 0;
}

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    adminSetFlash('danger', 'Пользователь не найден.');
    header('Location: ' . appUrl('admin/users/index.php'));
    exit;
}

$stmt = $pdo->prepare("
    SELECT
        id,
        username,
        full_name,
        email,
        role,
        status
    FROM users
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    'id' => $id,
]);

$user = $stmt->fetch();

if (!$user) {
    adminSetFlash('danger', 'Пользователь не найден.');
    header('Location: ' . appUrl('admin/users/index.php'));
    exit;
}

$errors = [];

$form = [
    'username' => $user['username'],
    'full_name' => $user['full_name'] ?? '',
    'email' => $user['email'] ?? '',
    'role' => $user['role'] ?? 'editor',
    'status' => $user['status'] ?? 'active',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['username'] = trim($_POST['username'] ?? '');
    $form['full_name'] = trim($_POST['full_name'] ?? '');
    $form['email'] = trim($_POST['email'] ?? '');
    $form['role'] = trim($_POST['role'] ?? 'editor');
    $form['status'] = trim($_POST['status'] ?? 'active');

    $password = (string)($_POST['password'] ?? '');
    $passwordConfirm = (string)($_POST['password_confirm'] ?? '');

    if ($form['username'] === '') {
        $errors[] = 'Введите логин.';
    }

    if (!preg_match('/^[a-zA-Z0-9_\.@-]{3,100}$/', $form['username'])) {
        $errors[] = 'Логин должен быть от 3 символов и содержать только латинские буквы, цифры, точку, дефис, подчёркивание или @.';
    }

    if ($form['full_name'] === '') {
        $errors[] = 'Введите ФИО пользователя.';
    }

    if ($form['email'] !== '' && !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email.';
    }

    if (!in_array($form['role'], ['super_admin', 'admin', 'editor'], true)) {
        $errors[] = 'Некорректная роль.';
    }

    if (!in_array($form['status'], ['active', 'inactive'], true)) {
        $errors[] = 'Некорректный статус.';
    }

    if ($password !== '') {
        if (mb_strlen($password) < 6) {
            $errors[] = 'Пароль должен быть минимум 6 символов.';
        }

        if ($password !== $passwordConfirm) {
            $errors[] = 'Пароли не совпадают.';
        }
    }

    if (usernameExists($pdo, $form['username'], $id)) {
        $errors[] = 'Пользователь с таким логином уже существует.';
    }

    if (userEmailExists($pdo, $form['email'], $id)) {
        $errors[] = 'Пользователь с таким email уже существует.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            UPDATE users
            SET
                username = :username,
                full_name = :full_name,
                email = :email,
                role = :role,
                status = :status
            WHERE id = :id
        ");

        $stmt->execute([
            'username' => $form['username'],
            'full_name' => $form['full_name'],
            'email' => $form['email'] !== '' ? $form['email'] : null,
            'role' => $form['role'],
            'status' => $form['status'],
            'id' => $id,
        ]);

        if ($password !== '') {
            $passwordColumn = userPasswordColumn($pdo);
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                UPDATE users
                SET {$passwordColumn} = :password_hash
                WHERE id = :id
            ");

            $stmt->execute([
                'password_hash' => $passwordHash,
                'id' => $id,
            ]);
        }

        adminSetFlash('success', 'Пользователь успешно обновлён.');

        header('Location: ' . appUrl('admin/users/index.php'));
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Редактирование пользователя</h2>
            <p>ID пользователя: <?= (int)$id ?></p>
        </div>

        <a href="<?= appUrl('admin/users/index.php') ?>" class="btn-admin btn-light-admin">
            Назад
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="admin-form">
        <div class="form-grid">
            <div class="form-group">
                <label for="username">Логин *</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="<?= e($form['username']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="full_name">ФИО *</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="<?= e($form['full_name']) ?>"
                    required
                >
            </div>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= e($form['email']) ?>"
            >
        </div>

        <div class="password-change-box">
            <h3>Смена пароля</h3>
            <p>Оставьте поля пустыми, если пароль менять не нужно.</p>

            <div class="form-grid">
                <div class="form-group">
                    <label for="password">Новый пароль</label>
                    <input type="password" id="password" name="password">
                </div>

                <div class="form-group">
                    <label for="password_confirm">Повтор нового пароля</label>
                    <input type="password" id="password_confirm" name="password_confirm">
                </div>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="role">Роль</label>
                <select id="role" name="role">
                    <option value="super_admin" <?= $form['role'] === 'super_admin' ? 'selected' : '' ?>>
                        Главный администратор
                    </option>
                    <option value="admin" <?= $form['role'] === 'admin' ? 'selected' : '' ?>>
                        Администратор
                    </option>
                    <option value="editor" <?= $form['role'] === 'editor' ? 'selected' : '' ?>>
                        Редактор
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="status">Статус</label>
                <select id="status" name="status">
                    <option value="active" <?= $form['status'] === 'active' ? 'selected' : '' ?>>
                        Активен
                    </option>
                    <option value="inactive" <?= $form['status'] === 'inactive' ? 'selected' : '' ?>>
                        Отключён
                    </option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-admin btn-primary-admin">
                Сохранить изменения
            </button>

            <a href="<?= appUrl('admin/users/index.php') ?>" class="btn-admin btn-light-admin">
                Отмена
            </a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>