<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

$input = json_decode(file_get_contents("php://input"), true);
if (!$input || !isset($input['password'])) {
    http_response_code(400);
    echo json_encode(['error'=>'invalid_request']);
    exit;
}

$pw = $input['password'];

if (password_verify($pw, $ADMIN_PASSWORD_HASH)) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    echo json_encode(['status'=>'ok', 'csrf'=>$_SESSION['csrf_token']]);
} else {
    http_response_code(401);
    echo json_encode(['error'=>'unauthorized']);
}
?>