<?php
require_once __DIR__ . '/config/constants.php';
$titulo = 'La Bahia · Reserva de mesa';

// Patrón PRG: el POST inválido redirige aquí con los datos en flash.
$flash = flash_get('member_form');
$values = $flash['values'] ?? [];
$errors = $flash['errors'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<?php
component('header', [
    'title' => $titulo,
    'styles' => ['/global.css', '/apps/application-01.css']
])
?>

<body>
    <div class="tarjeta">
        <div class="cabecera">
            <span>RESTAURANTE - SANTANDER</span>
            <h3>La Bahia - Reserva de mesa</h3>
        </div>

        <?php if ($errors !== []): ?>
            <p class="aviso aviso--warn">Revisa los campos marcados antes de continuar.</p>
        <?php endif; ?>

        <form action="reserva.php" method="post" novalidate>
            <div class="rejilla">
                <?php component('form-input', [
                    'type' => 'text',
                    'name' => 'cliente',
                    'label' => 'Nombre y apellidos *',
                    'class' => 'campo completo',
                    'value' => $values[F_CLIENTE] ?? '',
                    'error' => $errors[F_CLIENTE] ?? '',
                    'placeholder' => 'Ej.: Marta Ríos',
                    'required' => true,
                ]); ?>

                <?php component('form-input', [
                    'type' => 'email',
                    'name' => 'correo',
                    'label' => 'Correo electrónico',
                    'class' => 'campo',
                    'value' => $values['correo'] ?? '',
                    'error' => $errors['correo'] ?? '',
                    'placeholder' => 'marta@correo.es',
                    'required' => true,
                ]); ?>

                <?php component('form-input', [
                    'type' => 'tel',
                    'name' => 'movil',
                    'label' => 'Teléfono de contacto *',
                    'class' => 'campo',
                    'value' => $values['movil'] ?? '',
                    'error' => $errors['movil'] ?? '',
                    'placeholder' => '600 123 456',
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
                    'value' => $values[F_HORA_RESERVA] ?? OPTS_HORAS['T7'],
                    'error' => $errors[F_HORA_RESERVA] ?? '',
                    'options' => OPTS_HORAS,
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
                    'max' => 8,
                    'required' => true,
                ]); ?>


                <?php component('form-input', [
                    'type' => 'radio',
                    'name' => F_ZONA,
                    'label' => 'Zona',
                    'class' => 'campo',
                    'value' => $values[F_ZONA] ?? OPTS_ZONE['IN'],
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
                    'rows' => 3,
                ]); ?>
            </div>

            <button type="submit" class="boton--bloque">Solicitar reserva</button>
        </form>

    </div>
</body>

</html>