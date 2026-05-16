<?php
declare(strict_types=1);

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.html');
    exit;
}

$username = isset($_POST['username']) ? trim((string)$_POST['username']) : '';
$password = isset($_POST['password']) ? (string)$_POST['password'] : '';

if ($username === '' || $password === '') {
    header('Location: register.html?err=validation');
    exit;
}

if (strlen($username) < 3 || strlen($username) > 50 || strlen($password) < 4) {
    header('Location: register.html?err=validation');
    exit;
}

require_once __DIR__ . '/includes/db.php';

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $mysqli->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
$stmt->bind_param('ss', $username, $hash);

try {
    $stmt->execute();
} catch (mysqli_sql_exception $e) {
    $stmt->close();
    $mysqli->close();
    if ($e->getCode() === 1062) {
        header('Location: register.html?err=dup');
        exit;
    }
    header('Location: register.html?err=validation');
    exit;
}

$stmt->close();
$mysqli->close();

header('Location: register.html?ok=1');
exit;
