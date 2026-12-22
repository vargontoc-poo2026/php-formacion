<?php
declare(strict_types=1);

function showHome() : void {
    
    View::render('apps/home/views/index', [
        'title' => 'Inicio - Multi-App PHP',
        'welcome'  => 'Bienvenido a Multi-App'
    ], [
        '/apps/home.css'
    ]);
}
