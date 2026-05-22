<?php
$pageTitle = 'HASNA FARM - Événements privés';
$galleryImages = [];
$galleryDirectory = __DIR__ . '/../assets/images/webp/event-gallery';
foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
    foreach (glob($galleryDirectory . '/*.' . $extension) ?: [] as $file) {
        $galleryImages[] = '../assets/images/webp/event-gallery/' . basename($file);
    }
}
sort($galleryImages);
$videos = glob(__DIR__ . '/../assets/videos/event/*.mp4') ?: [];
$videoSource = $videos ? '../assets/videos/event/' . basename($videos[0]) : '';
$featuredImages = array_slice($galleryImages, 0, 5);
$galleryPreviewLimit = 8;
$eventSpaces = [
    ['name' => 'Espace jardin', 'capacity' => '20 à 60 personnes', 'bestFor' => 'Anniversaire, réunion familiale'],
    ['name' => 'Restaurant privatisé', 'capacity' => '10 à 35 personnes', 'bestFor' => 'Repas de groupe, rencontre professionnelle'],
    ['name' => 'Piscine & lounge', 'capacity' => '15 à 40 personnes', 'bestFor' => 'Détente privée, journée entre amis'],
    ['name' => 'Ferme complète', 'capacity' => 'Sur demande', 'bestFor' => 'Événement complet avec plusieurs espaces'],
];
$routeStops = [
    [
        'title' => 'Choisissez votre ambiance',
        'text' => 'Un anniversaire, une rencontre familiale ou une journée privée peut prendre forme dans un cadre naturel et vivant.',
        'image' => $galleryImages[0] ?? '../assets/images/webp/root/service-events-real.webp',
    ],
    [
        'title' => 'Profitez des espaces',
        'text' => 'Selon votre besoin, votre événement peut s’appuyer sur le jardin, le restaurant, la piscine ou plusieurs zones du site.',
        'image' => $galleryImages[1] ?? '../assets/images/webp/root/service-events-real.webp',
    ],
    [
        'title' => 'Créez votre moment',
        'text' => 'Décrivez votre idée et contactez HASNA FARM pour préparer une proposition adaptée à votre groupe.',
        'image' => $galleryImages[2] ?? '../assets/images/webp/root/service-events-real.webp',
    ],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="Organisez un événement privé à HASNA FARM Lubumbashi, Route Kasenga. Envoyez votre demande et confirmez les détails directement sur WhatsApp.">
    <meta name="keywords" content="événement privé Lubumbashi, HASNA FARM, Route Kasenga, anniversaire, cérémonie, sortie groupe, RD Congo">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="page-header virtual-header event-header event-gallery-header">
        <nav class="nav-bar" aria-label="Navigation principale">
            <a class="brand" href="../index.php">HASNA FARM</a>
            <div class="nav-links">
                <a href="../index.php#services">Services</a>
                <a href="hebergements.php">Hébergement</a>
                <a href="../index.php#localisation">Localisation</a>
            </div>
        </nav>

        <section class="page-title virtual-title">
            <p class="eyebrow">Événements privés</p>
            <h1>Organisez votre événement à HASNA FARM</h1>
            <p>Anniversaire, rencontre familiale, journée privée ou moment entre amis : découvrez les espaces et demandez une disponibilité rapidement.</p>
            <a class="primary-button" href="#event-reservation" data-open-reservation-modal>Réserver maintenant</a>
        </section>
    </header>

    <main>
        <section id="event-reservation" class="section booking-section priority-booking-section">
            <div class="booking-panel priority-booking-panel">
                <div class="section-heading compact-heading priority-booking-heading">
                    <p class="eyebrow">Réservation événement</p>
                    <h2>Envoyez votre demande en 1 minute</h2>
                    <p>Remplissez l’essentiel. Après l’envoi, vous continuez sur WhatsApp pour confirmer les détails avec l’équipe.</p>
                </div>

                <div class="event-booking-layout compact-booking-layout">
                    <div class="reservation-popup-launch-card">
                        <div>
                            <strong>Formulaire court</strong>
                            <span>Nom, WhatsApp, date, invités et espace souhaité. Après l’envoi, vous continuez la confirmation avec l’équipe.</span>
                        </div>
                        <button class="primary-submit" type="button" data-open-reservation-modal>Ouvrir le formulaire</button>
                    </div>

                    <div class="event-space-table compact-space-table" aria-label="Espaces disponibles pour événements">
                        <div class="event-space-row event-space-head"><span>Espace</span><span>Capacité</span><span>Idéal pour</span></div>
                        <?php foreach ($eventSpaces as $space): ?>
                            <div class="event-space-row"><span><?php echo htmlspecialchars($space['name']); ?></span><span><?php echo htmlspecialchars($space['capacity']); ?></span><span><?php echo htmlspecialchars($space['bestFor']); ?></span></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <div class="reservation-modal" data-reservation-modal aria-hidden="true">
            <div class="reservation-modal-panel" role="dialog" aria-modal="true" aria-labelledby="event-modal-title">
                <button class="reservation-modal-close" type="button" data-close-reservation-modal aria-label="Fermer le formulaire">×</button>
                <div class="section-heading compact-heading reservation-modal-heading">
                    <p class="eyebrow">Réservation événement</p>
                    <h2 id="event-modal-title">Votre demande d’événement</h2>
                    <p>Remplissez l’essentiel. L’équipe vous répond sur WhatsApp pour confirmer les détails.</p>
                </div>

                <form class="event-whatsapp-form reservation-lite-form compact-reservation-form" action="../process/submit_contact_reservation.php" method="post">
                    <input type="hidden" name="service" value="Événements privés">

                    <div class="form-grid-two">
                        <div class="form-row">
                            <label for="event_user_name">Nom complet</label>
                            <input type="text" id="event_user_name" name="user_name" placeholder="Votre nom" required minlength="2" maxlength="120">
                        </div>
                        <div class="form-row">
                            <label for="event_phone">WhatsApp</label>
                            <input type="tel" id="event_phone" name="phone" placeholder="+243..." required minlength="7" maxlength="30">
                        </div>
                    </div>

                    <div class="form-grid-two">
                        <div class="form-row">
                            <label for="event_date">Date</label>
                            <input type="date" id="event_date" name="date_visit" required>
                        </div>
                        <div class="form-row">
                            <label for="event_guests">Invités</label>
                            <input type="number" id="event_guests" name="persons" min="1" max="500" placeholder="Ex : 40" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <label for="event_space">Espace souhaité</label>
                        <select id="event_space" name="option_name" required>
                            <?php foreach ($eventSpaces as $space): ?>
                                <option value="<?php echo htmlspecialchars($space['name']); ?>"><?php echo htmlspecialchars($space['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row">
                        <label for="event_notes">Message court</label>
                        <textarea id="event_notes" name="notes" rows="2" placeholder="Ex : anniversaire, repas familial..." maxlength="500"></textarea>
                    </div>

                    <button class="primary-submit" type="submit">Réserver et passer sur WhatsApp</button>
                </form>
            </div>
        </div>

        <section class="section farm-visit-intro-section event-intro-section">
            <div class="farm-visit-intro-copy">
                <p class="eyebrow">Vos moments</p>
                <h2>Un cadre naturel pour célébrer</h2>
                <p>Parcourez les images des événements et imaginez votre propre journée à HASNA FARM, avec des espaces adaptés aux petits comme aux grands groupes.</p>
            </div>

            <div class="farm-feature-grid event-feature-grid" aria-label="Photos principales des événements">
                <?php foreach ($featuredImages as $index => $image): ?>
                    <figure class="farm-feature-card <?php echo $index === 0 ? 'is-large' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($image); ?>" alt="Aperçu événement HASNA FARM <?php echo htmlspecialchars((string) ($index + 1)); ?>" loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>">
                    </figure>
                <?php endforeach; ?>
            </div>
        </section>

        <?php if ($videoSource): ?>
            <section class="section restaurant-video-section event-video-section">
                <div class="restaurant-video-layout">
                    <div class="restaurant-video-copy">
                        <p class="eyebrow">Ambiance événement</p>
                        <h2>Voyez l’énergie du lieu en vidéo</h2>
                        <p>La vidéo vous donne un aperçu du rythme, des espaces et de l’atmosphère que votre événement peut prendre à HASNA FARM.</p>
                        <div class="restaurant-sequence-list">
                            <article><span>01</span><h3>Arrivée des invités</h3><p>Un cadre accueillant pour lancer votre moment dans une ambiance détendue.</p></article>
                            <article><span>02</span><h3>Activité ou réception</h3><p>Des espaces modulables pour organiser une animation, un repas ou une rencontre.</p></article>
                            <article><span>03</span><h3>Souvenirs partagés</h3><p>Des zones naturelles pour les photos, les discussions et les moments de groupe.</p></article>
                        </div>
                    </div>
                    <figure class="restaurant-video-frame">
                        <video controls playsinline preload="metadata" poster="<?php echo htmlspecialchars($galleryImages[0] ?? '../assets/images/webp/root/service-events-real.webp'); ?>">
                            <source src="<?php echo htmlspecialchars($videoSource); ?>" type="video/mp4">
                            Votre navigateur ne peut pas lire cette vidéo.
                        </video>
                        <figcaption>Découvrez l’ambiance événement en vidéo</figcaption>
                    </figure>
                </div>
            </section>
        <?php endif; ?>

        <section class="section farm-route-section event-route-section">
            <div class="section-heading">
                <p class="eyebrow">Votre événement</p>
                <h2>Comment imaginer votre journée</h2>
                <p>Chaque espace peut être pensé selon votre type de moment, votre nombre d’invités et l’ambiance souhaitée.</p>
            </div>
            <div class="farm-route-grid">
                <?php foreach ($routeStops as $index => $stop): ?>
                    <article class="farm-route-card event-route-card">
                        <img src="<?php echo htmlspecialchars($stop['image']); ?>" alt="<?php echo htmlspecialchars($stop['title']); ?>" loading="lazy">
                        <div><span><?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span><h2><?php echo htmlspecialchars($stop['title']); ?></h2><p><?php echo htmlspecialchars($stop['text']); ?></p></div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section farm-gallery-section event-gallery-section compact-gallery-section">
            <div class="section-heading compact-gallery-heading">
                <div>
                    <p class="eyebrow">Galerie événement</p>
                    <h2>Quelques moments déjà vécus</h2>
                    <p>Glissez les photos pour imaginer votre propre événement sur place.</p>
                </div>
                <span class="gallery-count-pill"><?php echo count($galleryImages); ?> photos · glissez</span>
            </div>
            <div class="farm-masonry-gallery event-masonry-gallery compact-gallery" data-compact-gallery>
                <?php foreach ($galleryImages as $index => $image): ?>
                    <figure class="farm-gallery-item compact-gallery-item size-<?php echo ($index % 7) + 1; ?> <?php echo $index >= $galleryPreviewLimit ? 'is-gallery-extra' : ''; ?>"><img src="<?php echo htmlspecialchars($image); ?>" alt="Photo événement HASNA FARM <?php echo htmlspecialchars((string) ($index + 1)); ?>" loading="lazy"></figure>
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

    <footer class="site-footer farm-footer"><div class="footer-grid"><div class="footer-brand-block"><a class="brand footer-brand" href="../index.php">HASNA FARM</a><p>Espaces événementiels, restaurant, lounge, ferme et hébergement.</p></div><div><h2>Navigation</h2><ul><li><a href="../index.php#services">Voir les autres services</a></li><li><a href="hebergements.php">Voir les hébergements</a></li><li><a href="https://www.instagram.com/hasna_farm_officiel/" target="_blank" rel="noopener">Suivre HASNA FARM sur Instagram</a></li></ul></div></div></footer>
    <script src="../assets/js/app.js"></script>
</body>
</html>

