<?php
// LANGUAGE_SWITCHER_V2

declare(strict_types=1);

$availableLanguages = [
    'tg' => [
        'label' => 'Тоҷикӣ',
        'short' => 'TG',
    ],
    'ru' => [
        'label' => 'Русский',
        'short' => 'RU',
    ],
    'en' => [
        'label' => 'English',
        'short' => 'EN',
    ],
];

function currentLanguage(): string
{
    $allowed = ['tg', 'ru', 'en'];

    $lang = $_GET['lang'] ?? ($_COOKIE['site_lang'] ?? 'ru');
    $lang = strtolower(trim((string)$lang));

    return in_array($lang, $allowed, true) ? $lang : 'ru';
}

function setLanguageCookie(): void
{
    $allowed = ['tg', 'ru', 'en'];

    if (!isset($_GET['lang'])) {
        return;
    }

    $lang = strtolower(trim((string)$_GET['lang']));

    if (!in_array($lang, $allowed, true)) {
        return;
    }

    setcookie('site_lang', $lang, time() + 60 * 60 * 24 * 365, '/');
    $_COOKIE['site_lang'] = $lang;
}

function languageUrl(string $lang): string
{
    $params = $_GET;
    $params['lang'] = $lang;

    $path = strtok($_SERVER['REQUEST_URI'], '?');
    $query = http_build_query($params);

    return $path . ($query !== '' ? '?' . $query : '');
}

function t(string $key): string
{
    $lang = currentLanguage();

    $translations = [
                'research' => [
            'tg' => 'Тадқиқот',
            'ru' => 'Исследования',
            'en' => 'Research',
        ],
        'budget_data' => [
            'tg' => 'Маълумоти буҷет',
            'ru' => 'Бюджетные данные',
            'en' => 'Budget data',
        ],
        'education' => [
            'tg' => 'Таҳсилот',
            'ru' => 'Образование',
            'en' => 'Education',
        ],
                'contact_page_description' => [
            'tg' => 'Маълумоти тамос барои робита бо донишгоҳ.',
            'ru' => 'Контактная информация для связи с университетом.',
            'en' => 'Contact information for communicating with the university.',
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
        'social_networks' => [
            'tg' => 'Шабакаҳои иҷтимоӣ',
            'ru' => 'Социальные сети',
            'en' => 'Social networks',
        ],
        'not_provided' => [
            'tg' => 'Нишон дода нашудааст',
            'ru' => 'Не указано',
            'en' => 'Not provided',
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
                'documents' => [
            'tg' => 'Ҳуҷҷатҳо',
            'ru' => 'Документы',
            'en' => 'Documents',
        ],
                'announcements_page_description' => [
            'tg' => 'Эълонҳо ва маълумоти муҳим барои донишҷӯён, кормандон ва довталабон.',
            'ru' => 'Объявления и важная информация для студентов, сотрудников и абитуриентов.',
            'en' => 'Announcements and important information for students, staff and applicants.',
        ],
        'announcement_not_found' => [
            'tg' => 'Эълон ёфт нашуд',
            'ru' => 'Объявление не найдено',
            'en' => 'Announcement not found',
        ],
        'announcement_not_found_text' => [
            'tg' => 'Эълони дархостшуда вуҷуд надорад ё нашр нашудааст.',
            'ru' => 'Запрошенное объявление не существует или не опубликовано.',
            'en' => 'The requested announcement does not exist or is not published.',
        ],
        'back_to_announcements' => [
            'tg' => 'Ба ҳамаи эълонҳо',
            'ru' => 'Ко всем объявлениям',
            'en' => 'Back to announcements',
        ],
        'important' => [
            'tg' => 'Муҳим',
            'ru' => 'Важное',
            'en' => 'Important',
        ],
        'from_date' => [
            'tg' => 'Аз',
            'ru' => 'С',
            'en' => 'From',
        ],
        'to_date' => [
            'tg' => 'То',
            'ru' => 'До',
            'en' => 'To',
        ],
        'announcement_content_empty' => [
            'tg' => 'Матни эълон ҳоло илова нашудааст.',
            'ru' => 'Текст объявления пока не добавлен.',
            'en' => 'Announcement content has not been added yet.',
        ],
                'articles_page_description' => [
            'tg' => 'Мақолаҳо, таҳлилҳо ва маводҳои муфиди донишгоҳ.',
            'ru' => 'Статьи, аналитика и полезные материалы университета.',
            'en' => 'Articles, analytics and useful university materials.',
        ],
        'article_not_found' => [
            'tg' => 'Мақола ёфт нашуд',
            'ru' => 'Статья не найдена',
            'en' => 'Article not found',
        ],
        'article_not_found_text' => [
            'tg' => 'Мақолаи дархостшуда вуҷуд надорад ё нашр нашудааст.',
            'ru' => 'Запрошенная статья не существует или не опубликована.',
            'en' => 'The requested article does not exist or is not published.',
        ],
        'back_to_articles' => [
            'tg' => 'Ба ҳамаи мақолаҳо',
            'ru' => 'Ко всем статьям',
            'en' => 'Back to articles',
        ],
        'author' => [
            'tg' => 'Муаллиф',
            'ru' => 'Автор',
            'en' => 'Author',
        ],
        'article_content_empty' => [
            'tg' => 'Матни мақола ҳоло илова нашудааст.',
            'ru' => 'Текст статьи пока не добавлен.',
            'en' => 'Article content has not been added yet.',
        ],
                'published_at' => [
            'tg' => 'Санаи нашр',
            'ru' => 'Дата публикации',
            'en' => 'Published at',
        ],
        'views' => [
            'tg' => 'дидан',
            'ru' => 'просмотров',
            'en' => 'views',
        ],
        'news_not_found' => [
            'tg' => 'Хабар ёфт нашуд',
            'ru' => 'Новость не найдена',
            'en' => 'News not found',
        ],
        'news_not_found_text' => [
            'tg' => 'Хабари дархостшуда вуҷуд надорад ё нашр нашудааст.',
            'ru' => 'Запрошенная новость не существует или не опубликована.',
            'en' => 'The requested news item does not exist or is not published.',
        ],
        'back_to_news' => [
            'tg' => 'Ба ҳамаи хабарҳо',
            'ru' => 'Ко всем новостям',
            'en' => 'Back to news',
        ],
        'news_page_description' => [
            'tg' => 'Хабарҳо ва рӯйдодҳои муҳими донишгоҳ.',
            'ru' => 'Новости и важные события университета.',
            'en' => 'News and important university events.',
        ],
        'no_news_content' => [
            'tg' => 'Матни хабар ҳоло илова нашудааст.',
            'ru' => 'Текст новости пока не добавлен.',
            'en' => 'News content has not been added yet.',
        ],
                'home_hero_label' => [
            'tg' => 'Сомонаи расмии донишгоҳ',
            'ru' => 'Официальный сайт института',
            'en' => 'Official university website',
        ],
        'quick_news' => [
            'tg' => 'Хабарҳо',
            'ru' => 'Новости',
            'en' => 'News',
        ],
        'quick_articles' => [
            'tg' => 'Мақолаҳо',
            'ru' => 'Статьи',
            'en' => 'Articles',
        ],
        'quick_announcements' => [
            'tg' => 'Эълонҳо',
            'ru' => 'Объявления',
            'en' => 'Announcements',
        ],
        'quick_specialties' => [
            'tg' => 'Ихтисосҳо',
            'ru' => 'Специальности',
            'en' => 'Specialties',
        ],
        'quick_gallery' => [
            'tg' => 'Галерея',
            'ru' => 'Галерея',
            'en' => 'Gallery',
        ],
        'stats_specialties' => [
            'tg' => 'Ихтисосҳо',
            'ru' => 'Специальностей',
            'en' => 'Specialties',
        ],
        'stats_news' => [
            'tg' => 'Хабарҳо',
            'ru' => 'Новостей',
            'en' => 'News',
        ],
        'stats_articles' => [
            'tg' => 'Мақолаҳо',
            'ru' => 'Статей',
            'en' => 'Articles',
        ],
        'stats_announcements' => [
            'tg' => 'Эълонҳо',
            'ru' => 'Объявлений',
            'en' => 'Announcements',
        ],
        'applicant_section' => [
            'tg' => 'Барои довталабон',
            'ru' => 'Абитуриенту',
            'en' => 'For applicants',
        ],
        'specialties_title' => [
            'tg' => 'Ихтисосҳо',
            'ru' => 'Специальности',
            'en' => 'Specialties',
        ],
        'specialties_description' => [
            'tg' => 'Барномаҳои таълимии донишгоҳ.',
            'ru' => 'Образовательные программы университета.',
            'en' => 'University educational programs.',
        ],
        'latest_news' => [
            'tg' => 'Хабарҳои охирин',
            'ru' => 'Последние новости',
            'en' => 'Latest news',
        ],
        'latest_news_description' => [
            'tg' => 'Рӯйдодҳои муҳими донишгоҳ.',
            'ru' => 'Актуальные события университета.',
            'en' => 'Current university events.',
        ],
        'important_announcements' => [
            'tg' => 'Эълонҳои муҳим',
            'ru' => 'Важные объявления',
            'en' => 'Important announcements',
        ],
        'announcements_description' => [
            'tg' => 'Маълумот барои донишҷӯён, кормандон ва довталабон.',
            'ru' => 'Информация для студентов, сотрудников и абитуриентов.',
            'en' => 'Information for students, staff and applicants.',
        ],
        'latest_articles' => [
            'tg' => 'Мақолаҳои охирин',
            'ru' => 'Последние статьи',
            'en' => 'Latest articles',
        ],
        'articles_description' => [
            'tg' => 'Маводҳои муфид ва нашрияҳои донишгоҳ.',
            'ru' => 'Полезные материалы и публикации университета.',
            'en' => 'Useful materials and university publications.',
        ],
        'read_more' => [
            'tg' => 'Муфассал',
            'ru' => 'Читать далее',
            'en' => 'Read more',
        ],
        'details' => [
            'tg' => 'Муфассал',
            'ru' => 'Подробнее',
            'en' => 'Details',
        ],
        'no_specialties' => [
            'tg' => 'Ихтисосҳо ҳоло илова нашудаанд.',
            'ru' => 'Специальности пока не добавлены.',
            'en' => 'No specialties have been added yet.',
        ],
        'no_news' => [
            'tg' => 'Хабарҳо ҳоло нашр нашудаанд.',
            'ru' => 'Новости пока не опубликованы.',
            'en' => 'No news has been published yet.',
        ],
        'no_announcements' => [
            'tg' => 'Эълонҳо ҳоло нашр нашудаанд.',
            'ru' => 'Объявления пока не опубликованы.',
            'en' => 'No announcements have been published yet.',
        ],
        'no_articles' => [
            'tg' => 'Мақолаҳо ҳоло нашр нашудаанд.',
            'ru' => 'Статьи пока не опубликованы.',
            'en' => 'No articles have been published yet.',
        ],
        'home' => [
            'tg' => 'Асосӣ',
            'ru' => 'Главная',
            'en' => 'Home',
        ],
        'about' => [
            'tg' => 'Дар бораи институт',
            'ru' => 'Об институте',
            'en' => 'About',
        ],
        'news' => [
            'tg' => 'Хабарҳо',
            'ru' => 'Новости',
            'en' => 'News',
        ],
        'articles' => [
            'tg' => 'Мақолаҳо',
            'ru' => 'Статьи',
            'en' => 'Articles',
        ],
        'announcements' => [
            'tg' => 'Эълонҳо',
            'ru' => 'Объявления',
            'en' => 'Announcements',
        ],
        'applicants' => [
            'tg' => 'Довталабон',
            'ru' => 'Абитуриенту',
            'en' => 'Applicants',
        ],
        'specialties' => [
            'tg' => 'Ихтисосҳо',
            'ru' => 'Специальности',
            'en' => 'Specialties',
        ],
        'gallery' => [
            'tg' => 'Галерея',
            'ru' => 'Галерея',
            'en' => 'Gallery',
        ],
        'contacts' => [
            'tg' => 'Тамос',
            'ru' => 'Контакты',
            'en' => 'Contacts',
        ],
        'language' => [
            'tg' => 'Забон',
            'ru' => 'Язык',
            'en' => 'Language',
        ],
        'quick_access' => [
            'tg' => 'Дастрасии зуд',
            'ru' => 'Быстрый доступ',
            'en' => 'Quick access',
        ],
        'official_site' => [
            'tg' => 'Сомонаи расмии институт',
            'ru' => 'Официальный сайт института',
            'en' => 'Official university website',
        ],
        'admission_rules' => [
            'tg' => 'Қоидаҳои қабул',
            'ru' => 'Правила приёма',
            'en' => 'Admission rules',
        ],
        'all_specialties' => [
            'tg' => 'Ҳамаи ихтисосҳо',
            'ru' => 'Все специальности',
            'en' => 'All specialties',
        ],
        'all_news' => [
            'tg' => 'Ҳамаи хабарҳо',
            'ru' => 'Все новости',
            'en' => 'All news',
        ],
        'all_articles' => [
            'tg' => 'Ҳамаи мақолаҳо',
            'ru' => 'Все статьи',
            'en' => 'All articles',
        ],
        'all_announcements' => [
            'tg' => 'Ҳамаи эълонҳо',
            'ru' => 'Все объявления',
            'en' => 'All announcements',
                    'specialty' => [
            'tg' => 'Ихтисос',
            'ru' => 'Специальность',
            'en' => 'Specialty',
        ],
        'specialty_description_title' => [
            'tg' => 'Тавсифи ихтисос',
            'ru' => 'Описание специальности',
            'en' => 'Specialty description',
        ],
        'specialty_detail_description' => [
            'tg' => 'Маълумоти муфассал дар бораи барномаи таълимӣ.',
            'ru' => 'Подробная информация об образовательной программе.',
            'en' => 'Detailed information about the educational program.',
        ],
        'main_information' => [
            'tg' => 'Маълумоти асосӣ',
            'ru' => 'Основная информация',
            'en' => 'Main information',
        ],
        'code' => [
            'tg' => 'Код',
            'ru' => 'Код',
            'en' => 'Code',
        ],
        'level' => [
            'tg' => 'Зина',
            'ru' => 'Уровень',
            'en' => 'Level',
        ],
        'study_form_label' => [
            'tg' => 'Шакли таҳсил',
            'ru' => 'Форма обучения',
            'en' => 'Study form',
        ],
        'duration_label' => [
            'tg' => 'Муҳлати таҳсил',
            'ru' => 'Срок обучения',
            'en' => 'Duration',
        ],
        'specialty_not_found' => [
            'tg' => 'Ихтисос ёфт нашуд',
            'ru' => 'Специальность не найдена',
            'en' => 'Specialty not found',
        ],
        'specialty_not_found_text' => [
            'tg' => 'Ихтисоси дархостшуда вуҷуд надорад ё ғайрифаъол аст.',
            'ru' => 'Запрошенная специальность не существует или отключена.',
            'en' => 'The requested specialty does not exist or is disabled.',
        ],
        'no_specialty_description' => [
            'tg' => 'Тавсифи ихтисос ҳоло илова нашудааст.',
            'ru' => 'Описание специальности пока не добавлено.',
            'en' => 'Specialty description has not been added yet.',
        'gallery_page_description' => [
            'tg' => 'Аксҳо ва лаҳзаҳои муҳими ҳаёти донишгоҳ.',
            'ru' => 'Фотографии и важные моменты из жизни университета.',
            'en' => 'Photos and important moments from university life.',
        ],
        'documents_page_description' => [
            'tg' => 'Ҳуҷҷатҳои расмӣ, файлҳо ва маводҳои зарурӣ.',
            'ru' => 'Официальные документы, файлы и необходимые материалы.',
            'en' => 'Official documents, files and required materials.',
        ],
        'category' => [
            'tg' => 'Категория',
            'ru' => 'Категория',
            'en' => 'Category',
        ],
        'no_category' => [
            'tg' => 'Бе категория',
            'ru' => 'Без категории',
            'en' => 'No category',
        ],
        'file' => [
            'tg' => 'Файл',
            'ru' => 'Файл',
            'en' => 'File',
        ],
        'file_size' => [
            'tg' => 'Андозаи файл',
            'ru' => 'Размер файла',
            'en' => 'File size',
        ],
        'published' => [
            'tg' => 'Нашр шудааст',
            'ru' => 'Опубликовано',
            'en' => 'Published',
        ],
        'download' => [
            'tg' => 'Боргирӣ',
            'ru' => 'Скачать',
            'en' => 'Download',
        ],
        'not_specified' => [
            'tg' => 'Нишон дода нашудааст',
            'ru' => 'Не указано',
            'en' => 'Not specified',
        ],
        'no_documents' => [
            'tg' => 'Ҳуҷҷатҳо ҳоло илова нашудаанд.',
            'ru' => 'Документы пока не добавлены.',
            'en' => 'No documents have been added yet.',
        ],
            ],
        ],
    ];

    return $translations[$key][$lang] ?? $translations[$key]['ru'] ?? $key;
}

setLanguageCookie();
