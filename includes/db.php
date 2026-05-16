<?php
/**
 * DB 연결 — 비밀번호는 db.local.php에 두는 것을 권장 (db.local.example.php 참고)
 */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db_host = '127.0.0.1';
$db_name = 'epitec_auth';
$db_user = 'root';
$db_pass = '';
$db_charset = 'utf8mb4';

if (is_file(__DIR__ . '/db.local.php')) {
    require_once __DIR__ . '/db.local.php';
}

$envMap = [
    'DB_HOST' => 'db_host',
    'DB_NAME' => 'db_name',
    'DB_USER' => 'db_user',
    'DB_PASSWORD' => 'db_pass',
    'DB_CHARSET' => 'db_charset',
];

foreach ($envMap as $envName => $varName) {
    $value = getenv($envName);
    if ($value !== false && $value !== '') {
        $$varName = $value;
    }
}

try {
    $mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $mysqli->set_charset($db_charset);
} catch (mysqli_sql_exception $e) {
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
    }
    http_response_code(503);
    echo json_encode([
        'ok' => false,
        'message' => '데이터베이스 연결에 실패했습니다. MySQL이 켜져 있는지, includes/db.local.php(또는 이 파일 상단)의 계정·비밀번호를 확인하세요.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
