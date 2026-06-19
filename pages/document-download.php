<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    http_response_code(404);
    echo 'Документ не найден.';
    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM documents
    WHERE id = :id
      AND status = 'published'
      AND (published_at IS NULL OR published_at <= NOW())
    LIMIT 1
");

$stmt->execute(['id' => $id]);
$document = $stmt->fetch();

if (!$document || empty($document['file_path'])) {
    http_response_code(404);
    echo 'Документ не найден.';
    exit;
}

$filePath = __DIR__ . '/../assets/uploads/documents/' . $document['file_path'];

if (!is_file($filePath)) {
    http_response_code(404);
    echo 'Файл не найден на сервере.';
    exit;
}

$pdo->prepare("UPDATE documents SET downloads_count = downloads_count + 1 WHERE id = :id")
    ->execute(['id' => $id]);

$downloadName = $document['original_file_name'] ?: $document['file_path'];

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($downloadName) . '"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: private');
header('Pragma: public');

readfile($filePath);
exit;