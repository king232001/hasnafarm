<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../modules/cash_register.php';
require_once __DIR__ . '/../modules/auth.php';
require_once __DIR__ . '/../modules/logs.php';

require_role(['admin', 'cashier']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/caisse.php');
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    header('Location: ../admin/caisse.php?success=unchanged');
    exit;
}

$cashRegisterId = filter_var($_POST['cash_register_id'] ?? null, FILTER_VALIDATE_INT);

if ($cashRegisterId === false || $cashRegisterId < 1) {
    header('Location: ../admin/caisse.php?success=unchanged');
    exit;
}

try {
    $pdo = get_database_connection();
    $validated = validate_cash_entry($pdo, $cashRegisterId, current_user()['name']);

    if ($validated) {
        write_log($pdo, 'cash_validated', current_log_user(), 'Validation paiement caisse ID ' . $cashRegisterId . '.');
    } else {
        write_log($pdo, 'cash_validation_unchanged', current_log_user(), 'Validation refusée ou déjà faite pour caisse ID ' . $cashRegisterId . '.');
    }

    header('Location: ../admin/caisse.php?success=' . ($validated ? 'validated' : 'unchanged'));
    exit;
} catch (Throwable $exception) {
    header('Location: ../admin/caisse.php?success=unchanged');
    exit;
}
