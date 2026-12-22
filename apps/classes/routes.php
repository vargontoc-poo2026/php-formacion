<?php
declare(strict_types=1);

require_once __DIR__ . '/controllers/ClassController.php';

$router->get('/classes', 'showClasses');
$classPath = __DIR__ . '/content';

$folders = glob($classPath . '/clase-*', GLOB_ONLYDIR) ?: [];

foreach ($folders as $folder) {
    $className = basename($folder);

    if (!preg_match('/^clase-\d+$/', $className)) {
        continue;
    }

    $router->get('/classes/' . $className, fn() => showClass($className));

    foreach (['ejercicios', 'teoria'] as $category) {
        register_file_routes(
            $router,
            '/classes/' . $className . '/' . $category,
            $folder . '/' . $category
        );
    }
}
