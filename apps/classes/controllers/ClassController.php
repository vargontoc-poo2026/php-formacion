<?php

declare(strict_types=1);

const CLASSES_PATH = __DIR__ . '/../content';

function showClasses(): void
{
    $catalog = Catalog::load('clases');
    $clases = [];

    foreach ($catalog as $name => $class) {
        if (!preg_match('/^clase-\d+$/', $name)) {
            continue;
        }

        $clases[$name] = $class['title'] ?? $name;
    }

    natsort($clases);

    View::render('apps/classes/views/index', [
        'title' => 'Clases',
        'clases' => $clases
    ], [
        '/apps/classes.css'
    ]);
}

function getClassCatalog(string $classPath): array
{
    $catalog = [];
    foreach (['teoria', 'ejercicios'] as $category) {
        $categoryPath = $classPath . '/' . $category;
        $catalog[$category] = [];

        if (!is_dir($categoryPath)) {
            continue;
        }

        $catalogFile = $categoryPath . '/catalog.php';

        if (is_file($catalogFile)) {
            $entries = require $catalogFile;
            if (is_array($entries)) {
                foreach ($entries as $entry) {
                    $catalog[$category][] = $entry;
                }
            }
        }

        $folders = glob($categoryPath . '/*', GLOB_ONLYDIR);
        foreach ($folders as $folder) {
            $manifest = $folder . '/exercise.php';
            if (!is_file($manifest)) {
                continue;
            }
            $entry = require $manifest;

            if (!is_array($entry)) {
                continue;
            }

            $entry['entry'] = basename($folder) . '/' . ($entry['entry'] ?? 'index.php');
            $catalog[$category][] = $entry;
        }
    }
    return $catalog;
}



function showClass(string $className): void
{
    $catalog = Catalog::load('clases');
    $class = $catalog[$className] ?? null;

    if ($class === null) {
        http_response_code(404);
        View::render('apps/classes/views/not-found', [
            'title' => 'Clase no encontrada',
            'className' => $className
        ], [
            '/apps/classes.css'
        ]);
        return;
    }

    View::render('apps/classes/views/detail',  [
        'title' => $class['title'],
        'className' => $className,
        'contents' => [
            "teoria" => $class['teoria'] ?? [],
            "ejercicios" => $class['ejercicios'] ?? []
        ]
    ], [
        '/apps/classes.css'
    ]);
}
