<?php

declare(strict_types=1);

session_start();
const OPT_PROFILES = [
    'STUD' => 'Estudiante',
    'DEV' => 'Desarrollador/a',
    'DES' => 'Diseñador/a',
    'ADM' => 'Administrador/a'
];
const OPT_MODAL = ['PR' => 'Presencial', 'ONL' => 'Remoto'];

function isFieldEmpty(string $dato): bool
{
    return ($dato ?? '') === '';
}

function isFieldsEmpty(array $datos, array $fields): bool
{
    foreach ($fields as $field) {
        if (isFieldEmpty($datos[$field])) {
            return true;
        }
    }
    return false;
}

function isKeyArrayValid(array $key, array $validKeys)
{
    return array_key_exists($key, $validKeys);
}

function getLastId(): int
{
    $i = 0;
    foreach ($_SESSION['lista-asistentes'] as $asistente) {
        $n = $asistente['id'] ?? 0;
        if ($n > $i) {
            $i = $n;
        }
    }

    return $i;
}


function addAssistant(array $datos, string &$aviso): void
{
    if (isFieldsEmpty($datos, ['complete-name', 'email', 'center', 'mod', 'profile'])) {
        $aviso = 'Datos incorrectos';
        return;
    }

    if (!array_key_exists($datos['profile'], OPT_PROFILES) || !array_key_exists($datos['mod'], OPT_MODAL)) {
        $aviso = 'Datos incorrectos';
        return;
    }

    if (!isset($_SESSION['lista-asistentes'])) {
        $_SESSION['lista-asistentes'] = [];
    }

    $_SESSION['lista-asistentes'][] = [
        'id' => getLastId() + 1,
        'complete-name' => $datos['complete-name'],
        'email' => $datos['email'],
        'center' => $datos['center'],
        'profile' => OPT_PROFILES[$datos['profile']],
        'mod' => OPT_MODAL[$datos['mod']]
    ];
}


$aviso = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['addAssistant'])) {
        addAssistant($_POST, $aviso);
    }

    if (isset($_POST['clean-datos'])) {
        unset($_SESSION['lista-asistentes']);
    }
}



$titulo = "Santander Tech Day";
$asistentes = $_SESSION["lista-asistentes"] ?? [];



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
    <div class="tarjeta">
        <div class="cabecera">
            <span>EVENTO - SANTANDER</span>
            <h3>Santander Tech Day - Control de asistentes</h3>
            <span>Registro en puerta con almacenamiento temportal en sesiónPHP</span>
        </div>

        <?php if ($aviso !== ''): ?>
            <p class="aviso"><?= $aviso ?></p>
        <?php endif ?>

        <div class="formulario">
            <form class="fila-form" method="post">
                <h2>Nuevo Asistente</h2>
                <?php component('form-input', [
                    'type' => 'text',
                    'name' => 'complete-name',
                    'label' => 'Nombre*',
                    'class' => 'campo completo',
                    'value' => '',
                    'error' => '',
                    'placeholder' => 'Ej. Elemna Vargas Ruiz',
                    'required' => true,
                ]); ?>
                <?php component('form-input', [
                    'type' => 'email',
                    'name' => 'email',
                    'label' => 'Correo electrónico*',
                    'class' => 'campo',
                    'value' => '',
                    'error' => '',
                    'placeholder' => 'Ej. elena.vargas@tech.es',
                    'required' => true,
                ]); ?>

                <?php component('form-input', [
                    'type' => 'text',
                    'name' => 'center',
                    'label' => 'Empresa o centro*',
                    'class' => 'campo',
                    'value' => '',
                    'error' => '',
                    'placeholder' => 'Ej. ALPE Formación',
                    'required' => true,
                ]); ?>

                <?php component('select', [
                    'name' => 'profile',
                    'label' => 'Perfil profesional *',
                    'class' => 'campo',
                    'value' => '',
                    'error' =>  '',
                    'options' => OPT_PROFILES,
                    'required' => true,
                ]); ?>

                <?php component('form-input', [
                    'type' => 'radio',
                    'name' => 'mod',
                    'label' => 'Modalidad *',
                    'class' => 'campo',
                    'value' => '',
                    'error' => '',
                    'options' => OPT_MODAL,
                    'required' => true,
                ]); ?>

                <button type="submit" name="addAssistant">Registrar asistente</button>



            </form>

        </div>

        <div class="datos">
            <h2><?= "Asistentes guardados en esta sesión (" . count($asistentes) . ")" ?></h2>
            <form method="post">
                <button class="btn-rojo" type="submit" name="clean-datos">X Eliminar todos los datos</button>
            </form>

            <?php if (count($asistentes) === 0): ?>
                <h1>La sesion esta vacia</h1>
                <span>No queda ningun asistente guardado. Puedes volver a registrar nuevos datos desde el formulario</span>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre completo</th>
                            <th>Correo electronico</th>
                            <th>Empresa / Centro</th>
                            <th>Perfil</th>
                            <th>Modalidad</th>
                        </tr>
                    <tbody>
                        <tr>

                        </tr>
                    </tbody>
                    </thead>
                </table>
            <?php endif; ?>

        </div>
    </div>


</body>

</html>