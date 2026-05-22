<?php
function normalize_date_filter(?string $value): ?string
{
    if (!$value) {
        return null;
    }

    $date = DateTime::createFromFormat('Y-m-d', $value);
    if (!$date || $date->format('Y-m-d') !== $value) {
        return null;
    }

    return $value;
}

function get_dashboard_filters(): array
{
    $dateFrom = normalize_date_filter($_GET['date_from'] ?? null);
    $dateTo = normalize_date_filter($_GET['date_to'] ?? null);

    if ($dateFrom && $dateTo && $dateFrom > $dateTo) {
        [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
    }

    return [
        'date_from' => $dateFrom,
        'date_to' => $dateTo,
    ];
}

function build_date_where(array $filters, string $column, array &$params): string
{
    $conditions = [];

    if ($filters['date_from']) {
        $conditions[] = "$column >= :date_from";
        $params['date_from'] = $filters['date_from'];
    }

    if ($filters['date_to']) {
        $conditions[] = "$column <= :date_to";
        $params['date_to'] = $filters['date_to'];
    }

    return $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
}

function get_dashboard_metrics(PDO $pdo, array $filters): array
{
    $reservationParams = [];
    $reservationWhere = build_date_where($filters, 'date_visit', $reservationParams);

    $reservationStatement = $pdo->prepare(
        "SELECT
            COUNT(*) AS reservations_total,
            SUM(status = 'pending') AS reservations_pending,
            SUM(status = 'in_discussion') AS reservations_in_discussion,
            SUM(status = 'confirmed') AS reservations_confirmed,
            SUM(status = 'cancelled') AS reservations_cancelled,
            COALESCE(SUM(persons), 0) AS persons_total
         FROM reservations
         $reservationWhere"
    );
    $reservationStatement->execute($reservationParams);
    $reservationMetrics = $reservationStatement->fetch() ?: [];

    $cashParams = [];
    $cashWhere = build_date_where($filters, 'DATE(cr.created_at)', $cashParams);
    $cashStatement = $pdo->prepare(
        "SELECT
            COUNT(*) AS payments_total,
            COALESCE(SUM(cr.amount), 0) AS revenue_total,
            COALESCE(SUM(CASE WHEN cr.status = 'validated' THEN cr.amount ELSE 0 END), 0) AS revenue_validated,
            COALESCE(SUM(CASE WHEN cr.status = 'pending' THEN cr.amount ELSE 0 END), 0) AS revenue_pending,
            COALESCE(SUM(CASE WHEN DATE(cr.created_at) = CURDATE() THEN cr.amount ELSE 0 END), 0) AS cash_today
         FROM cash_register cr
         $cashWhere"
    );
    $cashStatement->execute($cashParams);
    $cashMetrics = $cashStatement->fetch() ?: [];

    return array_merge($reservationMetrics, $cashMetrics);
}

function get_payment_status_counts(PDO $pdo, array $filters): array
{
    $params = [];
    $where = build_date_where($filters, 'DATE(created_at)', $params);
    $statement = $pdo->prepare(
        "SELECT status, COUNT(*) AS count_status, COALESCE(SUM(amount), 0) AS amount_status
         FROM cash_register
         $where
         GROUP BY status
         ORDER BY status ASC"
    );
    $statement->execute($params);

    return $statement->fetchAll();
}

function get_filtered_reservations(PDO $pdo, array $filters): array
{
    $params = [];
    $where = build_date_where($filters, 'r.date_visit', $params);
    $statement = $pdo->prepare(
        "SELECT
            r.id,
            r.user_name,
            r.phone,
            r.service,
            r.option_name,
            r.notes,
            r.date_visit,
            r.date_end,
            r.persons,
            r.status AS reservation_status,
            r.created_at,
            cr.id AS cash_id,
            cr.amount,
            cr.payment_method,
            cr.status AS payment_status
         FROM reservations r
         LEFT JOIN cash_register cr ON cr.reservation_id = r.id
         $where
         ORDER BY r.date_visit DESC, r.id DESC
         LIMIT 100"
    );
    $statement->execute($params);

    return $statement->fetchAll();
}



