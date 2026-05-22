<?php
$pageTitle = 'HASNA FARM - Visite de la ferme';
$galleryImages = [];
$galleryDirectory = __DIR__ . '/../assets/images/webp/visite-gallery';

foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
    foreach (glob($galleryDirectory . '/*.' . $extension) ?: [] as $file) {
        $galleryImages[] = '../assets/images/webp/visite-gallery/' . basename($file);
    }
}

sort($galleryImages);

$animalImageNames = [
    'visite-09.webp',
    'visite-11.webp',
    'visite-14.webp',
    'visite-19.webp',
    'visite-35.webp',
    'visite-41.webp',
    'visite-34.webp',
    'visite-21.webp',
    'visite-23.webp',
    'visite-30.webp',
    'visite-31.webp',
    'visite-33.webp',
    'visite-39.webp',
    'visite-43.webp',
    'visite-48.webp',
];
$animalImages = [];

foreach ($animalImageNames as $imageName) {
    $imagePath = '../assets/images/webp/visite-gallery/' . $imageName;

    if (file_exists($galleryDirectory . '/' . $imageName)) {
        $animalImages[] = $imagePath;
    }
}

$animalHighlightImages = array_slice($animalImages, 0, 10);
$nonAnimalImages = array_values(array_filter($galleryImages, fn($image) => !in_array($image, $animalImages, true)));
$featuredImages = array_slice($nonAnimalImages ?: $galleryImages, 0, 5);
$routeImages = array_slice($nonAnimalImages, 5, 3);
$galleryPreviewLimit = 8;
$routeStops = [
    [
        'title' => 'Arrivée et accueil',
        'text' => 'Première immersion dans le lieu, les allées et les espaces naturels de HASNA FARM.',
        'image' => $routeImages[0] ?? $nonAnimalImages[0] ?? $galleryImages[0] ?? '../assets/images/webp/root/visit-horse-cover.webp',
    ],
    [
        'title' => 'Parcours découverte',
        'text' => 'Une balade visuelle entre les zones de visite, la nature, les activités et les coins photo.',
        'image' => $routeImages[1] ?? $nonAnimalImages[1] ?? $galleryImages[1] ?? '../assets/images/webp/root/service-farm-visit-real.webp',
    ],
    [
        'title' => 'Ambiance sur place',
        'text' => 'Des images pour aider le visiteur à se projeter avant même d’arriver à la ferme.',
        'image' => $routeImages[2] ?? $nonAnimalImages[2] ?? $galleryImages[2] ?? '../assets/images/webp/root/hero-farm-aerial.webp',
    ],
];
$usedSectionImages = array_merge($animalImages, $featuredImages, array_column($routeStops, 'image'));
$galleryDisplayImages = array_values(array_filter($galleryImages, fn($image) => !in_array($image, $usedSectionImages, true)));

if (!$galleryDisplayImages) {
    $galleryDisplayImages = $galleryImages;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="Visitez la ferme HASNA FARM à Lubumbashi : animaux, balade, photos et découverte du cadre naturel sur la Route Kasenga.">
    <meta name="keywords" content="visite ferme Lubumbashi, animaux, HASNA FARM, Route Kasenga, sortie famille, RD Congo">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="page-header virtual-header farm-visit-header visit-gallery-header">
        <nav class="nav-bar" aria-label="Navigation principale">
            <a class="brand" href="../index.php">HASNA FARM</a>
            <div class="nav-links">
                <a href="../index.php#services">Services</a>
                <a href="../index.php#gallery">Instagram</a>
                <a href="../index.php#localisation">Localisation</a>
            </div>
        </nav>

        <section class="page-title virtual-title">
            <p class="eyebrow">Visite de la ferme</p>
            <h1>Explorez HASNA FARM en images</h1>
            <p>Une galerie vivante pour découvrir les chemins, les espaces, les animaux et l’ambiance du lieu avant votre venue.</p>
        </section>
    </header>

    <main>
        <?php if ($animalImages): ?>
            <section class="section animal-highlight-section">
                <div class="animal-highlight-copy">
                    <p class="eyebrow">Rencontre animale</p>
                    <h2>Le moment qui captive les visiteurs</h2>
                    <p>Chevaux, chameaux, animaux de ferme et scènes naturelles donnent à la visite un côté vivant, photo-friendly et facile à partager.</p>
                </div>

                <div class="animal-highlight-grid" aria-label="Photos animalières HASNA FARM">
                    <?php foreach ($animalHighlightImages as $index => $image): ?>
                        <figure class="animal-highlight-card <?php echo $index === 0 ? 'is-main' : ''; ?>">
                            <img src="<?php echo htmlspecialchars($image); ?>" alt="Animal à HASNA FARM <?php echo htmlspecialchars((string) ($index + 1)); ?>" loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>">
                            <?php if ($index === 0): ?>
                                <figcaption>Une visite vivante, pensée pour émerveiller et créer des souvenirs.</figcaption>
                            <?php endif; ?>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <section class="section farm-visit-intro-section">
            <div class="farm-visit-intro-copy">
                <p class="eyebrow">Galerie immersive</p>
                <h2>Approchez l’ambiance de la ferme</h2>
                <p>Cette partie montre le cadre, les chemins et l’ambiance générale sans répéter les images animalières déjà présentées au-dessus.</p>
            </div>

            <div class="farm-feature-grid" aria-label="Photos principales de la visite">
                <?php foreach ($featuredImages as $index => $image): ?>
                    <figure class="farm-feature-card <?php echo $index === 0 ? 'is-large' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($image); ?>" alt="Aperçu visite HASNA FARM <?php echo htmlspecialchars((string) ($index + 1)); ?>" loading="<?php echo $index === 0 ? 'eager' : 'lazy'; ?>">
                    </figure>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section farm-route-section">
            <div class="section-heading">
                <p class="eyebrow">Parcours</p>
                <h2>Se projeter dans la visite</h2>
                <p>Quelques étapes simples pour comprendre l’expérience avant de venir sur place.</p>
            </div>

            <div class="farm-route-grid">
                <?php foreach ($routeStops as $index => $stop): ?>
                    <article class="farm-route-card">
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

        <section class="section farm-gallery-section compact-gallery-section">
            <div class="section-heading compact-gallery-heading">
                <div>
                    <p class="eyebrow">Photos</p>
                    <h2>Un aperçu clair de la visite</h2>
                    <p>Une sélection courte vous présente la ferme sans allonger la page. Les autres photos restent disponibles si vous voulez explorer davantage.</p>
                </div>
                <span class="gallery-count-pill"><?php echo count($galleryDisplayImages); ?> photos · glissez</span>
            </div>

            <div class="farm-masonry-gallery compact-gallery" data-compact-gallery>
                <?php foreach ($galleryDisplayImages as $index => $image): ?>
                    <figure class="farm-gallery-item compact-gallery-item size-<?php echo ($index % 7) + 1; ?> <?php echo $index >= $galleryPreviewLimit ? 'is-gallery-extra' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($image); ?>" alt="Photo visite HASNA FARM <?php echo htmlspecialchars((string) ($index + 1)); ?>" loading="lazy">
                    </figure>
                <?php endforeach; ?>
            </div>
            <?php if (count($galleryDisplayImages) > $galleryPreviewLimit): ?>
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
                <p>Visite de la ferme, restaurant, détente, événements et hébergement.</p>
            </div>
            <div>
                <h2>Visite</h2>
                <ul>
                    <li>Galerie réelle</li>
                    <li>Parcours découverte</li>
                    <li>Ambiance du lieu</li>
                </ul>
            </div>
            <div>
                <h2>Actions</h2>
                <ul>
                    <li><a href="../index.php#services">Retour services</a></li>
                    <li><a href="https://www.instagram.com/hasna_farm_officiel/" target="_blank" rel="noopener">Instagram officiel</a></li>
                </ul>
            </div>
        </div>
    </footer>

    <script src="../assets/js/app.js"></script>
</body>
</html>
