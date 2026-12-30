<?php

require_once __DIR__ . '/controllers/AgendaController.php';

$controller = new AgendaController();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    if (isset($_GET['filter'])) {
        $controller->filter($_GET['filter'] ?? '');
    } else {
        $controller->index();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $controller->crearContacto($_POST);
}
