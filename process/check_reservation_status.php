<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');

function clean_value(?string $value): string
{
    return trim((string) $value);
}

function normalize_phone(string $phone): string
{
    return preg_replace('/\D+/', '', $phone);
}

function status_payload(string $status): array
{
    return match ($status) {
        'in_discussion' => [
            'label' => 'En discussion avec l’équipe',
            'message' => 'Votre demande est bien reçue. L’équipe échange avec vous sur WhatsApp avant validation définitive.',
        ],
        'confirmed' => [
            'label' => 'Réservation confirmée',
            'message' => 'HASNA FARM a confirmé votre réservation. Présentez votre code à l’arrivée. Paiement sur place selon accord.',
        ],
        'cancelled' => [
            'label' => 'Réservation annulée',
            'message' => 'Cette demande n’a pas été confirmée. Contactez HASNA FARM si vous souhaitez refaire une demande.',
        ],
        default => [
            'label' => 'En attente de confirmation',
            'message' => 'Demande envoyée. Vous allez discuter sur WhatsApp ; la réservation sera validée uniquement après confirmation de l’équipe.',
        ],
    };
}

$code = clean_value($_GET['code'] ?? '');
$phone = clean_value($_GET['phone'] ?? '');

if ($code === '' || $phone === '') {
    http_response_code(400);
    echo json_encode([
        'found' => false,
        'error' => 'Code et téléphone obligatoires.',
    ]);
    exit;
}

try {
    $pdo = get_database_connection();
    $statement = $pdo->prepare(
        'SELECT reservation_code, user_name, phone, service, option_name, date_visit, date_end, persons, status
         FROM reservations
         WHERE reservation_code = :code
         LIMIT 1'
    );
    $statement->execute(['code' => $code]);
    $reservation = $statement->fetch();

    if (!$reservation || normalize_phone($reservation['phone']) !== normalize_phone($phone)) {
        http_response_code(404);
        echo json_encode([
            'found' => false,
            'error' => 'Réservation introuvable.',
        ]);
        exit;
    }

    $status = status_payload($reservation['status']);

    echo json_encode([
        'found' => true,
        'code' => $reservation['reservation_code'],
        'status' => $reservation['status'],
        'status_label' => $status['label'],
        'message' => $status['message'],
        'service' => $reservation['service'],
        'option_name' => $reservation['option_name'],
        'date_visit' => $reservation['date_visit'],
        'date_end' => $reservation['date_end'],
        'persons' => (int) $reservation['persons'],
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $exception) {
    http_response_code(500);
    echo json_encode([
        'found' => false,
        'error' => 'Impossible de vérifier le statut.',
    ], JSON_UNESCAPED_UNICODE);
}
