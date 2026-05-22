<?php
session_start();

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../modules/services.php';
require_once __DIR__ . '/../modules/cash_register.php';
require_once __DIR__ . '/../modules/logs.php';

function clean_input(string $value): string
{
    return trim($value);
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function generate_reservation_code(int $reservationId): string
{
    return 'HF-' . date('Ymd') . '-' . str_pad((string) $reservationId, 6, '0', STR_PAD_LEFT);
}

function whatsapp_url(array $reservation): string
{
    $lines = [
        'Bonjour HASNA FARM, je viens de faire une demande de réservation.',
        'Code : ' . $reservation['code'],
        'Nom : ' . $reservation['user_name'],
        'Téléphone : ' . $reservation['phone'],
        'Service : ' . $reservation['service'],
        'Option : ' . ($reservation['option_name'] ?: 'À confirmer'),
        'Date : ' . $reservation['date_visit'],
        'Départ : ' . ($reservation['date_end'] ?: 'Non concerné'),
        'Personnes : ' . $reservation['persons'],
    ];

    if ($reservation['notes']) {
        $lines[] = 'Message : ' . $reservation['notes'];
    }

    $lines[] = 'Merci de confirmer ma réservation.';

    return 'https://wa.me/' . ADMIN_WHATSAPP_NUMBER . '?text=' . rawurlencode(implode("\n", $lines));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php#services');
    exit;
}

$pdo = null;
$connectionError = null;

try {
    $pdo = get_database_connection();
} catch (Throwable $exception) {
    $connectionError = 'Le formulaire est temporairement indisponible. Merci de contacter HASNA FARM directement.';
}

$services = get_services($pdo);
$allowedServices = ['Événements privés', 'Hébergement (bungalows)'];

$userName = clean_input($_POST['user_name'] ?? '');
$phone = clean_input($_POST['phone'] ?? '');
$service = clean_input($_POST['service'] ?? '');
$optionName = clean_input($_POST['option_name'] ?? '');
$dateVisit = clean_input($_POST['date_visit'] ?? '');
$dateEnd = clean_input($_POST['date_end'] ?? '');
$notes = clean_input($_POST['notes'] ?? '');
$persons = filter_var($_POST['persons'] ?? null, FILTER_VALIDATE_INT);

$errors = [];

if ($connectionError) {
    $errors[] = $connectionError;
}

if (mb_strlen($userName) < 2 || mb_strlen($userName) > 120) {
    $errors[] = 'Indiquez votre nom complet.';
}

if (!preg_match('/^[0-9+ ]{7,30}$/', $phone)) {
    $errors[] = 'Indiquez un numéro WhatsApp valide.';
}

if (!in_array($service, $allowedServices, true)) {
    $errors[] = 'Le service choisi est invalide.';
}

if (mb_strlen($optionName) > 160) {
    $errors[] = 'L’option choisie est trop longue.';
}

$dateObject = DateTime::createFromFormat('Y-m-d', $dateVisit);
$today = new DateTime('today');
if (!$dateObject || $dateObject->format('Y-m-d') !== $dateVisit || $dateObject < $today) {
    $errors[] = 'Choisissez une date valide à partir d’aujourd’hui.';
}

$dateEndObject = null;
if ($service === 'Hébergement (bungalows)') {
    $dateEndObject = DateTime::createFromFormat('Y-m-d', $dateEnd);

    if (!$dateEndObject || $dateEndObject->format('Y-m-d') !== $dateEnd || !$dateObject || $dateEndObject <= $dateObject) {
        $errors[] = 'Choisissez une date de départ après la date d’arrivée.';
    }
} else {
    $dateEnd = '';
}

if ($persons === false || $persons < 1 || $persons > 500) {
    $errors[] = 'Indiquez le nombre de personnes.';
}

if (mb_strlen($notes) > 800) {
    $errors[] = 'Le message doit rester sous 800 caractères.';
}

$reservation = null;
$cashEntryId = null;

if (!$errors && $pdo) {
    try {
        $pdo->beginTransaction();

        $statement = $pdo->prepare(
            'INSERT INTO reservations (user_name, phone, service, option_name, date_visit, date_end, persons, notes, status)
             VALUES (:user_name, :phone, :service, :option_name, :date_visit, :date_end, :persons, :notes, :status)'
        );
        $statement->execute([
            'user_name' => $userName,
            'phone' => $phone,
            'service' => $service,
            'option_name' => $optionName ?: null,
            'date_visit' => $dateVisit,
            'date_end' => $dateEnd ?: null,
            'persons' => (int) $persons,
            'notes' => $notes ?: null,
            'status' => 'pending',
        ]);

        $reservationId = (int) $pdo->lastInsertId();
        $reservationCode = generate_reservation_code($reservationId);

        $codeStatement = $pdo->prepare('UPDATE reservations SET reservation_code = :reservation_code WHERE id = :id');
        $codeStatement->execute([
            'reservation_code' => $reservationCode,
            'id' => $reservationId,
        ]);

        $cashEntryId = create_cash_register_entry(
            $pdo,
            $reservationId,
            0.0,
            'cash',
            'payment_on_arrival'
        );

        write_log($pdo, 'reservation_request_created', 'public', 'Demande ' . $reservationCode . ' créée pour ' . $service . '. Paiement prévu sur place.');

        $pdo->commit();

        $reservation = [
            'id' => $reservationId,
            'code' => $reservationCode,
            'user_name' => $userName,
            'phone' => $phone,
            'service' => $service,
            'option_name' => $optionName,
            'date_visit' => $dateVisit,
            'date_end' => $dateEnd,
            'persons' => (int) $persons,
            'notes' => $notes,
            'status' => 'pending',
        ];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $errors[] = 'Impossible d’enregistrer la demande. Réessayez ou contactez HASNA FARM.';
    }
}
$backUrl = $service === 'Hébergement (bungalows)' ? '../pages/hebergements.php' : '../pages/evenements.php#event-reservation';
$whatsappUrl = $reservation ? whatsapp_url($reservation) : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HASNA FARM - Demande de réservation</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="page-header">
        <nav class="nav-bar" aria-label="Navigation principale">
            <a class="brand" href="../index.php">HASNA FARM</a>
            <div class="nav-links">
                <a href="../index.php#services">Services</a>
                <a href="../index.php#localisation">Localisation</a>
            </div>
        </nav>
        <section class="page-title">
            <p class="eyebrow">Réservation</p>
            <h1><?php echo $errors ? 'Demande à corriger' : 'Demande enregistrée'; ?></h1>
            <p><?php echo $errors ? 'Certains champs doivent être corrigés.' : 'Votre demande est envoyée. L’équipe HASNA FARM vous confirme la disponibilité après échange.'; ?></p>
        </section>
    </header>

    <main>
        <section class="section result-section">
            <?php if ($errors): ?>
                <div class="alert alert-error">
                    <h2>Vérifiez les informations</h2>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo h($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="primary-button muted-button" href="<?php echo h($backUrl); ?>">Retour</a>
                </div>
            <?php else: ?>
                <div class="result-card reservation-request-card">
                    <p class="eyebrow">Demande envoyée</p>
                    <h2><?php echo h($reservation['code']); ?></h2>
                    <p class="helper-text">Votre demande est bien reçue. Vous allez discuter sur WhatsApp avec l’équipe pour confirmer la disponibilité, les détails et le montant avant validation.</p>
                    <div
                        class="live-status-card is-pending"
                        data-reservation-status
                        data-status-url="../process/check_reservation_status.php"
                        data-code="<?php echo h($reservation['code']); ?>"
                        data-phone="<?php echo h($reservation['phone']); ?>"
                    >
                        <span class="status-pill" data-live-status-label>En attente de confirmation</span>
                        <p data-live-status-message>Votre réservation est validée uniquement après confirmation de l’équipe. Le paiement se fait sur place à l’arrivée.</p>
                    </div>
                    <div class="reservation-next-steps">
                        <article><strong>1. Demande envoyée</strong><span>Votre code est créé et visible dans l’admin HASNA FARM.</span></article>
                        <article><strong>2. Discussion WhatsApp</strong><span>L’équipe confirme les détails avec vous.</span></article>
                        <article><strong>3. Validation</strong><span>La réservation devient confirmée si la date ou l’espace est disponible.</span></article>
                    </div>
                    <dl class="reservation-summary">
                        <div><dt>Nom</dt><dd><?php echo h($reservation['user_name']); ?></dd></div>
                        <div><dt>Téléphone</dt><dd><?php echo h($reservation['phone']); ?></dd></div>
                        <div><dt>Service</dt><dd><?php echo h($reservation['service']); ?></dd></div>
                        <div><dt>Option</dt><dd><?php echo h($reservation['option_name'] ?: 'À confirmer'); ?></dd></div>
                        <div><dt>Date</dt><dd><?php echo h($reservation['date_visit']); ?></dd></div>
                        <?php if ($reservation['date_end']): ?>
                            <div><dt>Départ</dt><dd><?php echo h($reservation['date_end']); ?></dd></div>
                        <?php endif; ?>
                        <div><dt>Personnes</dt><dd><?php echo h((string) $reservation['persons']); ?></dd></div>
                        <div><dt>Statut</dt><dd><span class="status-pill">En attente de confirmation</span></dd></div>
                        <div><dt>Paiement</dt><dd>Paiement sur place après accord</dd></div>
                    </dl>
                    <?php if ($reservation['notes']): ?>
                        <p class="helper-text"><strong>Message :</strong> <?php echo h($reservation['notes']); ?></p>
                    <?php endif; ?>
                    <div class="button-row">
                        <a class="whatsapp-button" href="<?php echo h($whatsappUrl); ?>" target="_blank" rel="noopener">Continuer sur WhatsApp <?php echo h(ADMIN_WHATSAPP_LABEL); ?></a>
                        <a class="primary-button muted-button" href="../pages/suivi-reservation.php?code=<?php echo h(urlencode($reservation['code'])); ?>">Suivre ma réservation</a>
                        <a class="primary-button muted-button" href="<?php echo h($backUrl); ?>">Retour à la page</a>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </main>
    <?php if ($whatsappUrl): ?>
        <script>
            window.setTimeout(function () {
                window.location.href = <?php echo json_encode($whatsappUrl, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;
            }, 1200);
        </script>
    <?php endif; ?>
    <script src="../assets/js/app.js"></script>
</body>
</html>
