<?php

declare(strict_types=1);
require_once __DIR__ . '/ej01-contacto.php';



session_start();


$error = '';

if (!isset($_SESSION['agenda'])) {
    $_SESSION['agenda'] = [];
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre =  trim($_POST['name'] ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $mail = trim($_POST['email'] ?? '');
    $tlf = trim($_POST['telefono']);

    if ($nombre === '' || $apellido === '' || $mail === '' || $tlf = '') {
        $error = 'Campos vacios';
    }



    if ($error === '') {
        var_dump('llego...');
        array_push($_SESSION['agenda'], new Contacto(
            email: $mail,
            apellido: $apellido,
            name: $nombre,
            telefono: $tlf
        ));
    }
}

$filter = '';
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $filter = $_GET['filter'] ?? '';
}

$resultado = $_SESSION['agenda'] ?? [];

if ($filter !== '') {
    $resultado = array_filter($resultado, function ($contacto) use ($filter) {
        return str_starts_with($contacto->name, $filter) || str_starts_with($contacto->apellido, $filter);
    });
}

$resultado = array_map(function ($contacto) {
    return "<li>{$contacto->name} {$contacto->apellido} - {$contacto->email} </li>";
}, $resultado);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php if ($error !== ''): ?>
        <p class="aviso"><?= $error ?></p>
    <?php endif; ?>

    <form action="" method="post">
        <div>
            <label for="name">Nombre</label>
            <input type="text" name="name" id="name" required>
        </div>

        <div>
            <label for="apellido">Apellido</label>
            <input type="text" name="apellido" id="apellido" required>
        </div>


        <div>
            <label for="email">Correo electronico:</label>
            <input type="email" name="email" id="email" required>
        </div>

        <div>
            <label for="telefono">Telefono:</label>
            <input type="tel" name="telefono" id="telefono">
        </div>

        <div>
            <button type="submit">Agregar a agenda</button>
        </div>
    </form>

    <div>
        <h2>Agenda</h2>
        <form action="" method="get">
            <div>
                <label for="filter">Buscar por nombre o apellido:</label>
                <input type="text" name="filter" id="filter">
            </div>
            <div>
                <button type="submit">Buscar</button>
            </div>
        </form>
        <ul>
            <?= implode('', $resultado) ?>
        </ul>
    </div>
</body>

</html>