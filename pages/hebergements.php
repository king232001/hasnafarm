<?php
$pageTitle = 'HASNA FARM - Hébergements et lounge';
$galleryImages = [];
$galleryDirectory = __DIR__ . '/../assets/images/webp/lounge-gallery';
foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
    foreach (glob($galleryDirectory . '/*.' . $extension) ?: [] as $file) {
        $galleryImages[] = '../assets/images/webp/lounge-gallery/' . basename($file);
    }
}
sort($galleryImages);
$videos = glob(__DIR__ . '/../assets/videos/lounge/*.mp4') ?: [];
$videoSource = $videos ? '../assets/videos/lounge/' . basename($videos[0]) : '';
$featuredImages = array_slice($galleryImages, 0, 5);
$galleryPreviewLimit = 8;
$serviceParam = urlencode('Hébergement (bungalows)');
$accommodations = [
    ['name' => 'Bungalow familial', 'image' => $galleryImages[1] ?? '../assets/images/webp/root/service-bungalows-real.webp', 'capacity' => '4 à 6 personnes', 'price' => 'À confirmer', 'description' => 'Un espace confortable pour prolonger votre séjour en famille et profiter calmement de HASNA FARM.'],
    ['name' => 'Bungalow couple', 'image' => $galleryImages[2] ?? '../assets/images/webp/root/service-bungalows-real.webp', 'capacity' => '2 personnes', 'price' => 'À confirmer', 'description' => 'Une option paisible pour une nuit ou un court séjour dans un cadre naturel.'],
    ['name' => 'Lounge détente', 'image' => $galleryImages[0] ?? '../assets/images/webp/root/service-bungalows-real.webp', 'capacity' => 'Petit groupe', 'price' => 'À confirmer', 'description' => 'Un espace pour vous poser, discuter et profiter d’un moment tranquille entre deux activités.'],
    ['name' => 'Séjour groupe', 'image' => $galleryImages[3] ?? '../assets/images/webp/root/service-bungalows-real.webp', 'capacity' => 'Sur demande', 'price' => 'Devis personnalisé', 'description' => 'Une formule adaptée aux familles ou groupes qui souhaitent vivre une expérience complète sur place.'],
];
$routeStops = [
    ['title' => 'Arrivez et respirez', 'text' => 'Découvrez un cadre calme pour vous installer et ralentir le rythme.', 'image' => $galleryImages[0] ?? '../assets/images/webp/root/service-bungalows-real.webp'],
    ['title' => 'Choisissez votre espace', 'text' => 'Bungalow, lounge ou séjour de groupe : sélectionnez l’option qui correspond à votre moment.', 'image' => $galleryImages[1] ?? '../assets/images/webp/root/service-bungalows-real.webp'],
    ['title' => 'Profitez du séjour', 'text' => 'Restez plus longtemps, partagez un repas, découvrez la ferme et profitez de la détente.', 'image' => $galleryImages[2] ?? '../assets/images/webp/root/service-bungalows-real.webp'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="Dormez sur place à HASNA FARM Lubumbashi : bungalows, lounge et séjours sur demande. Réservation avec confirmation WhatsApp.">
    <meta name="keywords" content="hébergement Lubumbashi, bungalow Route Kasenga, HASNA FARM, lounge, séjour, RD Congo">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="page-header virtual-header accommodation-header lounge-gallery-header">
        <nav class="nav-bar" aria-label="Navigation principale"><a class="brand" href="../index.php">HASNA FARM</a><div class="nav-links"><a href="../index.php#services">Services</a><a href="evenements.php">Événements</a><a href="../index.php#localisation">Localisation</a></div></nav>
        <section class="page-title virtual-title"><p class="eyebrow">Hébergement & lounge</p><h1>Votre séjour détente à HASNA FARM</h1><p>Choisissez votre espace, envoyez la demande, puis confirmez les détails sur WhatsApp avec l’équipe.</p><a class="primary-button" href="#hebergement-reservation" data-open-reservation-modal>Réserver maintenant</a></section>
    </header>

    <main>
        <section id="hebergement-reservation" class="section booking-section lounge-booking-section priority-booking-section">
            <div class="booking-panel priority-booking-panel">
                <div class="section-heading compact-heading priority-booking-heading">
                    <p class="eyebrow">Réservation séjour</p>
                    <h2>Demandez votre séjour en 1 minute</h2>
                    <p>Remplissez l’essentiel. Après l’envoi, vous continuez sur WhatsApp pour confirmer les détails avec l’équipe.</p>
                </div>

                <div class="reservation-popup-launch-card">
                    <div>
                        <strong>Formulaire court</strong>
                        <span>Nom, WhatsApp, date, personnes et option souhaitée. Après l’envoi, vous continuez la confirmation avec l’équipe.</span>
                    </div>
                    <button class="primary-submit" type="button" data-open-reservation-modal>Ouvrir le formulaire</button>
                </div>
            </div>
        </section>

        <div class="reservation-modal" data-reservation-modal aria-hidden="true">
            <div class="reservation-modal-panel" role="dialog" aria-modal="true" aria-labelledby="stay-modal-title">
                <button class="reservation-modal-close" type="button" data-close-reservation-modal aria-label="Fermer le formulaire">×</button>
                <div class="section-heading compact-heading reservation-modal-heading">
                    <p class="eyebrow">Réservation séjour</p>
                    <h2 id="stay-modal-title">Votre demande de séjour</h2>
                    <p>Remplissez l’essentiel. L’équipe vous répond sur WhatsApp pour confirmer les détails.</p>
                </div>

                <form class="event-whatsapp-form reservation-lite-form compact-reservation-form compact-stay-form" action="../process/submit_contact_reservation.php" method="post">
                    <input type="hidden" name="service" value="Hébergement (bungalows)">

                    <div class="form-grid-two">
                        <div class="form-row"><label for="lounge_user_name">Nom complet</label><input type="text" id="lounge_user_name" name="user_name" placeholder="Votre nom" required minlength="2" maxlength="120"></div>
                        <div class="form-row"><label for="lounge_phone">WhatsApp</label><input type="tel" id="lounge_phone" name="phone" placeholder="+243..." required minlength="7" maxlength="30"></div>
                    </div>

                    <div class="form-grid-two">
                        <div class="form-row"><label for="lounge_date">Arrivée</label><input type="date" id="lounge_date" name="date_visit" required></div>
                        <div class="form-row"><label for="lounge_date_end">Départ</label><input type="date" id="lounge_date_end" name="date_end" required></div>
                    </div>

                    <div class="form-grid-two">
                        <div class="form-row"><label for="lounge_persons">Personnes</label><input type="number" id="lounge_persons" name="persons" min="1" max="50" placeholder="Ex : 2" required></div>
                        <div class="form-row">
                            <label for="lounge_option">Option souhaitée</label>
                            <select id="lounge_option" name="option_name" required>
                                <?php foreach ($accommodations as $item): ?>
                                    <option value="<?php echo htmlspecialchars($item['name']); ?>"><?php echo htmlspecialchars($item['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row"><label for="lounge_notes">Message court</label><textarea id="lounge_notes" name="notes" rows="2" placeholder="Ex : arrivée en soirée..." maxlength="500"></textarea></div>

                    <button class="primary-submit" type="submit">Réserver et passer sur WhatsApp</button>
                </form>
            </div>
        </div>

        <section class="section farm-visit-intro-section lounge-intro-section">
            <div class="farm-visit-intro-copy"><p class="eyebrow">Votre pause</p><h2>Restez plus longtemps dans un cadre calme</h2><p>Parcourez les photos des hébergements et espaces lounge pour choisir l’ambiance qui correspond à votre séjour.</p></div>
            <div class="farm-feature-grid lounge-feature-grid" aria-label="Photos principales des hébergements et lounges"><?php foreach ($featuredImages as $index => $image): ?><figure class="farm-feature-card <?php echo $index === 0 ? 'is-large' : ''; ?>"><img src="<?php echo htmlspecialchars($image); ?>" alt="Aperçu hébergement HASNA FARM <?php echo htmlspecialchars((string) ($index + 1)); ?>" loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>"></figure><?php endforeach; ?></div>
        </section>

        <?php if ($videoSource): ?>
            <section class="section restaurant-video-section lounge-video-section"><div class="restaurant-video-layout"><div class="restaurant-video-copy"><p class="eyebrow">Ambiance lounge</p><h2>Visualisez votre moment de détente</h2><p>La vidéo vous aide à ressentir l’ambiance des espaces avant de choisir votre hébergement ou votre lounge.</p><div class="restaurant-sequence-list"><article><span>01</span><h3>Arrivée au calme</h3><p>Entrez dans une ambiance posée, loin du rythme habituel.</p></article><article><span>02</span><h3>Installation</h3><p>Choisissez un espace pour vous reposer, échanger ou dormir sur place.</p></article><article><span>03</span><h3>Prolonger la sortie</h3><p>Profitez de la ferme, du restaurant et des espaces détente plus longtemps.</p></article></div></div><figure class="restaurant-video-frame"><video controls playsinline preload="metadata" poster="<?php echo htmlspecialchars($galleryImages[0] ?? '../assets/images/webp/root/service-bungalows-real.webp'); ?>"><source src="<?php echo htmlspecialchars($videoSource); ?>" type="video/mp4">Votre navigateur ne peut pas lire cette vidéo.</video><figcaption>Découvrez l’ambiance lounge en vidéo</figcaption></figure></div></section>
        <?php endif; ?>

        <section class="section offer-section lounge-offer-section"><div class="section-heading"><p class="eyebrow">Séjours</p><h2>Choisissez votre hébergement ou lounge</h2><p>Sélectionnez l’option qui vous intéresse. L’équipe confirme ensuite la disponibilité avec vous.</p></div><div class="offer-grid lounge-offer-grid"><?php foreach ($accommodations as $item): ?><article class="offer-card lounge-offer-card"><img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"><div class="offer-card-content"><p class="eyebrow">Sur demande</p><h2><?php echo htmlspecialchars($item['name']); ?></h2><p><?php echo htmlspecialchars($item['description']); ?></p><dl class="offer-meta"><div><dt>Capacité</dt><dd><?php echo htmlspecialchars($item['capacity']); ?></dd></div><div><dt>Prix</dt><dd><?php echo htmlspecialchars($item['price']); ?></dd></div></dl><a class="reserve-button" href="#hebergement-reservation" data-open-reservation-modal data-reservation-option="<?php echo htmlspecialchars($item['name']); ?>">Réserver cette option</a></div></article><?php endforeach; ?></div></section>

        <section class="section farm-route-section lounge-route-section"><div class="section-heading"><p class="eyebrow">Votre séjour</p><h2>Comment profiter des espaces</h2><p>Visualisez votre arrivée, votre installation et les moments que vous pourrez vivre sur place.</p></div><div class="farm-route-grid"><?php foreach ($routeStops as $index => $stop): ?><article class="farm-route-card lounge-route-card"><img src="<?php echo htmlspecialchars($stop['image']); ?>" alt="<?php echo htmlspecialchars($stop['title']); ?>" loading="lazy"><div><span><?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span><h2><?php echo htmlspecialchars($stop['title']); ?></h2><p><?php echo htmlspecialchars($stop['text']); ?></p></div></article><?php endforeach; ?></div></section>

        <section class="section farm-gallery-section lounge-gallery-section compact-gallery-section">
            <div class="section-heading compact-gallery-heading">
                <div>
                    <p class="eyebrow">Galerie hébergement</p>
                    <h2>Un aperçu clair des espaces</h2>
                    <p>Glissez les photos pour découvrir l’ambiance sans allonger la page.</p>
                </div>
                <span class="gallery-count-pill"><?php echo count($galleryImages); ?> photos · glissez</span>
            </div>
            <div class="farm-masonry-gallery lounge-masonry-gallery compact-gallery" data-compact-gallery>
                <?php foreach ($galleryImages as $index => $image): ?>
                    <figure class="farm-gallery-item compact-gallery-item size-<?php echo ($index % 7) + 1; ?> <?php echo $index >= $galleryPreviewLimit ? 'is-gallery-extra' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($image); ?>" alt="Photo hébergement HASNA FARM <?php echo htmlspecialchars((string) ($index + 1)); ?>" loading="lazy">
                    </figure>
                <?php endforeach; ?>
            </div>
            <?php if (count($galleryImages) > $galleryPreviewLimit): ?>
                <div class="gallery-toggle-row">
                    <button class="gallery-toggle-button" type="button" data-gallery-toggle data-open-label="Voir toutes les photos" data-close-label="Réduire la galerie">
                        Voir toutes les photos
                    </button>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer class="site-footer farm-footer"><div class="footer-grid"><div class="footer-brand-block"><a class="brand footer-brand" href="../index.php">HASNA FARM</a><p>Hébergements, lounge, restaurant, détente et événements privés.</p></div><div><h2>Navigation</h2><ul><li><a href="../index.php#services">Voir les autres services</a></li><li><a href="evenements.php">Voir les événements</a></li><li><a href="https://www.instagram.com/hasna_farm_officiel/" target="_blank" rel="noopener">Suivre HASNA FARM sur Instagram</a></li></ul></div></div></footer>
    <script src="../assets/js/app.js"></script>
</body>
</html>



