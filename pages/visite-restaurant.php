<?php
$pageTitle = 'HASNA FARM - Restaurant';
$galleryImages = [];
$galleryDirectory = __DIR__ . '/../assets/images/webp/resto-gallery';

foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
    foreach (glob($galleryDirectory . '/*.' . $extension) ?: [] as $file) {
        $galleryImages[] = '../assets/images/webp/resto-gallery/' . basename($file);
    }
}

sort($galleryImages);

$featuredImages = array_slice($galleryImages, 0, 5);
$galleryPreviewLimit = 6;
$routeStops = [
    [
        'title' => 'Bienvenue au restaurant',
        'text' => 'Dès votre arrivée, découvrez un espace chaleureux où vous pouvez vous installer et profiter du cadre de HASNA FARM.',
        'image' => $galleryImages[0] ?? '../assets/images/webp/root/service-restaurant-real.webp',
    ],
    [
        'title' => 'Tables conviviales',
        'text' => 'Partagez un repas en famille, entre amis ou après une visite de la ferme, dans une ambiance simple et agréable.',
        'image' => $galleryImages[1] ?? '../assets/images/webp/root/service-restaurant-real.webp',
    ],
    [
        'title' => 'Moments à partager',
        'text' => 'Prolongez votre sortie avec une pause gourmande, un repas de groupe ou un moment de détente autour d’une table.',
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
    <meta name="description" content="Découvrez le restaurant HASNA FARM à Lubumbashi : repas, ambiance naturelle et sortie conviviale sur la Route Kasenga.">
    <meta name="keywords" content="restaurant Lubumbashi, HASNA FARM, Route Kasenga, repas, sortie famille, RD Congo">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="page-header virtual-header restaurant-header restaurant-gallery-header">
        <nav class="nav-bar" aria-label="Navigation principale">
            <a class="brand" href="../index.php">HASNA FARM</a>
            <div class="nav-links">
                <a href="../index.php#services">Services</a>
                <a href="../index.php#gallery">Instagram</a>
                <a href="../index.php#localisation">Localisation</a>
            </div>
        </nav>

        <section class="page-title virtual-title">
            <p class="eyebrow">Restaurant</p>
            <h1>Votre pause restaurant à HASNA FARM</h1>
            <p>Découvrez un espace accueillant pour manger, vous détendre et partager un bon moment pendant votre sortie à la ferme.</p>
        </section>
    </header>

    <main>
        <section class="section farm-visit-intro-section restaurant-intro-section">
            <div class="farm-visit-intro-copy">
                <p class="eyebrow">Votre expérience</p>
                <h2>Imaginez votre repas sur place</h2>
                <p>Parcourez les photos du restaurant et choisissez l’ambiance qui accompagnera votre visite, votre pause ou votre moment en famille.</p>
            </div>

            <div class="farm-feature-grid restaurant-feature-grid" aria-label="Photos principales du restaurant">
                <?php foreach ($featuredImages as $index => $image): ?>
                    <figure class="farm-feature-card <?php echo $index === 0 ? 'is-large' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($image); ?>" alt="Aperçu restaurant HASNA FARM <?php echo htmlspecialchars((string) ($index + 1)); ?>" loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>">
                    </figure>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section restaurant-video-section">
            <div class="restaurant-video-layout">
                <div class="restaurant-video-copy">
                    <p class="eyebrow">Moment gourmand</p>
                    <h2>Installez-vous, respirez, savourez</h2>
                    <p>Après la ferme, la piscine ou une balade, prenez le temps de vous poser autour d’un repas dans un cadre naturel et convivial.</p>

                    <div class="restaurant-sequence-list">
                        <article>
                            <span>01</span>
                            <h3>Prenez place</h3>
                            <p>Choisissez votre table, installez-vous et profitez du calme du lieu.</p>
                        </article>
                        <article>
                            <span>02</span>
                            <h3>Partagez votre repas</h3>
                            <p>Venez en famille, entre amis ou en petit groupe pour un moment simple et généreux.</p>
                        </article>
                        <article>
                            <span>03</span>
                            <h3>Restez un peu plus</h3>
                            <p>Votre repas complète la visite et rend la sortie encore plus agréable.</p>
                        </article>
                    </div>
                </div>

                <figure class="restaurant-video-frame">
                    <video controls playsinline preload="metadata" poster="../assets/images/webp/resto-gallery/resto-05.webp">
                        <source src="../assets/videos/resto/restaurant-presentation.mp4" type="video/mp4">
                        Votre navigateur ne peut pas lire cette vidéo.
                    </video>
                    <figcaption>Découvrez l’ambiance du restaurant en vidéo</figcaption>
                </figure>
            </div>
        </section>

        <section class="section farm-route-section restaurant-route-section">
            <div class="section-heading">
                <p class="eyebrow">Pendant votre visite</p>
                <h2>Ce que vous découvrez sur place</h2>
                <p>Repérez les espaces, l’ambiance et les moments que vous pourrez vivre au restaurant.</p>
            </div>

            <div class="farm-route-grid">
                <?php foreach ($routeStops as $index => $stop): ?>
                    <article class="farm-route-card restaurant-route-card">
                        <img src="<?php echo htmlspecialchars($stop['image']); ?>" alt="<?php echo htmlspecialchars($stop['title']); ?>" loading="lazy">
                        <div>
                            <span><?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                            <h2><?php echo htmlspecialchars($stop['title']); ?></h2>
                            <p><?php echo htmlspecialchars($stop['text']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section farm-gallery-section restaurant-gallery-section compact-gallery-section">
            <div class="section-heading compact-gallery-heading">
                <div>
                    <p class="eyebrow">Photos restaurant</p>
                    <h2>Découvrez l’ambiance sans longue page</h2>
                    <p>Une sélection d’images suffit pour ressentir l’espace. Les autres photos restent accessibles en un clic.</p>
                </div>
                <span class="gallery-count-pill"><?php echo count($galleryImages); ?> photos · glissez</span>
            </div>

            <div class="farm-masonry-gallery restaurant-masonry-gallery compact-gallery" data-compact-gallery>
                <?php foreach ($galleryImages as $index => $image): ?>
                    <figure class="farm-gallery-item compact-gallery-item size-<?php echo ($index % 7) + 1; ?> <?php echo $index >= $galleryPreviewLimit ? 'is-gallery-extra' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($image); ?>" alt="Photo restaurant HASNA FARM <?php echo htmlspecialchars((string) ($index + 1)); ?>" loading="lazy">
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

    <footer class="site-footer farm-footer">
        <div class="footer-grid">
            <div class="footer-brand-block">
                <a class="brand footer-brand" href="../index.php">HASNA FARM</a>
                <p>Restaurant, visite de la ferme, détente, événements et hébergement.</p>
            </div>
            <div>
                <h2>Restaurant</h2>
                <ul>
                    <li>Repas en famille</li>
                    <li>Pause pendant la visite</li>
                    <li>Moments entre amis</li>
                </ul>
            </div>
            <div>
                <h2>Navigation</h2>
                <ul>
                    <li><a href="../index.php#services">Voir les autres services</a></li>
                    <li><a href="https://www.instagram.com/hasna_farm_officiel/" target="_blank" rel="noopener">Suivre HASNA FARM sur Instagram</a></li>
                </ul>
            </div>
        </div>
    </footer>

    <script src="../assets/js/app.js"></script>
</body>
</html>
