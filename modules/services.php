<?php
function get_fallback_services(): array
{
    return [
        [
            'name' => 'Visite de la ferme',
            'description' => 'Une balade pour découvrir les animaux, les espaces verts et les coins photo de HASNA FARM.',
            'price' => 10.00,
            'image' => 'assets/images/webp/root/service-farm-visit-real.webp',
        ],
        [
            'name' => 'Restaurant',
            'description' => 'Un cadre convivial pour partager un repas en famille, entre amis ou après une visite.',
            'price' => 25.00,
            'image' => 'assets/images/webp/root/service-restaurant-real.webp',
        ],
        [
            'name' => 'Piscine & détente',
            'description' => 'Une pause fraîcheur pour se détendre, nager et profiter d’un moment simple au calme.',
            'price' => 15.00,
            'image' => 'assets/images/webp/root/service-pool-real.webp',
        ],
        [
            'name' => 'Événements privés',
            'description' => 'Un lieu naturel pour anniversaires, rencontres familiales et journées privées.',
            'price' => 100.00,
            'image' => 'assets/images/webp/root/service-events-real.webp',
        ],
        [
            'name' => 'Hébergement (bungalows)',
            'description' => 'Des bungalows et espaces lounge pour prolonger la sortie et rester plus longtemps sur place.',
            'price' => 80.00,
            'image' => 'assets/images/webp/root/service-bungalows-real.webp',
        ],
    ];
}

function get_service_images(): array
{
    $images = [];
    foreach (get_fallback_services() as $service) {
        $images[$service['name']] = $service['image'];
    }

    return $images;
}

function get_services(?PDO $pdo = null): array
{
    $fallbackServices = get_fallback_services();
    $fallbackServices = array_map(static function (array $service, int $index): array {
        $service['id'] = $index + 1;
        return $service;
    }, $fallbackServices, array_keys($fallbackServices));

    if (!$pdo) {
        return $fallbackServices;
    }

    try {
        $statement = $pdo->query('SELECT id, name, description, price FROM services ORDER BY id ASC');
        $services = $statement->fetchAll();
        $serviceImages = get_service_images();

        if (!$services) {
            return $fallbackServices;
        }

        return array_map(static function (array $service) use ($serviceImages): array {
            $service['image'] = $serviceImages[$service['name']] ?? 'assets/images/hero-farm.svg';
            return $service;
        }, $services);
    } catch (Throwable $exception) {
        return $fallbackServices;
    }
}

function get_service_names(array $services): array
{
    return array_map(static fn(array $service): string => $service['name'], $services);
}






