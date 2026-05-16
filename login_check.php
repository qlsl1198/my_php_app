<?php
declare(strict_types=1);

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
$password = isset($_POST['password']) ? (string)$_POST['password'] : '';

if ($username === '' || $password === '') {
    header('Location: login.html?err=1');
    exit;
}

require_once __DIR__ . '/includes/db.php';

$stmt = $mysqli->prepare('SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1');
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
$mysqli->close();

if (!$row || !password_verify($password, $row['password_hash'])) {
    header('Location: login.html?err=1');
    exit;
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int)$row['id'];
$_SESSION['username'] = $row['username'];

// 로그인 성공 시 관리자 페이지로 이동 (과제 예시 URL: http://127.0.0.1/admin_users.php — DocumentRoot가 이 프로젝트 폴더일 때)
// 브라우저가 현재 스크립트와 같은 디렉터리의 admin_users.php로 이동합니다.
header('Location: admin_users.php');
exit;
