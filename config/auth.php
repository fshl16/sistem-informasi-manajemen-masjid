
<?php

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);

    session_start();
}

function getBaseUrl(): string
{
    $scriptPath = str_replace(
        '\\',
        '/',
        $_SERVER['SCRIPT_NAME'] ?? ''
    );

    $adminPosition = strpos($scriptPath, '/admin/');

    if ($adminPosition !== false) {
        return substr($scriptPath, 0, $adminPosition);
    }

    return '';
}
function requireLogin(): void
{
    if (!isset($_SESSION['user'])) {
        $baseUrl = getBaseUrl();

        header('Location: ' . $baseUrl . '/admin/auth/login.php');
        exit;
    }
}

function requireRole(array $roles): void
{
    requireLogin();

    $userRole = $_SESSION['user']['role'] ?? '';

    if (!in_array($userRole, $roles, true)) {
        http_response_code(403);
        exit('Akses ditolak. Anda tidak memiliki izin.');
    }
}
