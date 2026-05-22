<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/modules/services.php';

$pageTitle = 'HASNA FARM - Accueil';
$pdo = null;
$databaseReady = true;

try {
    $pdo = get_database_connection();
} catch (Throwable $exception) {
    $databaseReady = false;
}

$services = get_services($pdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="HASNA FARM à Lubumbashi, Route Kasenga : ferme, restaurant, piscine, événements privés et hébergements. Réservez votre sortie ou votre séjour et confirmez directement sur WhatsApp.">
    <meta name="keywords" content="HASNA FARM, Lubumbashi, Route Kasenga, ferme, restaurant, piscine, événements privés, hébergement, bungalow, RD Congo, agro-tourisme">
    <meta property="og:title" content="HASNA FARM - Ferme, restaurant, piscine, événements et hébergements à Lubumbashi">
    <meta property="og:description" content="Réservez votre journée, organisez un événement ou dormez sur place à HASNA FARM. Confirmation directe avec l’équipe sur WhatsApp.">
    <meta property="og:image" content="assets/images/webp/root/hero-farm-aerial.webp">
    <meta property="og:type" content="business.business">
    <link rel="stylesheet" href="assets/css/style.css">
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "HASNA FARM",
        "description": "Ferme agro-touristique avec restaurant, piscine, événements privés et hébergements à Lubumbashi.",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Route Kasenga",
            "addressLocality": "Lubumbashi",
            "addressCountry": "CD"
        },
        "telephone": "<?php echo htmlspecialchars(ADMIN_WHATSAPP_LABEL); ?>",
        "sameAs": ["https://www.instagram.com/hasna_farm_officiel/"],
        "areaServed": "Lubumbashi",
        "paymentAccepted": "Paiement sur place"
    }
    </script>
</head>
<body>
    <header class="site-header">
        <nav class="nav-bar" aria-label="Navigation principale">
            <a class="brand" href="index.php">HASNA FARM</a>
            <div class="nav-links">
                <a href="#services">Services</a>
                <a href="#gallery">Galerie</a>
                <a href="#localisation">Localisation</a>
            </div>
        </nav>

        <section class="hero">
            <div class="hero-content">
                <p class="eyebrow">Agro-tourisme local</p>
                <h1>Réservez votre journée à HASNA FARM</h1>
                <p>
                    Visitez la ferme, mangez, nagez, organisez un événement ou dormez sur place. Confirmez directement avec l’équipe sur WhatsApp avant votre arrivée.
                </p>
                <div class="hero-actions">
                    <a class="primary-button" href="pages/evenements.php">Réserver un événement</a>
                    <a class="whatsapp-button" href="pages/hebergements.php">Choisir un séjour</a>
                </div>
            </div>
        </section>
    </header>

    <main>
        <section class="section booking-path-section" aria-labelledby="booking-path-title">
            <div class="booking-path-heading">
                <p class="eyebrow">Réservation rapide</p>
                <h2 id="booking-path-title">Organisez un événement ou dormez sur place</h2>
                <p>Envoyez l’essentiel, passez sur WhatsApp, puis l’équipe confirme la disponibilité avant validation.</p>
            </div>

            <div class="booking-path-grid">
                <article class="booking-path-card booking-path-event">
                    <div>
                        <span>Evenements prives</span>
                        <h3>Organisez un événement dans un cadre naturel</h3>
                        <p>Décrivez votre besoin, discutez des détails sur WhatsApp et bloquez la bonne date après accord.</p>
                    </div>
                    <a class="primary-button" href="pages/evenements.php">Réserver un événement</a>
                </article>

                <article class="booking-path-card booking-path-stay">
                    <div>
                        <span>Hebergement</span>
                        <h3>Dormez sur place après votre sortie</h3>
                        <p>Choisissez un bungalow ou lounge, envoyez vos coordonnées et confirmez avec l’équipe.</p>
                    </div>
                    <a class="primary-button" href="pages/hebergements.php">Réserver un séjour</a>
                </article>
            </div>
        </section>

        <section id="gallery" class="section home-discovery-section">
            <div class="home-discovery-inner">
                <div class="home-discovery-heading">
                    <p class="eyebrow">Aperçu du lieu</p>
                    <h2>Découvrez l’ambiance HASNA FARM avant votre visite</h2>
                </div>

                <div class="home-discovery-grid">
                    <article id="presentation-video" class="discovery-card discovery-video-card">
                        <figure class="video-intro-frame">
                            <video data-intro-video muted loop playsinline preload="metadata" poster="assets/images/webp/root/video-poster-plane.webp">
                                <source src="assets/videos/hasna-presentation.mp4" type="video/mp4">
                                Votre navigateur ne peut pas lire cette vidéo.
                            </video>
                            <button class="video-play-button" type="button" data-video-play aria-label="Lire la vidéo de présentation">
                                <span></span>
                            </button>
                            <figcaption>Vidéo de présentation</figcaption>
                        </figure>
                    </article>

                    <article class="discovery-card discovery-instagram-card instagram-showcase instagram-showcase-simple">
                        <a class="instagram-visual instagram-visual-link" href="https://www.instagram.com/hasna_farm_officiel/" target="_blank" rel="noopener" aria-label="Ouvrir le compte Instagram officiel HASNA FARM">
                            <img class="instagram-main-photo" src="assets/images/webp/root/hero-farm-aerial.webp" alt="Vue aérienne HASNA FARM" loading="lazy" decoding="async">
                        </a>
                        <a class="instagram-button instagram-button-overlay" href="https://www.instagram.com/hasna_farm_officiel/" target="_blank" rel="noopener">
                            <span>@hasna_farm_officiel</span>
                            <strong>Ouvrir Instagram</strong>
                        </a>
                    </article>
                </div>
            </div>
        </section>

        <section id="services" class="section services-section">
            <div class="section-heading">
                <p class="eyebrow">Nos offres</p>
                <h2>Choisissez l’expérience qui vous donne envie de venir</h2>
                <p>Sortie familiale, repas, piscine, événement privé ou séjour : tout commence ici, puis les détails se confirment sur WhatsApp.</p>
                <?php if (!$databaseReady): ?>
                    <p class="db-warning">Les services sont affichés en mode temporaire. Le contact WhatsApp reste disponible.</p>
                <?php endif; ?>
            </div>

            <div class="services-grid">
                <?php foreach ($services as $service): ?>
                    <?php $serviceId = (int) ($service['id'] ?? 0); ?>
                    <article class="service-card">
                        <div class="service-media">
                            <img
                                src="<?php echo htmlspecialchars($service['image']); ?>"
                                alt="<?php echo htmlspecialchars($service['name']); ?>"
                                class="service-image"
                                loading="lazy"
                                decoding="async"
                            >
                            <span class="service-badge"><?php echo $serviceId <= 3 ? 'Acces rapide' : 'Sur demande'; ?></span>
                        </div>
                        <div class="service-content">
                            <div class="service-title-row">
                                <h3><?php echo htmlspecialchars($service['name']); ?></h3>
                                <span><?php echo str_pad((string) $serviceId, 2, '0', STR_PAD_LEFT); ?></span>
                            </div>
                            <p><?php echo htmlspecialchars($service['description']); ?></p>
                            <?php if ($serviceId === 1 || $service['name'] === 'Visite de la ferme'): ?>
                                <a class="reserve-button" href="pages/visite-ferme.php">Visiter</a>
                            <?php elseif ($serviceId === 2 || $service['name'] === 'Restaurant'): ?>
                                <a class="reserve-button" href="pages/visite-restaurant.php">Visiter</a>
                            <?php elseif ($serviceId === 3 || str_contains($service['name'], 'Piscine')): ?>
                                <a class="reserve-button" href="pages/visite-piscine.php">Visiter</a>
                            <?php elseif ($serviceId === 4 || $service['name'] === 'Événements privés'): ?>
                                <a class="reserve-button" href="pages/evenements.php">Réserver un événement</a>
                            <?php elseif ($serviceId === 5 || $service['name'] === 'Hébergement (bungalows)'): ?>
                                <a class="reserve-button" href="pages/hebergements.php">Choisir un séjour</a>
                            <?php else: ?>
                                <a class="reserve-button" href="#localisation">Découvrir</a>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section trust-section" aria-labelledby="trust-title">
            <div class="trust-heading">
                <p class="eyebrow">Pourquoi venir</p>
                <h2 id="trust-title">Une décision simple, rassurante et rapide</h2>
            </div>

            <div class="trust-grid">
                <article class="trust-card">
                    <strong>5 expériences sur place</strong>
                    <span>Ferme, restaurant, piscine, événements et hébergements au même endroit.</span>
                </article>
                <article class="trust-card">
                    <strong>Confirmation directe</strong>
                    <span>Vous discutez avec l’équipe avant validation pour éviter toute confusion.</span>
                </article>
                <article class="trust-card">
                    <strong>Paiement sur place</strong>
                    <span>La réservation se confirme d’abord, le paiement se règle à l’arrivée selon accord.</span>
                </article>
                <article class="trust-card trust-card-urgent">
                    <strong>Dates à confirmer</strong>
                    <span>Les hébergements et espaces événementiels sont validés avec l’équipe avant confirmation.</span>
                </article>
            </div>
        </section>

        <section class="section credibility-section" aria-label="Informations rassurantes">
            <div class="credibility-grid">
                <article>
                    <strong>Horaires</strong>
                    <span>Ouvert pour visites, restaurant, piscine et réservations sur demande. Les horaires précis sont confirmés sur WhatsApp.</span>
                </article>
                <article>
                    <strong>Politique réservation</strong>
                    <span>Votre demande reste en attente jusqu’à confirmation par l’équipe. Aucun espace n’est attribué sans accord clair.</span>
                </article>
                <article>
                    <strong>Photos réelles</strong>
                    <span>Les pages services utilisent des photos du lieu pour aider les visiteurs à se projeter avant de venir.</span>
                </article>
            </div>
        </section>

        <section class="section proof-section" aria-label="Rassurance visiteurs">
            <div class="proof-card">
                <p class="eyebrow">Rassurance visiteurs</p>
                <h2>Un lieu pensé pour créer de vrais souvenirs</h2>
                <p>Les visiteurs viennent pour se détendre, prendre des photos, partager un repas et profiter d’un cadre différent sans compliquer l’organisation.</p>
                <a class="primary-button proof-cta" href="https://wa.me/<?php echo htmlspecialchars(ADMIN_WHATSAPP_NUMBER); ?>" target="_blank" rel="noopener">Parler sur WhatsApp</a>
            </div>

            <div class="proof-quotes">
                <article>
                    <strong>Ce que les familles recherchent</strong>
                    <span>Un cadre naturel, des activités variées et un contact direct pour préparer la visite.</span>
                </article>
                <article>
                    <strong>Pour les événements privés</strong>
                    <span>La demande est confirmée après discussion pour sécuriser la date et l’espace.</span>
                </article>
                <article>
                    <strong>Pour les séjours sur place</strong>
                    <span>Les hébergements disponibles sont présentés avant de réserver.</span>
                </article>
            </div>
        </section>

        <section id="localisation" class="section location-section" aria-labelledby="location-title">
            <div class="location-copy">
                <p class="eyebrow">Localisation</p>
                <h2 id="location-title">Retrouvez HASNA FARM sur la Route Kasenga</h2>
                <p>Venez profiter du cadre HASNA FARM à Lubumbashi, sur la Route Kasenga, en RD Congo. Lancez l’itinéraire avant de quitter la maison.</p>
                <address>
                    <strong>Adresse complète</strong>
                    Lubumbashi, Route Kasenga, RD Congo
                </address>
                <a class="primary-button location-route-button" href="https://www.google.com/maps/dir/?api=1&destination=Route%20Kasenga%2C%20Lubumbashi%2C%20RD%20Congo" target="_blank" rel="noopener">
                    Obtenir l’itinéraire
                </a>
            </div>

            <div class="location-map-card" aria-label="Carte Google Maps HASNA FARM">
                <iframe
                    title="Localisation HASNA FARM sur Google Maps"
                    src="https://www.google.com/maps?q=Route%20Kasenga%2C%20Lubumbashi%2C%20RD%20Congo&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen>
                </iframe>
            </div>
        </section>

        <section class="section faq-section" aria-labelledby="faq-title">
            <div class="section-heading">
                <p class="eyebrow">Questions fréquentes</p>
                <h2 id="faq-title">Ce qu’il faut savoir avant de réserver</h2>
            </div>
            <div class="faq-grid">
                <article>
                    <h3>La réservation est-elle confirmée automatiquement ?</h3>
                    <p>Non. Après votre demande, l’équipe échange avec vous sur WhatsApp et confirme uniquement si la date ou l’espace est disponible.</p>
                </article>
                <article>
                    <h3>Comment se fait le paiement ?</h3>
                    <p>Le paiement se fait sur place à l’arrivée, selon les détails convenus avec l’équipe.</p>
                </article>
                <article>
                    <h3>Puis-je organiser un événement privé ?</h3>
                    <p>Oui. Décrivez votre événement, indiquez la date et le nombre de personnes, puis l’équipe vous aide à choisir l’espace adapté.</p>
                </article>
            </div>
        </section>

    </main>

    <a class="mobile-sticky-cta" href="#booking-path-title">Réserver maintenant</a>

    <footer class="site-footer farm-footer">
        <div class="footer-grid">
            <div class="footer-brand-block">
                <a class="brand footer-brand" href="index.php">HASNA FARM</a>
                <p>Un lieu agro-touristique pour visiter, manger, se détendre, célébrer et séjourner.</p>
            </div>

            <div>
                <h2>Services</h2>
                <ul>
                    <li>Visite de la ferme</li>
                    <li>Restaurant</li>
                    <li>Piscine & détente</li>
                    <li>Événements privés</li>
                    <li>Hébergement</li>
                </ul>
            </div>

            <div>
                <h2>Accès rapide</h2>
                <ul>
                    <li><a href="#services">Voir les services</a></li>
                    <li><a href="pages/evenements.php">Demander un événement</a></li>
                    <li><a href="pages/hebergements.php">Voir les séjours</a></li>
                </ul>
            </div>

            <div>
                <h2>Contact</h2>
                <ul>
                    <li>Lubumbashi, Route Kasenga, RD Congo</li>
                    <li>Demandes de disponibilité pour événements et hébergements</li>
                    <li>Confirmation après échange avec l’équipe</li>
                    <li><a href="https://www.instagram.com/hasna_farm_officiel/" target="_blank" rel="noopener">Instagram @hasna_farm_officiel</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> HASNA FARM. Tous droits réservés.</p>
            <p>Visite, détente, événements et séjours.</p>
        </div>
    </footer>

    <script src="assets/js/app.js"></script>
</body>
</html>








