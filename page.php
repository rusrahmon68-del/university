<?php
// ROOT_PAGE_COMPAT_REDIRECT_V1

declare(strict_types=1);

$queryString = (string)($_SERVER['QUERY_STRING'] ?? '');
// ponytail: relative redirect resolves against /page.php → /pages/page.php on any base (no config needed)
$target = 'pages/page.php';

if ($queryString !== '') {
    $target .= '?' . $queryString;
}

header('Location: ' . $target, true, 302);
exit;