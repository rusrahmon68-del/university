<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

adminStartSession();
redirectIfAdminLoggedIn();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Введите логин и пароль.';
    } else {
        $stmt = $pdo->prepare("
            SELECT id, full_name, username, password, role, status
            FROM users
            WHERE username = :username
            LIMIT 1
        ");

        $stmt->execute([
            'username' => $username,
        ]);

        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $error = 'Неверный логин или пароль.';
        } elseif ($user['status'] !== 'active') {
            $error = 'Пользователь заблокирован.';
        } elseif (!in_array($user['role'], ['admin', 'editor'], true)) {
            $error = 'Нет доступа к админ-панели.';
        } else {
            session_regenerate_id(true);

            $_SESSION['admin_user'] = [
                'id' => (int)$user['id'],
                'full_name' => $user['full_name'],
                'username' => $user['username'],
                'role' => $user['role'],
            ];

            header('Location: ' . appUrl('admin/index.php'));
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в админ-панель</title>
    <link rel="stylesheet" href="<?= appUrl('assets/css/admin.css') ?>">
</head>
<body class="admin-login-body">

<div class="login-card">
    <div class="login-logo">U</div>

    <h1>Админ-панель</h1>
    <p class="login-subtitle">Вход для администратора сайта вуза</p>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form method="post" class="login-form">
        <div class="form-group">
            <label for="username">Логин</label>
            <input
                type="text"
                id="username"
                name="username"
                value="<?= e($_POST['username'] ?? '') ?>"
                placeholder="Введите логин"
                autocomplete="username"
                required
            >
        </div>

        <div class="form-group">
            <label for="password">Пароль</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Введите пароль"
                autocomplete="current-password"
                required
            >
        </div>

        <button type="submit" class="btn-admin btn-primary-admin">
            Войти
        </button>
    </form>

    <div class="login-help">
        <p>Тестовый доступ:</p>
        <code>admin / admin12345</code>
    </div>
</div>

</body>
</html>