<?php
function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function current_user(): ?array
{
    start_secure_session();
    return $_SESSION['auth_user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function has_role(array $roles): bool
{
    $user = current_user();
    return $user && in_array($user['role'], $roles, true);
}

function require_login(): void
{
    if (!is_logged_in()) {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $loginPath = str_contains($scriptName, '/process/') ? '../admin/login.php' : 'login.php';
        header('Location: ' . $loginPath);
        exit;
    }
}

function require_role(array $roles): void
{
    require_login();

    if (!has_role($roles)) {
        http_response_code(403);
        echo 'Accès refusé.';
        exit;
    }
}

function login_user(PDO $pdo, string $phone, string $password): bool
{
    $statement = $pdo->prepare('SELECT id, name, phone, password, role FROM users WHERE phone = :phone LIMIT 1');
    $statement->execute(['phone' => $phone]);
    $user = $statement->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    start_secure_session();
    session_regenerate_id(true);
    $_SESSION['auth_user'] = [
        'id' => (int) $user['id'],
        'name' => $user['name'],
        'phone' => $user['phone'],
        'role' => $user['role'],
    ];

    return true;
}

function logout_user(): void
{
    start_secure_session();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', $params['secure'] ?? false, $params['httponly'] ?? true);
    }

    session_destroy();
}

function csrf_token(): string
{
    start_secure_session();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf_token(?string $token): bool
{
    start_secure_session();
    return is_string($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
}
