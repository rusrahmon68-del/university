<?php
// PUBLIC_CONTACT_V2_STABLE

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/language.php';

$currentLang = currentLanguage();

if (!function_exists('contactV2Text')) {
    function contactV2Text(string $key): string
    {
        $lang = currentLanguage();

        $texts = [
            'title' => [
                'tg' => 'Тамос',
                'ru' => 'Контакты',
                'en' => 'Contacts',
            ],
            'label' => [
                'tg' => 'Бо институт дар тамос шавед',
                'ru' => 'Свяжитесь с институтом',
                'en' => 'Contact the institute',
            ],
            'description' => [
                'tg' => 'Маълумоти тамос, суроға ва шакли ирсоли паём ба институт.',
                'ru' => 'Контактная информация, адрес и форма отправки сообщения в институт.',
                'en' => 'Contact information, address and message form for the institute.',
            ],
            'contact_information' => [
                'tg' => 'Маълумоти тамос',
                'ru' => 'Контактная информация',
                'en' => 'Contact information',
            ],
            'write_to_us' => [
                'tg' => 'Ба мо нависед',
                'ru' => 'Напишите нам',
                'en' => 'Write to us',
            ],
            'phone' => [
                'tg' => 'Телефон',
                'ru' => 'Телефон',
                'en' => 'Phone',
            ],
            'email' => [
                'tg' => 'Email',
                'ru' => 'Email',
                'en' => 'Email',
            ],
            'address' => [
                'tg' => 'Суроға',
                'ru' => 'Адрес',
                'en' => 'Address',
            ],
            'social_networks' => [
                'tg' => 'Шабакаҳои иҷтимоӣ',
                'ru' => 'Социальные сети',
                'en' => 'Social networks',
            ],
            'your_name' => [
                'tg' => 'Номи шумо',
                'ru' => 'Ваше имя',
                'en' => 'Your name',
            ],
            'your_email' => [
                'tg' => 'Email-и шумо',
                'ru' => 'Ваш email',
                'en' => 'Your email',
            ],
            'your_phone' => [
                'tg' => 'Телефони шумо',
                'ru' => 'Ваш телефон',
                'en' => 'Your phone',
            ],
            'subject' => [
                'tg' => 'Мавзӯъ',
                'ru' => 'Тема',
                'en' => 'Subject',
            ],
            'message' => [
                'tg' => 'Паём',
                'ru' => 'Сообщение',
                'en' => 'Message',
            ],
            'send_message' => [
                'tg' => 'Фиристодан',
                'ru' => 'Отправить',
                'en' => 'Send message',
            ],
            'message_sent' => [
                'tg' => 'Паёми шумо фиристода шуд.',
                'ru' => 'Ваше сообщение отправлено.',
                'en' => 'Your message has been sent.',
            ],
            'message_error' => [
                'tg' => 'Ҳангоми фиристодани паём хатогӣ рух дод.',
                'ru' => 'Произошла ошибка при отправке сообщения.',
                'en' => 'An error occurred while sending the message.',
            ],
            'fill_required_fields' => [
                'tg' => 'Майдонҳои ҳатмиро пур кунед.',
                'ru' => 'Заполните обязательные поля.',
                'en' => 'Fill in the required fields.',
            ],
            'not_specified' => [
                'tg' => 'Нишон дода нашудааст',
                'ru' => 'Не указано',
                'en' => 'Not specified',
            ],
            'form_not_available' => [
                'tg' => 'Формаи ирсоли паём ҳоло фаъол нест.',
                'ru' => 'Форма отправки сообщения пока недоступна.',
                'en' => 'The message form is currently unavailable.',
            ],
        ];

        return $texts[$key][$lang] ?? $texts[$key]['ru'] ?? $key;
    }
}

if (!function_exists('contactV2TableExists')) {
    function contactV2TableExists(PDO $pdo, string $table): bool
    {
        try {
            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM INFORMATION_SCHEMA.TABLES
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = :table_name
            ");

            $stmt->execute([
                'table_name' => $table,
            ]);

            return (int)$stmt->fetchColumn() > 0;
        } catch (Throwable $e) {
            return false;
        }
    }
}

if (!function_exists('contactV2ColumnExists')) {
    function contactV2ColumnExists(PDO $pdo, string $table, string $column): bool
    {
        try {
            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = :table_name
                  AND COLUMN_NAME = :column_name
            ");

            $stmt->execute([
                'table_name' => $table,
                'column_name' => $column,
            ]);

            return (int)$stmt->fetchColumn() > 0;
        } catch (Throwable $e) {
            return false;
        }
    }
}

if (!function_exists('contactV2Pick')) {
    function contactV2Pick(array $data, array $keys, string $default = ''): string
    {
        foreach ($keys as $key) {
            if (isset($data[$key]) && trim((string)$data[$key]) !== '') {
                return trim((string)$data[$key]);
            }
        }

        return $default;
    }
}

$pageTitle = contactV2Text('title');

$settings = [];

if (contactV2TableExists($pdo, 'settings')) {
    try {
        $stmt = $pdo->query("SELECT * FROM `settings` WHERE `id` = 1 LIMIT 1");
        $settings = $stmt->fetch() ?: [];
    } catch (Throwable $e) {
        $settings = [];
    }
}

$sitePhone = contactV2Pick($settings, ['phone', 'site_phone', 'contact_phone'], '+992 400 444484');
$siteEmail = contactV2Pick($settings, ['email', 'site_email', 'contact_email'], 'info@example.com');
$siteAddress = contactV2Pick($settings, ['address', 'site_address', 'contact_address'], 'Республика Таджикистан, город Душанбе');
$socialLinks = contactV2Pick($settings, ['social_links', 'social_networks'], contactV2Text('not_specified'));

$form = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'subject' => '',
    'message' => '',
];

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['name'] = trim((string)($_POST['name'] ?? ''));
    $form['email'] = trim((string)($_POST['email'] ?? ''));
    $form['phone'] = trim((string)($_POST['phone'] ?? ''));
    $form['subject'] = trim((string)($_POST['subject'] ?? ''));
    $form['message'] = trim((string)($_POST['message'] ?? ''));

    if ($form['name'] === '' || $form['email'] === '' || $form['message'] === '') {
        $errors[] = contactV2Text('fill_required_fields');
    }

    if ($form['email'] !== '' && !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = contactV2Text('message_error');
    }

    if (empty($errors)) {
        if (!contactV2TableExists($pdo, 'contact_messages')) {
            $errors[] = contactV2Text('form_not_available');
        } else {
            $insertData = [
                'name' => $form['name'],
                'email' => $form['email'],
                'phone' => $form['phone'],
                'subject' => $form['subject'],
                'message' => $form['message'],
                'status' => 'new',
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $columns = [];
            $params = [];

            foreach ($insertData as $column => $value) {
                if (contactV2ColumnExists($pdo, 'contact_messages', $column)) {
                    $columns[] = $column;
                    $params[$column] = $value;
                }
            }

            if (empty($columns)) {
                $errors[] = contactV2Text('message_error');
            } else {
                try {
                    $placeholders = [];

                    foreach ($columns as $column) {
                        $placeholders[] = ':' . $column;
                    }

                    $sql = "INSERT INTO `contact_messages` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', $placeholders) . ")";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($params);

                    $success = true;

                    $form = [
                        'name' => '',
                        'email' => '',
                        'phone' => '',
                        'subject' => '',
                        'message' => '',
                    ];
                } catch (Throwable $e) {
                    $errors[] = contactV2Text('message_error');
                }
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
.contact-v2 {
    background: #edf1f2;
    padding: 34px 0 46px;
}

.contact-v2-hero {
    background:
        radial-gradient(circle at 85% 20%, rgba(154, 122, 63, 0.14), transparent 28%),
        linear-gradient(135deg, #f7f8f6 0%, #ffffff 100%);
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 34px 36px;
    margin-bottom: 20px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.contact-v2-label {
    display: inline-flex;
    padding: 8px 13px;
    border-radius: 999px;
    background: #e8dfcf;
    color: #765c32;
    font-size: 13px;
    font-weight: 900;
    margin-bottom: 16px;
}

.contact-v2-hero h1 {
    margin: 0 0 14px;
    color: #24323a;
    font-size: clamp(34px, 4vw, 54px);
    line-height: 1.05;
    font-weight: 950;
}

.contact-v2-hero p {
    max-width: 820px;
    margin: 0;
    color: #4b5d67;
    font-size: 17px;
    line-height: 1.7;
}

.contact-v2-layout {
    display: grid;
    grid-template-columns: 0.9fr 1.1fr;
    gap: 20px;
    align-items: start;
}

.contact-v2-card {
    background: #ffffff;
    border: 1px solid #d9dee7;
    border-radius: 14px;
    padding: 24px;
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.06);
}

.contact-v2-card h2 {
    margin: 0 0 18px;
    color: #24323a;
    font-size: 24px;
    line-height: 1.25;
    font-weight: 950;
}

.contact-v2-info-list {
    display: grid;
    gap: 12px;
}

.contact-v2-info-item {
    background: #f7f8f6;
    border: 1px solid #e5eaf2;
    border-radius: 12px;
    padding: 14px;
}

.contact-v2-info-item span {
    display: block;
    color: #64748b;
    font-size: 12px;
    font-weight: 900;
    margin-bottom: 6px;
}

.contact-v2-info-item strong {
    color: #24323a;
    font-weight: 950;
    line-height: 1.5;
}

.contact-v2-social {
    margin-top: 18px;
    padding-top: 18px;
    border-top: 1px solid #e5eaf2;
}

.contact-v2-social h3 {
    margin: 0 0 10px;
    color: #24323a;
    font-size: 18px;
    font-weight: 950;
}

.contact-v2-social p {
    margin: 0;
    color: #4b5d67;
    line-height: 1.7;
    font-weight: 700;
}

.contact-v2-form {
    display: grid;
    gap: 14px;
}

.contact-v2-form-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

.contact-v2-form label {
    display: grid;
    gap: 7px;
    color: #334155;
    font-weight: 900;
}

.contact-v2-form input,
.contact-v2-form textarea {
    width: 100%;
    border: 1px solid #d9dee7;
    border-radius: 10px;
    padding: 12px 14px;
    background: #ffffff;
    color: #24323a;
    font: inherit;
    outline: none;
}

.contact-v2-form input:focus,
.contact-v2-form textarea:focus {
    border-color: #9a7a3f;
    box-shadow: 0 0 0 4px rgba(154, 122, 63, 0.12);
}

.contact-v2-submit {
    min-height: 42px;
    border: 0;
    border-radius: 9px;
    background: #9a7a3f;
    color: #ffffff;
    font-weight: 950;
    text-transform: uppercase;
    cursor: pointer;
    padding: 0 22px;
    justify-self: start;
}

.contact-v2-alert {
    border-radius: 12px;
    padding: 14px 16px;
    font-weight: 900;
    margin-bottom: 16px;
}

.contact-v2-alert.success {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #bbf7d0;
}

.contact-v2-alert.danger {
    background: #fef2f2;
    color: #b91c1c;
    border: 1px solid #fecaca;
}

@media (max-width: 900px) {
    .contact-v2-layout {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 640px) {
    .contact-v2-hero,
    .contact-v2-card {
        padding: 24px;
    }

    .contact-v2-form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<main class="contact-v2">
    <div class="container">
        <section class="contact-v2-hero">
            <span class="contact-v2-label">
                <?= e(contactV2Text('label')) ?>
            </span>

            <h1><?= e(contactV2Text('title')) ?></h1>

            <p><?= e(contactV2Text('description')) ?></p>
        </section>

        <section class="contact-v2-layout">
            <article class="contact-v2-card">
                <h2><?= e(contactV2Text('contact_information')) ?></h2>

                <div class="contact-v2-info-list">
                    <div class="contact-v2-info-item">
                        <span><?= e(contactV2Text('phone')) ?></span>
                        <strong><?= e($sitePhone) ?></strong>
                    </div>

                    <div class="contact-v2-info-item">
                        <span><?= e(contactV2Text('email')) ?></span>
                        <strong><?= e($siteEmail) ?></strong>
                    </div>

                    <div class="contact-v2-info-item">
                        <span><?= e(contactV2Text('address')) ?></span>
                        <strong><?= e($siteAddress) ?></strong>
                    </div>
                </div>

                <div class="contact-v2-social">
                    <h3><?= e(contactV2Text('social_networks')) ?></h3>
                    <p><?= nl2br(e($socialLinks)) ?></p>
                </div>
            </article>

            <article class="contact-v2-card">
                <h2><?= e(contactV2Text('write_to_us')) ?></h2>

                <?php if ($success): ?>
                    <div class="contact-v2-alert success">
                        <?= e(contactV2Text('message_sent')) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="contact-v2-alert danger">
                        <?php foreach ($errors as $error): ?>
                            <div><?= e($error) ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= e($_SERVER['REQUEST_URI'] ?? '') ?>" class="contact-v2-form">
                    <div class="contact-v2-form-row">
                        <label>
                            <?= e(contactV2Text('your_name')) ?> *
                            <input type="text" name="name" value="<?= e($form['name']) ?>" required>
                        </label>

                        <label>
                            <?= e(contactV2Text('your_email')) ?> *
                            <input type="email" name="email" value="<?= e($form['email']) ?>" required>
                        </label>
                    </div>

                    <div class="contact-v2-form-row">
                        <label>
                            <?= e(contactV2Text('your_phone')) ?>
                            <input type="text" name="phone" value="<?= e($form['phone']) ?>">
                        </label>

                        <label>
                            <?= e(contactV2Text('subject')) ?>
                            <input type="text" name="subject" value="<?= e($form['subject']) ?>">
                        </label>
                    </div>

                    <label>
                        <?= e(contactV2Text('message')) ?> *
                        <textarea name="message" rows="7" required><?= e($form['message']) ?></textarea>
                    </label>

                    <button type="submit" class="contact-v2-submit">
                        <?= e(contactV2Text('send_message')) ?>
                    </button>
                </form>
            </article>
        </section>
    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>