<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../modules/cash_register.php';
require_once __DIR__ . '/../modules/admin_stats.php';
require_once __DIR__ . '/../modules/auth.php';
require_once __DIR__ . '/../modules/logs.php';

require_role(['admin', 'manager']);

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function money(float $amount): string
{
    return number_format($amount, 2, ',', ' ');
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

$filters = get_dashboard_filters();
$metrics = [];
$paymentStatuses = [];
$reservations = [];
$error = null;
$reservationNotice = null;
if (isset($_GET['reservation_updated'])) {
    $reservationNotice = 'Statut de réservation mis à jour : ' . status_label((string) $_GET['reservation_updated']) . '.';
}
if (isset($_GET['reservation_error'])) {
    $reservationNotice = match ($_GET['reservation_error']) {
        'conflict' => 'Impossible de confirmer : cette option est déjà confirmée à cette date.',
        'not_found' => 'Réservation introuvable.',
        default => 'Impossible de modifier cette réservation.',
    };
}

try {
    $pdo = get_database_connection();
    $metrics = get_dashboard_metrics($pdo, $filters);
    $paymentStatuses = get_payment_status_counts($pdo, $filters);
    $reservations = get_filtered_reservations($pdo, $filters);
} catch (Throwable $exception) {
    $error = 'Impossible de charger le dashboard. Vérifiez MySQL et la base `hasna_farm`.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HASNA FARM - Dashboard admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="page-header">
        <nav class="nav-bar" aria-label="Navigation principale">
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
            <h1>Dashboard HASNA FARM</h1>
            <p>Suivi interne des réservations, validations, paiements, caisse journalière et revenus.</p>
        </section>
    </header>

    <main>
        <section class="section dashboard-section">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <h2>Erreur dashboard</h2>
                    <p><?php echo h($error); ?></p>
                </div>
            <?php else: ?>
                <?php if ($reservationNotice): ?>
                    <div class="alert alert-success"><p><?php echo h($reservationNotice); ?></p></div>
                <?php endif; ?>

                <form class="filter-bar" method="get" action="dashboard.php">
                    <div class="form-row">
                        <label for="date_from">Date début</label>
                        <input type="date" id="date_from" name="date_from" value="<?php echo h($filters['date_from'] ?? ''); ?>">
                    </div>
                    <div class="form-row">
                        <label for="date_to">Date fin</label>
                        <input type="date" id="date_to" name="date_to" value="<?php echo h($filters['date_to'] ?? ''); ?>">
                    </div>
                    <div class="filter-actions">
                        <button class="primary-submit" type="submit">Filtrer</button>
                        <a class="primary-button muted-button" href="dashboard.php">Réinitialiser</a>
                    </div>
                </form>

                <div class="metrics-grid">
                    <article class="metric-card">
                        <span>Réservations</span>
                        <strong><?php echo h((string) ((int) $metrics['reservations_total'])); ?></strong>
                        <small><?php echo h((string) ((int) $metrics['persons_total'])); ?> personne(s)</small>
                    </article>
                    <article class="metric-card">
                        <span>Nouvelles demandes</span>
                        <strong><?php echo h((string) ((int) $metrics['reservations_pending'])); ?></strong>
                        <small>À traiter</small>
                    </article>
                    <article class="metric-card">
                        <span>En discussion</span>
                        <strong><?php echo h((string) ((int) ($metrics['reservations_in_discussion'] ?? 0))); ?></strong>
                        <small>À confirmer</small>
                    </article>
                    <article class="metric-card">
                        <span>Caisse journalière</span>
                        <strong><?php echo h(money((float) $metrics['cash_today'])); ?></strong>
                        <small>Aujourd'hui</small>
                    </article>
                    <article class="metric-card">
                        <span>Total revenus</span>
                        <strong><?php echo h(money((float) $metrics['revenue_total'])); ?></strong>
                        <small>Selon filtre</small>
                    </article>
                    <article class="metric-card">
                        <span>Revenus validés</span>
                        <strong><?php echo h(money((float) $metrics['revenue_validated'])); ?></strong>
                        <small>Paiements validated</small>
                    </article>
                    <article class="metric-card">
                        <span>Revenus pending</span>
                        <strong><?php echo h(money((float) $metrics['revenue_pending'])); ?></strong>
                        <small>Paiements à valider</small>
                    </article>
                </div>

                <div class="dashboard-grid">
                    <section class="table-card compact-card">
                        <div class="table-heading">
                            <div>
                                <p class="eyebrow">Paiements</p>
                                <h2>Statuts caisse</h2>
                            </div>
                        </div>
                        <div class="status-list">
                            <?php if (!$paymentStatuses): ?>
                                <p class="muted-text">Aucun paiement pour cette période.</p>
                            <?php endif; ?>
                            <?php foreach ($paymentStatuses as $status): ?>
                                <div class="status-row">
                                    <span class="status-pill"><?php echo h($status['status']); ?></span>
                                    <strong><?php echo h((string) $status['count_status']); ?></strong>
                                    <span><?php echo h(money((float) $status['amount_status'])); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <section class="table-card compact-card">
                        <div class="table-heading">
                            <div>
                                <p class="eyebrow">Accès rapide</p>
                                <h2>Actions</h2>
                            </div>
                        </div>
                        <div class="quick-actions">
                            <a class="primary-button muted-button" href="reservations.php">Traiter les demandes</a>
                            <a class="primary-button muted-button" href="caisse.php">Ouvrir la caisse</a>
                        </div>
                    </section>
                </div>

                <div class="table-card">
                    <div class="table-heading">
                        <div>
                            <p class="eyebrow">Réservations</p>
                            <h2>Liste filtrée</h2>
                        </div>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Client</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Réservation</th>
                                    <th>Paiement</th>
                                    <th>Montant</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!$reservations): ?>
                                    <tr>
                                        <td colspan="8">Aucune réservation pour cette période.</td>
                                    </tr>
                                <?php endif; ?>

                                <?php foreach ($reservations as $reservation): ?>
                                    <tr>
                                        <td><?php echo h(reservation_code($reservation)); ?></td>
                                        <td>
                                            <?php echo h($reservation['user_name']); ?><br>
                                            <span class="muted-text"><?php echo h($reservation['phone']); ?></span>
                                        </td>
                                        <td>
                                            <?php echo h($reservation['service']); ?><br>
                                            <?php if (!empty($reservation['option_name'])): ?>
                                                <span class="muted-text">Option : <?php echo h($reservation['option_name']); ?></span><br>
                                            <?php endif; ?>
                                            <span class="muted-text"><?php echo h((string) $reservation['persons']); ?> personne(s)</span>
                                            <?php if (!empty($reservation['notes'])): ?>
                                                <br><span class="muted-text">Message : <?php echo h($reservation['notes']); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo h($reservation['date_visit']); ?>
                                            <?php if (!empty($reservation['date_end'])): ?>
                                                <br><span class="muted-text">Départ : <?php echo h($reservation['date_end']); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="status-pill"><?php echo h(status_label($reservation['reservation_status'])); ?></span></td>
                                        <td><span class="status-pill"><?php echo h($reservation['payment_status'] ?? 'sans caisse'); ?></span></td>
                                        <td><?php echo h(money((float) ($reservation['amount'] ?? 0))); ?></td>
                                        <td>
                                            <?php if (in_array($reservation['reservation_status'], ['pending', 'in_discussion'], true)): ?>
                                                <form class="inline-form action-stack" method="post" action="../process/update_reservation_status.php">
                                                    <input type="hidden" name="csrf_token" value="<?php echo h(csrf_token()); ?>">
                                                    <input type="hidden" name="reservation_id" value="<?php echo h((string) $reservation['id']); ?>">
                                                    <input type="hidden" name="return_to" value="dashboard">
                                                    <label class="amount-confirm-field">
                                                        <span>Montant</span>
                                                        <input type="number" name="agreed_amount" min="0" step="0.01" value="<?php echo h(number_format((float) ($reservation['amount'] ?? 0), 2, '.', '')); ?>">
                                                    </label>
                                                    <?php if ($reservation['reservation_status'] === 'pending'): ?>
                                                        <button class="small-action muted-button" type="submit" name="status" value="in_discussion">Discussion</button>
                                                    <?php endif; ?>
                                                    <button class="small-action" type="submit" name="status" value="confirmed">Confirmer</button>
                                                    <button class="small-action danger-action" type="submit" name="status" value="cancelled">Annuler</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="muted-text">Déjà traité</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; <?php echo date('Y'); ?> HASNA FARM. Tous droits réservés.</p>
    </footer>
</body>
</html>




