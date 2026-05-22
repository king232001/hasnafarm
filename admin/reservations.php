<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../modules/auth.php';

require_role(['admin', 'manager']);

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function reservation_code(array $reservation): string
{
    if (!empty($reservation['reservation_code'])) {
        return $reservation['reservation_code'];
    }

    return 'HF-' . date('Ymd', strtotime($reservation['created_at'])) . '-' . str_pad((string) $reservation['id'], 6, '0', STR_PAD_LEFT);
}

function status_label(string $status): string
{
    return match ($status) {
        'pending' => 'Nouvelle',
        'in_discussion' => 'En discussion',
        'confirmed' => 'Confirmée',
        'cancelled' => 'Annulée',
        default => ucfirst($status),
    };
}

function client_whatsapp_link(array $reservation): string
{
    $phone = preg_replace('/\D+/', '', $reservation['phone'] ?? '');

    if ($phone === '') {
        return '#';
    }

    $lines = [
        'Bonjour ' . $reservation['user_name'] . ',',
        'HASNA FARM vous contacte au sujet de votre demande de réservation.',
        'Code : ' . reservation_code($reservation),
        'Service : ' . $reservation['service'],
        'Option : ' . ($reservation['option_name'] ?: 'À confirmer'),
        'Date : ' . $reservation['date_visit'],
        'Départ : ' . ($reservation['date_end'] ?: 'Non concerné'),
        'Personnes : ' . $reservation['persons'],
        '',
        'Nous voulons confirmer les détails avec vous avant validation définitive.',
    ];

    return 'https://wa.me/' . $phone . '?text=' . rawurlencode(implode("\n", $lines));
}

function valid_date(?string $value): string
{
    if (!$value) {
        return '';
    }

    $date = DateTime::createFromFormat('Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value ? $value : '';
}

$status = $_GET['status'] ?? 'pending';
$allowedStatuses = ['pending', 'in_discussion', 'confirmed', 'cancelled', 'all'];
if (!in_array($status, $allowedStatuses, true)) {
    $status = 'pending';
}

$search = trim((string) ($_GET['q'] ?? ''));
$serviceFilter = trim((string) ($_GET['service'] ?? ''));
$dateFilter = valid_date($_GET['date_visit'] ?? null);

$reservations = [];
$services = [];
$counts = ['pending' => 0, 'in_discussion' => 0, 'confirmed' => 0, 'cancelled' => 0, 'all' => 0];
$error = null;
$notice = null;

if (isset($_GET['reservation_updated'])) {
    $notice = match ($_GET['reservation_updated']) {
        'in_discussion' => 'Demande marquée en discussion.',
        'confirmed' => 'Réservation confirmée et conservée dans la base.',
        'cancelled' => 'Réservation annulée et conservée dans l’historique.',
        default => 'Statut mis à jour.',
    };
}

if (isset($_GET['reservation_error'])) {
    $notice = match ($_GET['reservation_error']) {
        'conflict' => 'Confirmation bloquée : cette option est déjà confirmée à cette date.',
        'not_found' => 'Réservation introuvable.',
        'invalid' => 'Action invalide.',
        default => 'Impossible de modifier cette réservation.',
    };
}

try {
    $pdo = get_database_connection();

    $countStatement = $pdo->query(
        "SELECT
            SUM(status = 'pending') AS pending,
            SUM(status = 'in_discussion') AS in_discussion,
            SUM(status = 'confirmed') AS confirmed,
            SUM(status = 'cancelled') AS cancelled,
            COUNT(*) AS all_count
         FROM reservations"
    );
    $countRow = $countStatement->fetch() ?: [];
    $counts = [
        'pending' => (int) ($countRow['pending'] ?? 0),
        'in_discussion' => (int) ($countRow['in_discussion'] ?? 0),
        'confirmed' => (int) ($countRow['confirmed'] ?? 0),
        'cancelled' => (int) ($countRow['cancelled'] ?? 0),
        'all' => (int) ($countRow['all_count'] ?? 0),
    ];

    $services = $pdo->query('SELECT DISTINCT service FROM reservations ORDER BY service ASC')->fetchAll(PDO::FETCH_COLUMN) ?: [];

    $conditions = [];
    $params = [];

    if ($status !== 'all') {
        $conditions[] = 'r.status = :status';
        $params['status'] = $status;
    }

    if ($search !== '') {
        $conditions[] = '(r.user_name LIKE :search OR r.phone LIKE :search OR r.reservation_code LIKE :search)';
        $params['search'] = '%' . $search . '%';
    }

    if ($serviceFilter !== '') {
        $conditions[] = 'r.service = :service';
        $params['service'] = $serviceFilter;
    }

    if ($dateFilter !== '') {
        $conditions[] = 'r.date_visit = :date_visit';
        $params['date_visit'] = $dateFilter;
    }

    $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
    $statement = $pdo->prepare(
        "SELECT
            r.id,
            r.reservation_code,
            r.user_name,
            r.phone,
            r.service,
            r.option_name,
            r.notes,
            r.date_visit,
            r.date_end,
            r.persons,
            r.status,
            r.created_at,
            cr.status AS payment_status,
            cr.amount
         FROM reservations r
         LEFT JOIN cash_register cr ON cr.reservation_id = r.id
         $where
         ORDER BY
            CASE r.status
                WHEN 'pending' THEN 0
                WHEN 'in_discussion' THEN 1
                WHEN 'confirmed' THEN 2
                ELSE 3
            END,
            r.created_at DESC,
            r.date_visit ASC
         LIMIT 180"
    );
    $statement->execute($params);
    $reservations = $statement->fetchAll();
} catch (Throwable $exception) {
    $error = 'Impossible de charger les demandes. Vérifiez MySQL.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HASNA FARM - Demandes de réservation</title>
    <meta name="robots" content="noindex,nofollow">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="page-header admin-header">
        <nav class="nav-bar" aria-label="Navigation administration">
            <a class="brand" href="reservations.php">HASNA FARM ADMIN</a>
            <div class="nav-links">
                <a href="reservations.php">Demandes</a>
                <a href="dashboard.php">Dashboard</a>
                <a href="caisse.php">Caisse</a>
                <a href="logs.php">Logs</a>
                <a href="backup.php">Sauvegarde</a>
                <a href="logout.php">Déconnexion</a>
            </div>
        </nav>

        <section class="page-title">
            <p class="eyebrow">Administration isolée</p>
            <h1>Demandes de réservation</h1>
            <p>Nouvelles demandes en haut, contact WhatsApp direct, puis validation seulement après accord avec le client.</p>
        </section>
    </header>

    <main>
        <section class="section admin-reservation-section">
            <?php if ($error): ?>
                <div class="alert alert-error"><h2>Erreur</h2><p><?php echo h($error); ?></p></div>
            <?php else: ?>
                <?php if ($counts['pending'] > 0): ?>
                    <div class="admin-notice-card">
                        <strong><?php echo h((string) $counts['pending']); ?> nouvelle(s) demande(s)</strong>
                        <span>À contacter rapidement pour augmenter les chances de conversion.</span>
                    </div>
                <?php endif; ?>

                <?php if ($notice): ?>
                    <div class="alert <?php echo isset($_GET['reservation_error']) ? 'alert-error' : 'alert-success'; ?>"><p><?php echo h($notice); ?></p></div>
                <?php endif; ?>

                <div class="admin-status-tabs" aria-label="Filtrer les réservations">
                    <a class="<?php echo $status === 'pending' ? 'is-active' : ''; ?>" href="reservations.php?status=pending">Nouvelles <strong><?php echo h((string) $counts['pending']); ?></strong></a>
                    <a class="<?php echo $status === 'in_discussion' ? 'is-active' : ''; ?>" href="reservations.php?status=in_discussion">En discussion <strong><?php echo h((string) $counts['in_discussion']); ?></strong></a>
                    <a class="<?php echo $status === 'confirmed' ? 'is-active' : ''; ?>" href="reservations.php?status=confirmed">Confirmées <strong><?php echo h((string) $counts['confirmed']); ?></strong></a>
                    <a class="<?php echo $status === 'cancelled' ? 'is-active' : ''; ?>" href="reservations.php?status=cancelled">Annulées <strong><?php echo h((string) $counts['cancelled']); ?></strong></a>
                    <a class="<?php echo $status === 'all' ? 'is-active' : ''; ?>" href="reservations.php?status=all">Toutes <strong><?php echo h((string) $counts['all']); ?></strong></a>
                </div>

                <form class="filter-bar admin-demand-filter" method="get" action="reservations.php">
                    <input type="hidden" name="status" value="<?php echo h($status); ?>">
                    <div class="form-row">
                        <label for="q">Recherche</label>
                        <input type="search" id="q" name="q" value="<?php echo h($search); ?>" placeholder="Nom, téléphone ou code">
                    </div>
                    <div class="form-row">
                        <label for="service">Service</label>
                        <select id="service" name="service">
                            <option value="">Tous les services</option>
                            <?php foreach ($services as $service): ?>
                                <option value="<?php echo h($service); ?>" <?php echo $serviceFilter === $service ? 'selected' : ''; ?>><?php echo h($service); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-row">
                        <label for="date_visit">Date</label>
                        <input type="date" id="date_visit" name="date_visit" value="<?php echo h($dateFilter); ?>">
                    </div>
                    <div class="filter-actions">
                        <button class="primary-submit" type="submit">Filtrer</button>
                        <a class="primary-button muted-button" href="reservations.php?status=<?php echo h($status); ?>">Réinitialiser</a>
                    </div>
                </form>

                <?php if (!$reservations): ?>
                    <div class="table-card admin-empty-state">
                        <p class="eyebrow">Aucune demande</p>
                        <h2>Rien à traiter pour ce filtre</h2>
                        <p class="muted-text">Les nouvelles demandes apparaîtront ici après une réservation depuis le site officiel.</p>
                    </div>
                <?php endif; ?>

                <div class="admin-reservation-grid">
                    <?php foreach ($reservations as $reservation): ?>
                        <article class="admin-reservation-card admin-status-<?php echo h($reservation['status']); ?>">
                            <div class="admin-reservation-head">
                                <div>
                                    <p class="eyebrow"><?php echo h(reservation_code($reservation)); ?></p>
                                    <h2><?php echo h($reservation['user_name']); ?></h2>
                                </div>
                                <span class="status-pill"><?php echo h(status_label($reservation['status'])); ?></span>
                            </div>

                            <dl class="admin-reservation-details">
                                <div><dt>Téléphone</dt><dd><?php echo h($reservation['phone']); ?></dd></div>
                                <div><dt>Date arrivée</dt><dd><?php echo h($reservation['date_visit']); ?></dd></div>
                                <?php if (!empty($reservation['date_end'])): ?>
                                    <div><dt>Départ</dt><dd><?php echo h($reservation['date_end']); ?></dd></div>
                                <?php endif; ?>
                                <div><dt>Service</dt><dd><?php echo h($reservation['service']); ?></dd></div>
                                <div><dt>Option</dt><dd><?php echo h($reservation['option_name'] ?: 'À confirmer'); ?></dd></div>
                                <div><dt>Personnes</dt><dd><?php echo h((string) $reservation['persons']); ?></dd></div>
                                <div><dt>Créée le</dt><dd><?php echo h(date('d/m/Y H:i', strtotime($reservation['created_at']))); ?></dd></div>
                                <div><dt>Paiement</dt><dd><?php echo h(($reservation['payment_status'] ?: 'pending') . ' · sur place'); ?></dd></div>
                            </dl>

                            <?php if (!empty($reservation['notes'])): ?>
                                <p class="admin-reservation-note"><strong>Message client :</strong> <?php echo h($reservation['notes']); ?></p>
                            <?php endif; ?>

                            <div class="admin-reservation-actions">
                                <a class="whatsapp-button" href="<?php echo h(client_whatsapp_link($reservation)); ?>" target="_blank" rel="noopener">WhatsApp client</a>

                                <?php if (in_array($reservation['status'], ['pending', 'in_discussion'], true)): ?>
                                    <form class="admin-validation-form" method="post" action="../process/update_reservation_status.php">
                                        <input type="hidden" name="csrf_token" value="<?php echo h(csrf_token()); ?>">
                                        <input type="hidden" name="reservation_id" value="<?php echo h((string) $reservation['id']); ?>">
                                        <input type="hidden" name="return_to" value="reservations">
                                        <label class="amount-confirm-field">
                                            <span>Montant convenu</span>
                                            <input type="number" name="agreed_amount" min="0" step="0.01" value="<?php echo h(number_format((float) ($reservation['amount'] ?? 0), 2, '.', '')); ?>">
                                        </label>
                                        <?php if ($reservation['status'] === 'pending'): ?>
                                            <button class="small-action muted-button" type="submit" name="status" value="in_discussion">Marquer en discussion</button>
                                        <?php endif; ?>
                                        <button class="small-action" type="submit" name="status" value="confirmed">Confirmer</button>
                                        <button class="small-action danger-action" type="submit" name="status" value="cancelled">Annuler</button>
                                    </form>
                                <?php else: ?>
                                    <p class="muted-text">Demande conservée dans l’historique. Aucune suppression invisible.</p>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
