<?php

declare(strict_types=1);

function getSiteSettings(PDO $pdo): array
{
    static $settings = null;

    if ($settings !== null) {
        return $settings;
    }

    try {
        $stmt = $pdo->query("
            SELECT *
            FROM settings
            WHERE id = 1
            LIMIT 1
        ");

        $settings = $stmt->fetch() ?: [];
    } catch (Throwable $e) {
        $settings = [];
    }

    return $settings;
}