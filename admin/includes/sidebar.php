<aside class="admin-sidebar">
    <a href="<?= appUrl('admin/index.php') ?>" class="admin-brand">
        <span class="admin-brand-icon">U</span>
        <span>Админка</span>
    </a>

    <nav class="admin-menu">
        <div class="admin-menu-section">Главная</div>
        <a href="<?= appUrl('admin/index.php') ?>">Панель управления</a>

        <div class="admin-menu-section">Контент</div>
        <a href="<?= appUrl('admin/pages/index.php') ?>">Страницы</a>
        <a href="<?= appUrl('admin/news/index.php') ?>">Новости</a>
        <a href="<?= appUrl('admin/articles/index.php') ?>">Статьи</a>
        <a href="<?= appUrl('admin/announcements/index.php') ?>">Объявления</a>

        <div class="admin-menu-section">Навигация</div>
        <a href="<?= appUrl('admin/menus/index.php') ?>">Меню</a>
        <a href="<?= appUrl('admin/menu-items/index.php') ?>">Пункты меню</a>

        <div class="admin-menu-section">Структура вуза</div>
        <a href="<?= appUrl('admin/specialties/index.php') ?>">Специальности</a>

        <div class="admin-menu-section">Медиа</div>
        <a href="<?= appUrl('admin/documents/index.php') ?>">Документы</a>
        <a href="<?= appUrl('admin/gallery/index.php') ?>">Галерея</a>

        <div class="admin-menu-section">Система</div>
        <a href="<?= appUrl('admin/users/index.php') ?>">Пользователи</a>
        <a href="<?= appUrl('admin/settings/index.php') ?>">Настройки</a>
        <a href="<?= appUrl('admin/logout.php') ?>" class="logout-link">Выйти</a>
    </nav>
</aside>