<?php

declare(strict_types=1);

const PRACTICAS_PATH = __DIR__ . '/../content';

function showPractices(): void
{
    $catalog = Catalog::load('practicas');
    $practicas = [];

    foreach ($catalog as $name => $practice) {
        if (!preg_match('/^practica-\d+$/', $name))
            continue;

        $practicas[$name] = $practice['title'] ?? $name;
    }

    natsort($practicas);

    View::render('apps/practices/views/index', [
        'title' => 'Prácticas',
        'practicas' => $practicas
    ], [
        '/apps/classes.css'
    ]);
}

function showPractice(string $name): void
{
    $catalog = Catalog::load('practicas');
    $practica = $catalog[$name] ?? null;

    if ($practica === null) {

        return;
    }

    View::render('apps/practices/views/detail', [
        'title' => $practica['title'],
        'name' => $name,
        'contents' => [
            'practicas' => $practica['practicas'] ?? []
        ]
    ], [
        '/apps/classes.css'
    ]);
}
