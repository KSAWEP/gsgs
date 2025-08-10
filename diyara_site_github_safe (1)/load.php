<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'config.php';

if (!file_exists($DATA_FILE)) {
    $default = [
        'projectName'=>'ديارا المروج',
        'projectLocation'=>'الرياض - المروج',
        'projectDescription'=>'وصف المشروع هنا...',
        'companyName'=>'داعم خدمات التسويق العقارية',
        'companyLogo'=>'',
        'whatsappNumber'=>'966537368030',
        'unit1Price'=>'3,700,000',
        'unit2Price'=>'3,700,000',
        'unit1Image'=>'',
        'unit2Image'=>'',
        'gallery'=>[]
    ];
    echo json_encode($default, JSON_UNESCAPED_UNICODE);
    exit;
}

$data = file_get_contents($DATA_FILE);
// ensure valid json
$json = json_decode($data, true);
if ($json === null) {
    http_response_code(500);
    echo json_encode(['error'=>'corrupt_data']);
    exit;
}
echo json_encode($json, JSON_UNESCAPED_UNICODE);
?>