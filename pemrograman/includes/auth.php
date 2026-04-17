<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/app.php';

function is_logged_in(): bool
{
    return isset($_SESSION['admin_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

function login_admin(array $admin): void
{
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_name'] = $admin['full_name'];
    $_SESSION['username'] = $admin['username'];
    $_SESSION['admin_role'] = $admin['role'] ?? 'admin';
}

function current_admin_role(): string
{
    return $_SESSION['admin_role'] ?? 'admin';
}

function is_super_admin(): bool
{
    return current_admin_role() === 'super_admin';
}

function require_super_admin(): void
{
    require_login();

    if (!is_super_admin()) {
        $_SESSION['flash'] = [
            'type' => 'danger',
            'message' => 'Akses ditolak. Fitur ini hanya untuk super admin.',
        ];
        header('Location: ' . BASE_URL . '/admin/dashboard.php');
        exit;
    }
}

function admin_role_label(?string $role = null): string
{
    return ($role ?? current_admin_role()) === 'super_admin' ? 'Super Admin' : 'Admin';
}

function logout_admin(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
