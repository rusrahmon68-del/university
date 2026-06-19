<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';

function adminStartSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function currentAdmin(): ?array
{
    adminStartSession();

    return $_SESSION['admin_user'] ?? null;
}

function isAdminLoggedIn(): bool
{
    return currentAdmin() !== null;
}

function requireAdmin(): void
{
    if (!isAdminLoggedIn()) {
        header('Location: ' . appUrl('admin/login.php'));
        exit;
    }
}

function redirectIfAdminLoggedIn(): void
{
    if (isAdminLoggedIn()) {
        header('Location: ' . appUrl('admin/index.php'));
        exit;
    }
}