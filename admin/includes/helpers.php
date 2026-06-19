<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/auth.php';

function adminSetFlash(string $type, string $message): void
{
    adminStartSession();

    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function adminGetFlash(): ?array
{
    adminStartSession();

    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function makeSlug(string $value): string
{
    $value = trim($value);

    $map = [
        'А' => 'a', 'Б' => 'b', 'В' => 'v', 'Г' => 'g', 'Д' => 'd',
        'Е' => 'e', 'Ё' => 'yo', 'Ж' => 'zh', 'З' => 'z', 'И' => 'i',
        'Й' => 'y', 'К' => 'k', 'Л' => 'l', 'М' => 'm', 'Н' => 'n',
        'О' => 'o', 'П' => 'p', 'Р' => 'r', 'С' => 's', 'Т' => 't',
        'У' => 'u', 'Ф' => 'f', 'Х' => 'h', 'Ц' => 'ts', 'Ч' => 'ch',
        'Ш' => 'sh', 'Щ' => 'sch', 'Ъ' => '', 'Ы' => 'y', 'Ь' => '',
        'Э' => 'e', 'Ю' => 'yu', 'Я' => 'ya',

        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd',
        'е' => 'e', 'ё' => 'yo', 'ж' => 'zh', 'з' => 'z', 'и' => 'i',
        'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n',
        'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't',
        'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'ts', 'ч' => 'ch',
        'ш' => 'sh', 'щ' => 'sch', 'ъ' => '', 'ы' => 'y', 'ь' => '',
        'э' => 'e', 'ю' => 'yu', 'я' => 'ya',

        'Ғ' => 'gh', 'ғ' => 'gh',
        'Ӣ' => 'i',  'ӣ' => 'i',
        'Қ' => 'q',  'қ' => 'q',
        'Ӯ' => 'u',  'ӯ' => 'u',
        'Ҳ' => 'h',  'ҳ' => 'h',
        'Ҷ' => 'j',  'ҷ' => 'j',
    ];

    $value = strtr($value, $map);
    $value = strtolower($value);
    $value = preg_replace('/[^a-z0-9]+/', '-', $value);
    $value = trim((string)$value, '-');

    return $value !== '' ? $value : 'item-' . time();
}

function pageSlugExists(PDO $pdo, string $slug, ?int $exceptId = null): bool
{
    if ($exceptId !== null) {
        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM pages
            WHERE slug = :slug
              AND id != :id
        ");

        $stmt->execute([
            'slug' => $slug,
            'id' => $exceptId,
        ]);

        return (int)$stmt->fetchColumn() > 0;
    }

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM pages
        WHERE slug = :slug
    ");

    $stmt->execute([
        'slug' => $slug,
    ]);

    return (int)$stmt->fetchColumn() > 0;
}

function pageStatusLabel(string $status): string
{
    return $status === 'published' ? 'Опубликовано' : 'Черновик';
}

function menuPositionLabel(string $position): string
{
    return match ($position) {
        'header' => 'Верхнее меню',
        'footer' => 'Меню футера',
        'sidebar' => 'Боковое меню',
        'mobile' => 'Мобильное меню',
        default => $position,
    };
}

function activeStatusLabel(string $status): string
{
    return $status === 'active' ? 'Активно' : 'Отключено';
}

function menuSlugExists(PDO $pdo, string $slug, ?int $exceptId = null): bool
{
    if ($exceptId !== null) {
        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM menus
            WHERE slug = :slug
              AND id != :id
        ");

        $stmt->execute([
            'slug' => $slug,
            'id' => $exceptId,
        ]);

        return (int)$stmt->fetchColumn() > 0;
    }

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM menus
        WHERE slug = :slug
    ");

    $stmt->execute([
        'slug' => $slug,
    ]);

    return (int)$stmt->fetchColumn() > 0;
}

function menuItemTypeLabel(string $type): string
{
    return match ($type) {
        'page' => 'Страница',
        'custom' => 'Своя ссылка',
        'news' => 'Новости',
        'articles' => 'Статьи',
        'announcements' => 'Объявления',
        'faculties' => 'Факультеты',
        'departments' => 'Кафедры',
        'specialties' => 'Специальности',
        'documents' => 'Документы',
        'gallery' => 'Галерея',
        'contact' => 'Контакты',
        'none' => 'Без ссылки',
        default => $type,
    };
}

function validMenuItemTypes(): array
{
    return [
        'page',
        'custom',
        'news',
        'articles',
        'announcements',
        'faculties',
        'departments',
        'specialties',
        'documents',
        'gallery',
        'contact',
        'none',
    ];
}