<?php
require_once __DIR__ . '/config/constants.php';
$titulo = 'La Bahía · Reserva de mesa';

// Patrón PRG: el POST inválido redirige aquí con los datos en flash.
$flash = flash_get('member_form');
$values = $flash['values'] ?? [];
$errors = $flash['errors'] ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<?php
component('header', [
    'title' => $titulo,
    'styles' => ['/global.css', '/apps/application-01.css']
])
?>

<body>
    <main class="tarjeta tarjeta--app">
        <header class="cabecera">
            <div class="cabecera__texto">
                <span class="cabecera__eyebrow">Restaurante · Santander</span>
                <h1>La Bahía · Reserva de mesa</h1>
                <span class="cabecera__subtitulo">Paseo de Pereda, 24 · Cocina marinera y de temporada</span>
            </div>
            <span class="cabecera__etiqueta">Reserva online</span>
        </header>

        <div class="tarjeta__cuerpo">
            <p class="intro">Rellena el siguiente formulario para solicitar tu mesa. Al pulsar el botón verás tu comprobante de reserva.</p>

            <?php if ($errors !== []): ?>
                <p class="aviso aviso--error">Revisa los campos marcados antes de continuar.</p>
            <?php endif; ?>

            <form action="reserva.php" method="post" novalidate>
                <div class="rejilla">
                    <?php component('form-input', [
                        'type' => 'text',
                        'name' => F_CLIENTE,
                        'label' => 'Nombre y apellidos *',
                        'class' => 'campo completo',
                        'value' => $values[F_CLIENTE] ?? '',
                        'error' => $errors[F_CLIENTE] ?? '',
                        'placeholder' => 'Ej.: Laura Gómez Pérez',
                        'required' => true,
                    ]); ?>

                    <?php component('form-input', [
                        'type' => 'email',
                        'name' => 'correo',
                        'label' => 'Correo electrónico *',
                        'class' => 'campo',
                        'value' => $values['correo'] ?? '',
                        'error' => $errors['correo'] ?? '',
                        'placeholder' => 'Ej.: laura.gomez@correo.es',
                        'required' => true,
                    ]); ?>

                    <?php component('form-input', [
                        'type' => 'tel',
                        'name' => 'movil',
                        'label' => 'Teléfono de contacto *',
                        'class' => 'campo',
                        'value' => $values['movil'] ?? '',
                        'error' => $errors['movil'] ?? '',
                        'placeholder' => 'Ej.: 612 345 678',
                        'required' => true,
                    ]); ?>

                    <?php component('form-input', [
                        'type' => 'date',
                        'name' => F_FECHA_RESERVA,
                        'label' => 'Fecha de la reserva *',
                        'class' => 'campo',
                        'value' => $values[F_FECHA_RESERVA] ?? '',
                        'error' => $errors[F_FECHA_RESERVA] ?? '',
                        'required' => true,
                    ]); ?>

                    <?php component('select', [
                        'name' => F_HORA_RESERVA,
                        'label' => 'Hora *',
                        'class' => 'campo',
                        'value' => $values[F_HORA_RESERVA] ?? 'T1',
                        'error' => $errors[F_HORA_RESERVA] ?? '',
                        'options' => OPTS_HORAS,
                        'isNullable' => false,
                        'required' => true,
                    ]); ?>

                    <?php component('form-input', [
                        'type' => 'number',
                        'name' => F_COMENSALES,
                        'label' => 'Número de comensales *',
                        'class' => 'campo',
                        'value' => $values[F_COMENSALES] ?? '2',
                        'error' => $errors[F_COMENSALES] ?? '',
                        'min' => 1,
                        'max' => 12,
                        'required' => true,
                    ]); ?>

                    <?php component('form-input', [
                        'type' => 'radio',
                        'name' => F_ZONA,
                        'label' => 'Zona preferida *',
                        'class' => 'campo',
                        'value' => $values[F_ZONA] ?? 'IN',
                        'error' => $errors[F_ZONA] ?? '',
                        'options' => OPTS_ZONE,
                        'required' => true,
                    ]); ?>

                    <?php component('textarea', [
                        'name' => 'comentario',
                        'label' => 'Peticiones especiales o alergias',
                        'class' => 'campo completo',
                        'value' => $values['comentario'] ?? '',
                        'error' => $errors['comentario'] ?? '',
                        'placeholder' => 'Ej.: Mesa tranquila cerca de la ventana, alergias o intolerancias...',
                        'rows' => 3,
                    ]); ?>
                </div>

                <button type="submit" class="boton--bloque">Solicitar reserva</button>
            </form>
        </div>

        <footer class="tarjeta__pie">
            <span>Horario: Martes a Domingo · 13:00–16:00 y 20:00–23:30</span>
            <span>Tel. 942 00 11 22</span>
        </footer>
    </main>
</body>

</html>
