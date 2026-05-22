<?php
$code = trim($_GET['code'] ?? '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HASNA FARM - Suivi réservation</title>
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
            <p class="eyebrow">Suivi réservation</p>
            <h1>Vérifiez votre confirmation</h1>
            <p>Entrez votre code et votre numéro WhatsApp pour voir si votre demande est confirmée.</p>
        </section>
    </header>

    <main>
        <section class="section form-section">
            <div class="form-panel tracking-panel">
                <div class="section-heading compact-heading">
                    <p class="eyebrow">Statut client</p>
                    <h2>Suivre ma demande</h2>
                    <p>Le statut passe à confirmé uniquement après échange avec l’équipe HASNA FARM.</p>
                </div>

                <form class="reservation-form" data-status-search-form>
                    <div class="form-row">
                        <label for="tracking_code">Code réservation</label>
                        <input type="text" id="tracking_code" name="code" value="<?php echo htmlspecialchars($code, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Ex : HF-20260521-000001" required>
                    </div>
                    <div class="form-row">
                        <label for="tracking_phone">Téléphone WhatsApp</label>
                        <input type="tel" id="tracking_phone" name="phone" placeholder="Le même numéro utilisé pour réserver" required>
                    </div>
                    <button class="primary-submit" type="submit">Vérifier le statut</button>
                </form>

                <div
                    class="live-status-card tracking-result"
                    data-reservation-status
                    data-status-url="../process/check_reservation_status.php"
                    data-code=""
                    data-phone=""
                    hidden
                >
                    <span class="status-pill" data-live-status-label>En attente</span>
                    <p data-live-status-message>Entrez vos informations pour consulter le statut.</p>
                </div>
            </div>
        </section>
    </main>

    <script src="../assets/js/app.js"></script>
</body>
</html>
