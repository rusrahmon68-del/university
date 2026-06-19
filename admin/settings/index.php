<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

requireAdmin();

$pageTitle = 'Настройки сайта';

$pdo->exec("
    INSERT INTO settings (
        id,
        site_name,
        site_description,
        phone,
        email,
        address
    )
    VALUES (
        1,
        'Сайт вуза',
        'Официальный сайт высшего учебного заведения',
        '+992 00 000 00 00',
        'info@example.com',
        'Республика Таджикистан'
    )
    ON DUPLICATE KEY UPDATE id = id
");

$stmt = $pdo->query("
    SELECT *
    FROM settings
    WHERE id = 1
    LIMIT 1
");

$settings = $stmt->fetch();

$errors = [];

$form = [
    'site_name' => $settings['site_name'] ?? '',
    'site_description' => $settings['site_description'] ?? '',
    'phone' => $settings['phone'] ?? '',
    'email' => $settings['email'] ?? '',
    'address' => $settings['address'] ?? '',
    'facebook' => $settings['facebook'] ?? '',
    'instagram' => $settings['instagram'] ?? '',
    'telegram' => $settings['telegram'] ?? '',
    'youtube' => $settings['youtube'] ?? '',
];

function uploadSiteLogo(array $file, array &$errors): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $errors[] = 'Ошибка загрузки логотипа.';
        return null;
    }

    if (($file['size'] ?? 0) > 3 * 1024 * 1024) {
        $errors[] = 'Размер логотипа не должен превышать 3 МБ.';
        return null;
    }

    $originalName = $file['name'] ?? '';
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];

    if (!in_array($ext, $allowedExt, true)) {
        $errors[] = 'Разрешены только форматы: jpg, jpeg, png, webp, gif, svg.';
        return null;
    }

    $newName = 'logo-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $uploadDir = __DIR__ . '/../../assets/uploads/settings/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $targetPath = $uploadDir . $newName;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        $errors[] = 'Не удалось сохранить логотип.';
        return null;
    }

    return $newName;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['site_name'] = trim($_POST['site_name'] ?? '');
    $form['site_description'] = trim($_POST['site_description'] ?? '');
    $form['phone'] = trim($_POST['phone'] ?? '');
    $form['email'] = trim($_POST['email'] ?? '');
    $form['address'] = trim($_POST['address'] ?? '');
    $form['facebook'] = trim($_POST['facebook'] ?? '');
    $form['instagram'] = trim($_POST['instagram'] ?? '');
    $form['telegram'] = trim($_POST['telegram'] ?? '');
    $form['youtube'] = trim($_POST['youtube'] ?? '');

    if ($form['site_name'] === '') {
        $errors[] = 'Введите название сайта/вуза.';
    }

    if ($form['email'] !== '' && !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email.';
    }

    $newLogo = uploadSiteLogo($_FILES['logo'] ?? [], $errors);

    if (empty($errors)) {
        $logoName = $settings['logo'] ?? null;

        if ($newLogo !== null) {
            if (!empty($settings['logo'])) {
                $oldLogoPath = __DIR__ . '/../../assets/uploads/settings/' . $settings['logo'];

                if (is_file($oldLogoPath)) {
                    unlink($oldLogoPath);
                }
            }

            $logoName = $newLogo;
        }

        $stmt = $pdo->prepare("
            UPDATE settings
            SET
                site_name = :site_name,
                site_description = :site_description,
                logo = :logo,
                phone = :phone,
                email = :email,
                address = :address,
                facebook = :facebook,
                instagram = :instagram,
                telegram = :telegram,
                youtube = :youtube
            WHERE id = 1
        ");

        $stmt->execute([
            'site_name' => $form['site_name'],
            'site_description' => $form['site_description'] !== '' ? $form['site_description'] : null,
            'logo' => $logoName,
            'phone' => $form['phone'] !== '' ? $form['phone'] : null,
            'email' => $form['email'] !== '' ? $form['email'] : null,
            'address' => $form['address'] !== '' ? $form['address'] : null,
            'facebook' => $form['facebook'] !== '' ? $form['facebook'] : null,
            'instagram' => $form['instagram'] !== '' ? $form['instagram'] : null,
            'telegram' => $form['telegram'] !== '' ? $form['telegram'] : null,
            'youtube' => $form['youtube'] !== '' ? $form['youtube'] : null,
        ]);

        adminSetFlash('success', 'Настройки сайта успешно сохранены.');

        header('Location: ' . appUrl('admin/settings/index.php'));
        exit;
    }
}

$flash = adminGetFlash();

require_once __DIR__ . '/../includes/header.php';
?>

<?php if ($flash): ?>
    <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-danger' ?>">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>

<section class="admin-panel-card">
    <div class="admin-section-header">
        <div>
            <h2>Настройки сайта</h2>
            <p>Основная информация, которая отображается на публичном сайте.</p>
        </div>

        <a href="<?= appUrl() ?>" target="_blank" class="btn-admin btn-light-admin">
            Открыть сайт
        </a>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="admin-form">
        <div class="form-grid">
            <div class="form-group">
                <label for="site_name">Название сайта / вуза *</label>
                <input
                    type="text"
                    id="site_name"
                    name="site_name"
                    value="<?= e($form['site_name']) ?>"
                    placeholder="Например: ДДМИТ"
                    required
                >
            </div>

            <div class="form-group">
                <label for="logo">Логотип</label>
                <input
                    type="file"
                    id="logo"
                    name="logo"
                    accept=".jpg,.jpeg,.png,.webp,.gif,.svg"
                >

                <?php if (!empty($settings['logo'])): ?>
                    <div class="current-image-box">
                        <p>Текущий логотип:</p>
                        <img
                            src="<?= appUrl('assets/uploads/settings/' . $settings['logo']) ?>"
                            alt="<?= e($form['site_name']) ?>"
                            class="admin-logo-preview"
                        >
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-group">
            <label for="site_description">Описание сайта</label>
            <textarea
                id="site_description"
                name="site_description"
                placeholder="Краткое описание университета"
            ><?= e($form['site_description']) ?></textarea>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="phone">Телефон</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="<?= e($form['phone']) ?>"
                    placeholder="+992 00 000 00 00"
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= e($form['email']) ?>"
                    placeholder="info@example.com"
                >
            </div>
        </div>

        <div class="form-group">
            <label for="address">Адрес</label>
            <textarea
                id="address"
                name="address"
                placeholder="Адрес университета"
            ><?= e($form['address']) ?></textarea>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="facebook">Facebook</label>
                <input
                    type="url"
                    id="facebook"
                    name="facebook"
                    value="<?= e($form['facebook']) ?>"
                    placeholder="https://facebook.com/..."
                >
            </div>

            <div class="form-group">
                <label for="instagram">Instagram</label>
                <input
                    type="url"
                    id="instagram"
                    name="instagram"
                    value="<?= e($form['instagram']) ?>"
                    placeholder="https://instagram.com/..."
                >
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="telegram">Telegram</label>
                <input
                    type="url"
                    id="telegram"
                    name="telegram"
                    value="<?= e($form['telegram']) ?>"
                    placeholder="https://t.me/..."
                >
            </div>

            <div class="form-group">
                <label for="youtube">YouTube</label>
                <input
                    type="url"
                    id="youtube"
                    name="youtube"
                    value="<?= e($form['youtube']) ?>"
                    placeholder="https://youtube.com/..."
                >
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-admin btn-primary-admin">
                Сохранить настройки
            </button>

            <a href="<?= appUrl('admin/index.php') ?>" class="btn-admin btn-light-admin">
                Отмена
            </a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>