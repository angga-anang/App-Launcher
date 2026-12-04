<?php
/**
 * Autentikasi admin berbasis session (pengganti express-session)
 */
require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function isAdmin(): bool {
    return !empty($_SESSION['is_admin']);
}

function requireAdmin(): void {
    if (!isAdmin()) {
        redirect('/admin');
    }
}

function attemptLogin(string $username, string $password): bool {
    $stmt = db()->prepare('SELECT * FROM admin_users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['is_admin']  = true;
        $_SESSION['admin_id']  = $user['id'];
        $_SESSION['username']  = $user['username'];
        session_regenerate_id(true);
        return true;
    }
    return false;
}

function hasAnyAdminAccount(): bool {
    $count = db()->query('SELECT COUNT(*) c FROM admin_users')->fetch()['c'];
    return $count > 0;
}
