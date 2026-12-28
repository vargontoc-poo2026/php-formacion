<?php

declare(strict_types=1);

require_once __DIR__ . '/controllers/PracticeController.php';
$router->get('/practices', 'showPractices');
$path = __DIR__ . '/content';

$folders = glob($path . '/practica-*', GLOB_ONLYDIR) ?: [];
foreach ($folders as $folder) {
    $name = basename($folder);

    if (!preg_match('/^practica-\d+$/', $name))
        continue;

    $router->get('/practices/' . $name, fn() => showPractice($name));
    foreach (['practicas'] as $category) {
        register_file_routes(
            $router,
            '/practices/' . $name . '/' . $category,
            $folder . '/' . $category
        );
    }
}
