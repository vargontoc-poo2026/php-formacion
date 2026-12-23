<?php
const OPT_ZONAS = [
    "CANT" => "Cantabria (3,50 €)",
    "PENIN" => "Península (6,00 €)",
    "ISL" => "Baleares / Canarias"
];

const OPT_MEMBERS = [
    "no" => "No",
    "si" => "Si (gratis desde 30 €)"
];

$error = "";
$titulo = "Cantabria Express - Gastos de envio"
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
        <h1><?= $titulo ?></h1>

        <form class="formulario" method="post">
            <?php component('select', [
                'name' => 'zone',
                'label' => 'Zona *',
                'class' => 'campo',
                'value' => '',
                'error' =>  '',
                'options' => OPT_ZONAS,
                'required' => true,
            ]); ?>
            <?php component('form-input', [
                'type' => 'radio',
                'name' => 'member',
                'label' => '¿Eres socio?',
                'class' => 'campo',
                'value' => '',
                'error' => '',
                'options' => OPT_MEMBERS,
                'required' => true,
            ]); ?>
        </form>
    </div>

</body>

</html>