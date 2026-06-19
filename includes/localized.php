<?php
// LOCALIZED_CONTENT_HELPERS_V1

declare(strict_types=1);

require_once __DIR__ . '/language.php';

function localizedValue(array $row, string $baseField, string $fallback = ''): string
{
    $lang = currentLanguage();

    $localizedField = $baseField . '_' . $lang;

    if (isset($row[$localizedField]) && trim((string)$row[$localizedField]) !== '') {
        return trim((string)$row[$localizedField]);
    }

    if (isset($row[$baseField]) && trim((string)$row[$baseField]) !== '') {
        return trim((string)$row[$baseField]);
    }

    if ($lang !== 'ru') {
        $ruField = $baseField . '_ru';

        if (isset($row[$ruField]) && trim((string)$row[$ruField]) !== '') {
            return trim((string)$row[$ruField]);
        }
    }

    if (isset($row[$baseField . '_tg']) && trim((string)$row[$baseField . '_tg']) !== '') {
        return trim((string)$row[$baseField . '_tg']);
    }

    if (isset($row[$baseField . '_en']) && trim((string)$row[$baseField . '_en']) !== '') {
        return trim((string)$row[$baseField . '_en']);
    }

    return $fallback;
}

function localizedExcerpt(array $row, string $baseField, int $limit = 180): string
{
    $value = strip_tags(localizedValue($row, $baseField));

    if (mb_strlen($value) <= $limit) {
        return $value;
    }

    return mb_substr($value, 0, $limit) . '...';
}