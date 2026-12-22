<?php

declare(strict_types=1);
require_once __DIR__ . '/controllers/ReservaController.php';
require_once __DIR__ . '/config/constants.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: index.php');
}

$resultado = validateReserva($_POST);

if (!$resultado['valid']) {
    flash_set('member_form', [
        'values' => $resultado['values'],
        'errors' => $resultado['errors'],
    ]);

    header('Location: index.php', true, 303);
    exit;
}

$values = $resultado['values'];
$titulo = 'La Bahia - Comprobante';

?>

<!DOCTYPE html>
<html lang="en">

<?php component('header', [
    'title' => $titulo,
    'styles' => ['/global.css', '/apps/application-01.css'],
]); ?>

<body>
    <div class="tarjeta">
        <h1>¡Gracias por la reserva, <?= e($values['cliente']) ?>!</h1>

        <div class="cabecera">
            <span>RESTAURANTE - SANTANDER</span>
            <h3>La Bahia - Reserva de mesa</h3>
        </div>


        <div class="contenedor">
            <div class="ficha">
                <span><strong>DATOS DE LA RESERVA</strong></span>
                <p><strong>Correo:</strong> <?= e($values[F_FECHA_RESERVA]) ?></p>
                <p><strong>Correo:</strong> <?= e($values[F_HORA_RESERVA]) ?></p>
                <p><strong>Correo:</strong> <?= e($values['comensales']) ?></p>
                <p><strong>Correo:</strong> <?= e($values[F_ZONA]) ?></p>
            </div>

            <div class="ficha">
                <span><strong>DATOS DE CONTACTO</strong></span>
                <p><strong>Titular:</strong> <?= e($values['cliente']) ?></p>
                <p><strong>Correo:</strong> <?= e($values['correo']) ?></p>
                <p><strong>Telefono:</strong> <?= e($values['movil']) ?></p>

            </div>
        </div>

        <div class="ficha">
            <span><strong>PETICIONES ESPECIALES Y ALERGIAS</strong></span>
            <p><?= e($values['comment']) ?></p>
        </div>

        <a class="boton-volver" href="index.php">Hacer otra reserva</a>
    </div>
</body>

</html>