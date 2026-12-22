<?php
declare(strict_types=1);

require_once __DIR__ . '/controllers/AppsController.php';

$router->get('/applications', 'showApps');
$appPath = __DIR__ . '/content';

$folders = glob($appPath . '/application-*', GLOB_ONLYDIR) ?: [];

foreach ($folders as $folder) {
    $appName = basename($folder);

    if (!preg_match('/^application-\d+$/', $appName)) {
        continue;
    }

    register_file_routes($router, '/applications/' . $appName, $folder);
}
