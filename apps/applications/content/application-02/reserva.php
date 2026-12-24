<?php

declare(strict_types=1);
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/controllers/ReservaController.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: index.php');
    exit;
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
$titulo = 'La Bahía · Comprobante de reserva';
$horaTexto = OPTS_HORAS[$values[F_HORA_RESERVA]] ?? $values[F_HORA_RESERVA];
$hora = trim(explode('·', $horaTexto)[0]);
$zona = OPTS_ZONE[$values[F_ZONA]] ?? $values[F_ZONA];
$peticiones = trim($values['comentario'] ?? '');
?>

<!DOCTYPE html>
<html lang="es">

<?php component('header', [
    'title' => $titulo,
    'styles' => ['/global.css', '/apps/application-01.css'],
]); ?>

<body>
    <main class="tarjeta tarjeta--app">
        <header class="cabecera">
            <div class="cabecera__texto">
                <span class="cabecera__eyebrow">Restaurante · Santander</span>
                <h1>La Bahía · Comprobante de reserva</h1>
                <span class="cabecera__subtitulo">Paseo de Pereda, 24 · Cocina marinera y de temporada</span>
            </div>
            <span class="cabecera__etiqueta">Solicitud enviada</span>
        </header>

        <div class="tarjeta__cuerpo">
            <span class="estado-ok">✓ Solicitud registrada correctamente</span>

            <h2 class="titulo-resumen">¡Gracias por tu reserva, <?= e($values[F_CLIENTE]) ?>!</h2>
            <p class="intro">Hemos recibido tu petición de mesa en Restaurante La Bahía. Comprueba que todos los datos son correctos:</p>

            <div class="fichas-grid">
                <section class="ficha">
                    <span class="ficha__titulo">Datos de la reserva</span>
                    <p><span>Fecha</span><strong><?= e($values[F_FECHA_RESERVA]) ?></strong></p>
                    <p><span>Hora</span><strong><?= e($hora) ?></strong></p>
                    <p><span>Comensales</span><strong><?= e($values[F_COMENSALES]) ?> personas</strong></p>
                    <p><span>Zona elegida</span><strong><?= e($zona) ?></strong></p>
                </section>

                <section class="ficha">
                    <span class="ficha__titulo">Datos de contacto</span>
                    <p><span>Titular</span><strong><?= e($values[F_CLIENTE]) ?></strong></p>
                    <p><span>Correo</span><strong><?= e($values['correo']) ?></strong></p>
                    <p><span>Teléfono</span><strong><?= e($values['movil']) ?></strong></p>
                </section>
            </div>

            <section class="ficha">
                <span class="ficha__titulo">Peticiones especiales y alergias</span>
                <p class="ficha__texto"><?= e($peticiones !== '' ? $peticiones : 'Sin peticiones especiales.') ?></p>
            </section>

            <p class="aviso aviso--warn"><strong>Aviso:</strong> Esta pantalla muestra el resumen de tu solicitud. Si necesitas cambiar algún dato, vuelve al formulario y envía una nueva petición.</p>

            <a class="boton-volver" href="index.php">← Hacer otra reserva</a>
        </div>

        <footer class="tarjeta__pie">
            <span>Restaurante La Bahía · Santander</span>
            <span>Comprobante generado con PHP</span>
        </footer>
    </main>
</body>

</html>
