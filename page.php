<?php
// ROOT_PAGE_COMPAT_REDIRECT_V1

declare(strict_types=1);

$queryString = (string)($_SERVER['QUERY_STRING'] ?? '');
$target = '/web/pages/page.php';

if ($queryString !== '') {
    $target .= '?' . $queryString;
}

header('Location: ' . $target, true, 302);
exit;