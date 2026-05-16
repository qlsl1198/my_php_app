<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function auth_logged_in(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['username']);
}

function auth_require_login(string $redirectTo = 'login.html'): void
{
    if (!auth_logged_in()) {
        header('Location: ' . $redirectTo);
        exit;
    }
}
