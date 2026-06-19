<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/menu-functions.php';

$menuItems = getMenuItems($pdo, 'main-menu');
$menuTree = buildMenuTree($menuItems);

if (!function_exists('renderNavbarTree')) {
    function renderNavbarTree(array $items): void
    {
        foreach ($items as $item) {
            $hasChildren = !empty($item['children']);
            $url = menuItemUrl($item);
            ?>
            <li class="nav-item <?= $hasChildren ? 'has-submenu' : '' ?>">
                <a href="<?= e($url) ?>" target="<?= e($item['target'] ?? '_self') ?>">
                    <?= e($item['title']) ?>
                    <?php if ($hasChildren): ?>
                        <span class="submenu-arrow">▾</span>
                    <?php endif; ?>
                </a>

                <?php if ($hasChildren): ?>
                    <ul class="submenu">
                        <?php renderNavbarTree($item['children']); ?>
                    </ul>
                <?php endif; ?>
            </li>
            <?php
        }
    }
}
?>

<nav class="main-nav">
    <button class="mobile-menu-btn" type="button" aria-label="Открыть меню">
        ☰
    </button>

    <ul class="main-menu">
        <?php renderNavbarTree($menuTree); ?>
    </ul>
</nav>