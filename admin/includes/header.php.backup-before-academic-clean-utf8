<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

requireAdmin();

$admin = currentAdmin();
$config = require __DIR__ . '/../../config/app.php';
$appName = $config['app_name'] ?? 'Сайт вуза';
$pageTitle = $pageTitle ?? 'Панель управления';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> — <?= e($appName) ?></title>
    <link rel="stylesheet" href="<?= appUrl('assets/css/admin.css') ?>">
</head>
<body class="admin-body">

<div class="admin-layout">
    <?php require __DIR__ . '/sidebar.php'; ?>

    <div class="admin-main">
        <header class="admin-topbar">
            <div>
                <h1><?= e($pageTitle) ?></h1>
                <p>Управление сайтом высшего учебного заведения</p>
            </div>

            <div class="admin-user-box">
                <div class="admin-user-avatar">
                    <?= e(mb_substr($admin['full_name'] ?? 'A', 0, 1)) ?>
                </div>
                <div>
                    <strong><?= e($admin['full_name'] ?? 'Администратор') ?></strong>
                    <span><?= e($admin['role'] ?? '') ?></span>
                </div>
            </div>
        </header>

        <main class="admin-content">