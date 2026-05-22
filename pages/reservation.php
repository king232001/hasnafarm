<?php
$service = trim($_GET['service'] ?? '');

if ($service === 'Événements privés' || $service === 'Evenements prives') {
    header('Location: evenements.php#event-reservation');
    exit;
}

if ($service === 'Hébergement (bungalows)' || $service === 'Hebergement (bungalows)') {
    header('Location: hebergements.php#hebergement-reservation');
    exit;
}

header('Location: ../index.php#services');
exit;
