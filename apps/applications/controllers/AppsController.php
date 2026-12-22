<?php
declare(strict_types=1);

function showApps(): void
{
    $catalog = Catalog::load('aplicaciones');

    $apps = [];
    foreach ($catalog as $name => $app) {
        if (!preg_match('/^application-\d+$/', $name)) {
            continue;
        }

        $app['name'] = $name;
        $app['entry'] = $name . '/' . ($app['entry'] ?? 'index.php');
        $apps[] = $app;
    }

    usort($apps, static fn(array $a, array $b): int => strnatcasecmp(
        $a['title'] ?? '',
        $b['title'] ?? ''
    ));

    View::render('apps/applications/views/index', [
        'title' => 'Aplicaciones',
        'apps' => $apps,
    ], [
        '/apps/applications.css',
    ]);
}
