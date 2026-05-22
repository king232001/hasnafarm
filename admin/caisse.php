<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../modules/cash_register.php';
require_once __DIR__ . '/../modules/auth.php';

require_role(['admin', 'cashier', 'manager']);

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$entries = [];
$error = null;
$success = $_GET['success'] ?? '';

try {
    $pdo = get_database_connection();
    $entries = get_recent_cash_entries($pdo);
} catch (Throwable $exception) {
    $error = 'Impossible de charger la caisse. Vérifiez MySQL et la base `hasna_farm`.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HASNA FARM - Caisse</title>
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
            <p class="eyebrow">Caisse</p>
            <h1>Registre sécurisé</h1>
            <p>Chaque ligne est liée à une réservation. Aucune suppression n'est disponible depuis l'interface.</p>
        </section>
    </header>

    <main>
        <section class="section table-section">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <h2>Erreur caisse</h2>
                    <p><?php echo h($error); ?></p>
                </div>
            <?php else: ?>
                <?php if ($success === 'validated'): ?>
                    <div class="alert alert-success">
                        <h2>Paiement validé</h2>
                        <p>Le statut caisse est passé à validated.</p>
                    </div>
                <?php elseif ($success === 'unchanged'): ?>
                    <div class="alert alert-error">
                        <h2>Validation non appliquée</h2>
                        <p>Cette ligne est déjà validée ou introuvable.</p>
                    </div>
                <?php endif; ?>

                <div class="table-card">
                    <div class="table-heading">
                        <div>
                            <p class="eyebrow">Historique</p>
                            <h2>Dernières opérations caisse</h2>
                        </div>
                        <a class="primary-button muted-button" href="reservations.php">Voir les demandes</a>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID caisse</th>
                                    <th>Réservation</th>
                                    <th>Client</th>
                                    <th>Service</th>
                                    <th>Montant</th>
                                    <th>Paiement</th>
                                    <th>Statut</th>
                                    <th>Validé par</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!$entries): ?>
                                    <tr>
                                        <td colspan="9">Aucune opération caisse pour le moment.</td>
                                    </tr>
                                <?php endif; ?>

                                <?php foreach ($entries as $entry): ?>
                                    <tr>
                                        <td><?php echo h((string) $entry['id']); ?></td>
                                        <td><?php echo h($entry['reservation_code'] ?? ('HF-' . date('Ymd', strtotime($entry['created_at'])) . '-' . str_pad((string) $entry['reservation_id'], 6, '0', STR_PAD_LEFT))); ?></td>
                                        <td>
                                            <?php echo h($entry['user_name']); ?><br>
                                            <span class="muted-text"><?php echo h($entry['phone']); ?></span>
                                        </td>
                                        <td>
                                            <?php echo h($entry['service']); ?><br>
                                            <span class="muted-text"><?php echo h((string) $entry['persons']); ?> personne(s)</span>
                                        </td>
                                        <td><?php echo h(number_format((float) $entry['amount'], 2, ',', ' ')); ?></td>
                                        <td><?php echo h(get_payment_methods()[$entry['payment_method']] ?? $entry['payment_method']); ?></td>
                                        <td><span class="status-pill"><?php echo h($entry['payment_status']); ?></span></td>
                                        <td><?php echo h($entry['validated_by'] ?: '-'); ?><br><span class="muted-text"><?php echo h($entry['validated_at'] ?: ''); ?></span></td>
                                        <td>
                                            <?php if ($entry['payment_status'] === 'pending'): ?>
                                                <form action="../process/validate_cash.php" method="post" class="inline-form">
                                                    <input type="hidden" name="cash_register_id" value="<?php echo h((string) $entry['id']); ?>">
                                                    <input type="hidden" name="csrf_token" value="<?php echo h(csrf_token()); ?>">
                                                    <button class="small-action" type="submit">Valider</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="muted-text">Validé</span>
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






