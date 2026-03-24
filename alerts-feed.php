<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/content-data.php';

header('Content-Type: application/json; charset=utf-8');

$page = strtolower((string) ($_GET['page'] ?? 'home'));
$page = preg_replace('/[^a-z]/', '', $page) ?: 'home';

echo json_encode(
    [
        'page' => $page,
        'generated_at' => date(DATE_ATOM),
        'alerts' => urbanpulse_filter_alerts_for_page($page),
    ],
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
