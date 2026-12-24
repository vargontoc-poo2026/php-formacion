<?php
const OPT_ZONAS = [
    "CANT" => "Cantabria (3,50 €)",
    "PENIN" => "Península (6,00 €)",
    "ISL" => "Baleares / Canarias"
];

const OPT_MEMBERS = [
    "no" => "No",
    "si" => "Sí (gratis desde 30 €)"
];

$error = "";
$titulo = "Cantabria Express · Gastos de envío";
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
                <span class="cabecera__eyebrow">Cantabria Express · Envíos</span>
                <h1>Cantabria Express · Gastos de envío</h1>
                <span class="cabecera__subtitulo">Consulta las condiciones de envío según la zona y si eres socio</span>
            </div>
            <span class="cabecera__etiqueta">Práctica</span>
        </header>

        <div class="tarjeta__cuerpo">
            <p class="intro">Selecciona la zona de entrega e indica si eres socio para calcular los gastos de envío.</p>

            <?php if ($error !== ""): ?>
                <p class="aviso aviso--error"><?= e($error) ?></p>
            <?php endif; ?>

            <form class="formulario" method="post">
                <div class="rejilla">
                    <?php component('select', [
                        'name' => 'zone',
                        'label' => 'Zona *',
                        'class' => 'campo',
                        'value' => 'CANT',
                        'error' => '',
                        'options' => OPT_ZONAS,
                        'isNullable' => false,
                        'required' => true,
                    ]); ?>

                    <?php component('form-input', [
                        'type' => 'radio',
                        'name' => 'member',
                        'label' => '¿Eres socio? *',
                        'class' => 'campo',
                        'value' => 'no',
                        'error' => '',
                        'options' => OPT_MEMBERS,
                        'required' => true,
                    ]); ?>
                </div>

                <button type="submit" class="boton--bloque">Calcular gastos de envío</button>
            </form>
        </div>

        <footer class="tarjeta__pie">
            <span>Cantabria Express · Santander</span>
            <span>Práctica de formularios con PHP</span>
        </footer>
    </main>
</body>

</html>
