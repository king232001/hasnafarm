<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../modules/auth.php';
require_once __DIR__ . '/../modules/logs.php';

require_role(['admin', 'manager']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin/dashboard.php');
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    echo 'Jeton CSRF invalide.';
    exit;
}

$reservationId = filter_var($_POST['reservation_id'] ?? null, FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';
$agreedAmount = filter_var($_POST['agreed_amount'] ?? 0, FILTER_VALIDATE_FLOAT);
$allowedStatuses = ['in_discussion', 'confirmed', 'cancelled'];
$returnTo = ($_POST['return_to'] ?? '') === 'reservations' ? 'reservations' : 'dashboard';
$redirectBase = $returnTo === 'reservations' ? '../admin/reservations.php' : '../admin/dashboard.php';

if (!$reservationId || !in_array($status, $allowedStatuses, true) || $agreedAmount === false || $agreedAmount < 0) {
    header('Location: ' . $redirectBase . '?reservation_error=invalid');
    exit;
}

try {
    $pdo = get_database_connection();

    $statement = $pdo->prepare('SELECT id, reservation_code, service, option_name, date_visit, date_end, status FROM reservations WHERE id = :id LIMIT 1');
    $statement->execute(['id' => $reservationId]);
    $reservation = $statement->fetch();

    if (!$reservation) {
        header('Location: ' . $redirectBase . '?reservation_error=not_found');
        exit;
    }

    if ($status === 'confirmed') {
        if ($reservation['service'] === 'Hébergement (bungalows)' && !empty($reservation['date_end'])) {
            $conflictStatement = $pdo->prepare(
                "SELECT reservation_code
                 FROM reservations
                 WHERE id <> :id
                   AND service = :service
                   AND COALESCE(option_name, '') = COALESCE(:option_name, '')
                   AND status = 'confirmed'
                   AND date_visit < :date_end
                   AND COALESCE(date_end, DATE_ADD(date_visit, INTERVAL 1 DAY)) > :date_visit
                 LIMIT 1"
            );
            $conflictStatement->execute([
                'id' => $reservationId,
                'service' => $reservation['service'],
                'option_name' => $reservation['option_name'],
                'date_visit' => $reservation['date_visit'],
                'date_end' => $reservation['date_end'],
            ]);
        } else {
            $conflictStatement = $pdo->prepare(
                "SELECT reservation_code
                 FROM reservations
                 WHERE id <> :id
                   AND service = :service
                   AND COALESCE(option_name, '') = COALESCE(:option_name, '')
                   AND date_visit = :date_visit
                   AND status = 'confirmed'
                 LIMIT 1"
            );
            $conflictStatement->execute([
                'id' => $reservationId,
                'service' => $reservation['service'],
                'option_name' => $reservation['option_name'],
                'date_visit' => $reservation['date_visit'],
            ]);
        }
        $conflict = $conflictStatement->fetch();

        if ($conflict) {
            header('Location: ' . $redirectBase . '?reservation_error=conflict&code=' . urlencode($conflict['reservation_code'] ?? ''));
            exit;
        }
    }

    $update = $pdo->prepare('UPDATE reservations SET status = :status WHERE id = :id');
    $update->execute([
        'status' => $status,
        'id' => $reservationId,
    ]);

    if ($status === 'confirmed') {
        $amountUpdate = $pdo->prepare('UPDATE cash_register SET amount = :amount WHERE reservation_id = :reservation_id AND status = :payment_status');
        $amountUpdate->execute([
            'amount' => (float) $agreedAmount,
            'reservation_id' => $reservationId,
            'payment_status' => 'pending',
        ]);

        if ($amountUpdate->rowCount() === 0) {
            $cashInsert = $pdo->prepare(
                'INSERT INTO cash_register (reservation_id, amount, payment_method, received_by, status)
                 VALUES (:reservation_id, :amount, :payment_method, :received_by, :status)'
            );
            $cashInsert->execute([
                'reservation_id' => $reservationId,
                'amount' => (float) $agreedAmount,
                'payment_method' => 'cash',
                'received_by' => 'payment_on_arrival',
                'status' => 'pending',
            ]);
        }
    }

    $amountLog = $status === 'confirmed' ? ' Montant convenu : ' . number_format((float) $agreedAmount, 2, '.', '') . '.' : '';
    write_log($pdo, 'reservation_status_updated', current_log_user(), 'Réservation ' . ($reservation['reservation_code'] ?? $reservationId) . ' passée en ' . $status . '.' . $amountLog);

    header('Location: ' . $redirectBase . '?reservation_updated=' . urlencode($status));
    exit;
} catch (Throwable $exception) {
    header('Location: ' . $redirectBase . '?reservation_error=server');
    exit;
}
