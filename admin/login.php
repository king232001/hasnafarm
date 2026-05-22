<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../modules/auth.php';
require_once __DIR__ . '/../modules/logs.php';

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$error = null;

if (is_logged_in()) {
    header('Location: reservations.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $pdo = get_database_connection();
        if (login_user($pdo, $phone, $password)) {
            write_log($pdo, 'login_success', current_log_user(), 'Connexion admin réussie.');
            header('Location: reservations.php');
            exit;
        }

        write_log($pdo, 'login_failed', $phone ?: 'unknown', 'Tentative de connexion refusée.');
        $error = 'Identifiants invalides.';
    } catch (Throwable $exception) {
        $error = 'Impossible de se connecter. Vérifiez MySQL.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HASNA FARM - Connexion admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="page-header">
        <nav class="nav-bar" aria-label="Navigation principale">
            <a class="brand" href="login.php">HASNA FARM ADMIN</a>
            <div class="nav-links">
                <a href="login.php">Connexion</a>
            </div>
        </nav>
        <section class="page-title">
            <p class="eyebrow">Sécurité</p>
            <h1>Connexion admin</h1>
            <p>Accès réservé aux rôles admin, cashier et manager.</p>
        </section>
    </header>

    <main>
        <section class="section form-section">
            <div class="form-panel auth-panel">
                <div class="section-heading compact-heading">
                    <p class="eyebrow">Compte local</p>
                    <h2>Se connecter</h2>
                    <p>Compte de test admin : téléphone <strong>admin</strong>, mot de passe <strong>admin123</strong>.</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-error auth-alert"><p><?php echo h($error); ?></p></div>
                <?php endif; ?>

                <form class="reservation-form" method="post" action="login.php" novalidate>
                    <div class="form-row">
                        <label for="phone">Téléphone ou identifiant</label>
                        <input type="text" id="phone" name="phone" required maxlength="30" autocomplete="username">
                    </div>
                    <div class="form-row">
                        <label for="password">Mot de passe</label>
                        <input type="password" id="password" name="password" required autocomplete="current-password">
                    </div>
                    <button class="primary-submit" type="submit">Connexion</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
