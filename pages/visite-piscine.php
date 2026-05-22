<?php
$pageTitle = 'HASNA FARM - Piscine et détente';
$galleryImages = [];
$galleryDirectory = __DIR__ . '/../assets/images/webp/pool-gallery';

foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
    foreach (glob($galleryDirectory . '/*.' . $extension) ?: [] as $file) {
        $galleryImages[] = '../assets/images/webp/pool-gallery/' . basename($file);
    }
}

sort($galleryImages);
$galleryPreviewLimit = 5;

$guideStops = [
    [
        'id' => 'arrivee',
        'title' => 'Arrivée à l’espace détente',
        'image' => $galleryImages[0] ?? '../assets/images/webp/root/service-pool-real.webp',
        'text' => 'Découvrez l’espace piscine dès l’arrivée, avec une ambiance fraîche et agréable.',
    ],
    [
        'id' => 'piscine',
        'title' => 'Piscine',
        'image' => $galleryImages[2] ?? '../assets/images/webp/root/service-pool-real.webp',
        'text' => 'Profitez d’un bassin lumineux pour vous rafraîchir et passer un moment simple en famille.',
    ],
    [
        'id' => 'detente',
        'title' => 'Zone de détente',
        'image' => $galleryImages[1] ?? '../assets/images/webp/root/service-pool-real.webp',
        'text' => 'Installez-vous autour de la piscine et profitez du calme du cadre naturel.',
    ],
    [
        'id' => 'pause',
        'title' => 'Pause fraîcheur',
        'image' => $galleryImages[3] ?? '../assets/images/webp/root/service-pool-real.webp',
        'text' => 'Prolongez la détente avec une boisson, un repas ou une balade sur le site.',
    ],
    [
        'id' => 'famille',
        'title' => 'Moment en famille',
        'image' => $galleryImages[4] ?? '../assets/images/webp/root/service-pool-real.webp',
        'text' => 'Un espace pensé pour partager une journée agréable entre proches.',
    ],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="Découvrez la piscine et les espaces détente de HASNA FARM à Lubumbashi, Route Kasenga. Une sortie fraîche en famille ou entre amis.">
    <meta name="keywords" content="piscine Lubumbashi, détente, HASNA FARM, Route Kasenga, sortie famille, RD Congo">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="page-header virtual-header pool-header pool-gallery-header">
        <nav class="nav-bar" aria-label="Navigation principale">
            <a class="brand" href="../index.php">HASNA FARM</a>
            <div class="nav-links">
                <a href="../index.php#services">Services</a>
                <a href="../index.php#localisation">Localisation</a>
            </div>
        </nav>

        <section class="page-title virtual-title">
            <p class="eyebrow">Piscine & détente</p>
            <h1>Une pause fraîcheur à HASNA FARM</h1>
            <p>Découvrez l’espace piscine avec de vraies photos du lieu avant de venir profiter du calme et de l’ambiance naturelle.</p>
        </section>
    </header>

    <main>
        <section class="section virtual-tour-section">
            <div class="virtual-tour-layout">
                <aside class="guide-panel">
                    <p class="eyebrow">Aperçu</p>
                    <h2>Explorez l’espace détente</h2>
                    <p>Choisissez une étape pour visualiser l’expérience piscine.</p>
                    <div class="guide-buttons" role="tablist" aria-label="Étapes de visite piscine">
                        <?php foreach ($guideStops as $index => $stop): ?>
                            <button class="guide-button <?php echo $index === 0 ? 'is-active' : ''; ?>" type="button" data-guide-target="<?php echo htmlspecialchars($stop['id']); ?>">
                                <?php echo htmlspecialchars((string) ($index + 1)); ?>. <?php echo htmlspecialchars($stop['title']); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </aside>

                <div class="guide-scenes">
                    <?php foreach ($guideStops as $index => $stop): ?>
                        <article class="guide-scene <?php echo $index === 0 ? 'is-active' : ''; ?>" id="<?php echo htmlspecialchars($stop['id']); ?>" data-guide-scene="<?php echo htmlspecialchars($stop['id']); ?>">
                            <img src="<?php echo htmlspecialchars($stop['image']); ?>" alt="<?php echo htmlspecialchars($stop['title']); ?>">
                            <div class="guide-scene-content">
                                <p class="eyebrow">Étape <?php echo htmlspecialchars((string) ($index + 1)); ?></p>
                                <h2><?php echo htmlspecialchars($stop['title']); ?></h2>
                                <p><?php echo htmlspecialchars($stop['text']); ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section virtual-photo-section compact-gallery-section">
            <div class="section-heading compact-gallery-heading">
                <div>
                    <p class="eyebrow">Photos détente</p>
                    <h2>Ambiance piscine</h2>
                    <p>Glissez les photos pour découvrir l’espace piscine sans allonger la page.</p>
                </div>
                <span class="gallery-count-pill"><?php echo count($galleryImages); ?> photos · glissez</span>
            </div>
            <div class="farm-masonry-gallery pool-masonry-gallery compact-gallery" data-compact-gallery>
                <?php foreach ($galleryImages as $index => $image): ?>
                    <figure class="farm-gallery-item compact-gallery-item size-<?php echo ($index % 7) + 1; ?> <?php echo $index >= $galleryPreviewLimit ? 'is-gallery-extra' : ''; ?>">
                        <img src="<?php echo htmlspecialchars($image); ?>" alt="Photo piscine HASNA FARM <?php echo htmlspecialchars((string) ($index + 1)); ?>" loading="lazy">
                    </figure>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <footer class="site-footer farm-footer">
        <div class="footer-grid">
            <div class="footer-brand-block">
                <a class="brand footer-brand" href="../index.php">HASNA FARM</a>
                <p>Piscine, détente, restaurant, visite de la ferme, événements et hébergement.</p>
            </div>
            <div>
                <h2>Détente</h2>
                <ul>
                    <li>Piscine</li>
                    <li>Repos en famille</li>
                    <li>Ambiance naturelle</li>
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
