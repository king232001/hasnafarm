<?php
function get_payment_methods(): array
{
    return [
        'cash' => 'Cash',
        'mobile_money' => 'Mobile money',
        'agency' => 'Agence',
    ];
}

function is_valid_payment_method(string $paymentMethod): bool
{
    return array_key_exists($paymentMethod, get_payment_methods());
}

function find_service_price(array $services, string $serviceName): float
{
    foreach ($services as $service) {
        if (($service['name'] ?? '') === $serviceName) {
            return (float) ($service['price'] ?? 0);
        }
    }

    return 0.0;
}

function calculate_cash_amount(array $services, string $serviceName, int $persons): float
{
    return find_service_price($services, $serviceName) * $persons;
}

function create_cash_register_entry(
    PDO $pdo,
    int $reservationId,
    float $amount,
    string $paymentMethod,
    string $receivedBy
): int {
    $statement = $pdo->prepare(
        'INSERT INTO cash_register (reservation_id, amount, payment_method, received_by, status)
         VALUES (:reservation_id, :amount, :payment_method, :received_by, :status)'
    );

    $statement->execute([
        'reservation_id' => $reservationId,
        'amount' => $amount,
        'payment_method' => $paymentMethod,
        'received_by' => $receivedBy,
        'status' => 'pending',
    ]);

    return (int) $pdo->lastInsertId();
}

function get_recent_cash_entries(PDO $pdo): array
{
    $statement = $pdo->query(
        'SELECT
            cr.id,
            cr.reservation_id,
            cr.amount,
            cr.payment_method,
            cr.received_by,
            cr.validated_by,
            cr.status AS payment_status,
            cr.validated_at,
            cr.created_at,
            r.reservation_code,
            r.user_name,
            r.phone,
            r.service,
            r.date_visit,
            r.persons,
            r.status AS reservation_status
         FROM cash_register cr
         INNER JOIN reservations r ON r.id = cr.reservation_id
         ORDER BY cr.created_at DESC, cr.id DESC
         LIMIT 50'
    );

    return $statement->fetchAll();
}

function validate_cash_entry(PDO $pdo, int $cashRegisterId, string $validatedBy): bool
{
    $statement = $pdo->prepare(
        'UPDATE cash_register
         SET status = :status, validated_by = :validated_by, validated_at = NOW()
         WHERE id = :id AND status = :current_status'
    );

    $statement->execute([
        'status' => 'validated',
        'validated_by' => $validatedBy,
        'id' => $cashRegisterId,
        'current_status' => 'pending',
    ]);

    return $statement->rowCount() === 1;
}
