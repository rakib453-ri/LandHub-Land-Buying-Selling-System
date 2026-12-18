<?php
require_once __DIR__ . '/common.php';
require_once __DIR__ . '/../model/customer_model.php';
header('Content-Type: application/json; charset=utf-8');
$db = openDatabase();
$user = getAccount($db, (int)($_SESSION['user_id'] ?? 0));
if (!$user || $user['role'] !== 'customer' || $user['status'] !== 'active') {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied.']);
} else {
    $search = is_string($_GET['q'] ?? null) ? substr(trim($_GET['q']), 0, 150) : '';
    echo json_encode(browseLands($db, (int)$user['id'], $search), JSON_INVALID_UTF8_SUBSTITUTE);
}
$db->close();
