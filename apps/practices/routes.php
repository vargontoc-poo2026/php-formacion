<?php

$router->get('/practices', function (): void {
    View::render('apps/practices/views/index', [
        'title' => 'Prácticas',
    ]);
});
