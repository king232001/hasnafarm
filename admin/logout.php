<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../modules/auth.php';
require_once __DIR__ . '/../modules/logs.php';

try {
    $pdo = get_database_connection();
    write_log($pdo, 'logout', current_log_user(), 'Déconnexion admin.');
} catch (Throwable $exception) {
    // Logout must still work even if logging fails.
}

logout_user();
header('Location: login.php');
exit;
