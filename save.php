<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['error'=>'not_logged_in']);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);
if (!$input || !isset($input['data']) || !isset($input['csrf'])) {
    http_response_code(400);
    echo json_encode(['error'=>'invalid_request']);
    exit;
}

if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $input['csrf'])) {
    http_response_code(403);
    echo json_encode(['error'=>'invalid_csrf']);
    exit;
}

$allowed_keys = ['projectName','projectLocation','projectDescription','companyName','companyLogo','whatsappNumber','unit1Price','unit2Price','unit1Image','unit2Image','gallery'];
$data = $input['data'];
$clean = [];
foreach ($allowed_keys as $k) {
    if (isset($data[$k])) {
        $clean[$k] = trim($data[$k]);
    }
}

// simple JSON save
$json = json_encode($clean, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
if (file_put_contents($DATA_FILE, $json) === false) {
    http_response_code(500);
    echo json_encode(['error'=>'write_failed']);
} else {
    echo json_encode(['status'=>'saved']);
}
?>