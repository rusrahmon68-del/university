<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

function getMenuItems(PDO $pdo, string $menuSlug): array
{
    $stmt = $pdo->prepare("
        SELECT
            mi.*,
            p.slug AS page_slug,
            p.title AS page_title
        FROM menu_items mi
        INNER JOIN menus m ON m.id = mi.menu_id
        LEFT JOIN pages p ON p.id = mi.page_id
        WHERE m.slug = :menu_slug
          AND m.status = 'active'
          AND mi.status = 'active'
        ORDER BY
            COALESCE(mi.parent_id, 0) ASC,
            mi.sort_order ASC,
            mi.id ASC
    ");

    $stmt->execute([
        'menu_slug' => $menuSlug,
    ]);

    return $stmt->fetchAll();
}

function buildMenuTree(array $items, ?int $parentId = null): array
{
    $tree = [];

    foreach ($items as $item) {
        $itemParentId = $item['parent_id'] !== null ? (int)$item['parent_id'] : null;

        if ($itemParentId === $parentId) {
            $item['children'] = buildMenuTree($items, (int)$item['id']);
            $tree[] = $item;
        }
    }

    return $tree;
}

function menuItemUrl(array $item): string
{
    $type = $item['type'] ?? 'none';

    if ($type === 'page' && !empty($item['page_slug'])) {
        return appUrl('page.php?slug=' . urlencode((string)$item['page_slug']));
    }

    if ($type === 'news') {
        return appUrl('pages/news.php');
    }

    if ($type === 'articles') {
        return appUrl('pages/articles.php');
    }

    if ($type === 'announcements') {
        return appUrl('pages/announcements.php');
    }

    if ($type === 'faculties') {
        return appUrl('pages/faculties.php');
    }

    if ($type === 'departments') {
        return appUrl('pages/departments.php');
    }

    if ($type === 'specialties') {
        return appUrl('pages/specialties.php');
    }

    if ($type === 'documents') {
        return appUrl('pages/documents.php');
    }

    if ($type === 'gallery') {
        return appUrl('pages/gallery.php');
    }

    if ($type === 'contact') {
        return appUrl('pages/contact.php');
    }

    if ($type === 'custom' && !empty($item['url'])) {
        $url = trim((string)$item['url']);

        if ($url === '/') {
            return appUrl();
        }

        if (preg_match('/^(https?:\/\/|mailto:|tel:)/i', $url)) {
            return $url;
        }

        return appUrl($url);
    }

    return '#';
}