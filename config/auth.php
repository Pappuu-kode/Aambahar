<?php

if (session_status() === PHP_SESSION_NONE) {
    session_name('aambahar_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        throw new RuntimeException('Invalid CSRF token.');
    }
}

function requireAuth(): array {
    if (empty($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }

    return $_SESSION['user'];
}

function requireAdmin(): array {
    $user = requireAuth();
    if (($user['role'] ?? 'customer') !== 'admin') {
        header('Location: /index.php');
        exit;
    }

    return $user;
}

function isLoggedIn(): bool {
    return !empty($_SESSION['user']);
}

function logoutUser(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
