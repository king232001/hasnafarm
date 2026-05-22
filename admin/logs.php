<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../modules/auth.php';
require_once __DIR__ . '/../modules/logs.php';

require_role(['admin', 'manager']);

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$logs = [];
$error = null;
$user = current_user();

try {
    $pdo = get_database_connection();
    $logs = get_recent_logs($pdo);
} catch (Throwable $exception) {
    $error = 'Impossible de charger les logs.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HASNA FARM - Logs sécurité</title>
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
            <p class="eyebrow">Sécurité</p>
            <h1>Logs système</h1>
            <p>Connecté : <?php echo h($user['name']); ?> (<?php echo h($user['role']); ?>)</p>
        </section>
    </header>

    <main>
        <section class="section table-section">
            <?php if ($error): ?>
                <div class="alert alert-error"><h2>Erreur</h2><p><?php echo h($error); ?></p></div>
            <?php else: ?>
                <div class="table-card">
                    <div class="table-heading">
                        <div>
                            <p class="eyebrow">Audit</p>
                            <h2>Dernières actions</h2>
                        </div>
                    </div>
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Action</th>
                                    <th>Utilisateur</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!$logs): ?>
                                    <tr><td colspan="4">Aucun log pour le moment.</td></tr>
                                <?php endif; ?>
                                <?php foreach ($logs as $log): ?>
                                    <tr>
                                        <td><?php echo h($log['created_at']); ?></td>
                                        <td><?php echo h($log['action']); ?></td>
                                        <td><?php echo h($log['user']); ?></td>
                                        <td><?php echo h($log['description']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
