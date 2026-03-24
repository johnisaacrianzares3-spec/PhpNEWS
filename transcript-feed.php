<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/content-data.php';

header('Content-Type: application/json; charset=utf-8');

$id = (string) ($_GET['id'] ?? '');
$transcript = $id !== '' ? urbanpulse_get_transcript($id) : null;

if (!$transcript) {
    http_response_code(404);
    echo json_encode([
        'error' => 'Transcript not found.',
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode($transcript, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
