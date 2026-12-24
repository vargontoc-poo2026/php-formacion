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
        if (isFieldEmpty($datos[$field] ?? '')) {
            return true;
        }
    }
    return false;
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
        $aviso = 'Datos incorrectos. Revisa todos los campos.';
        return;
    }

    if (!array_key_exists($datos['profile'], OPT_PROFILES) || !array_key_exists($datos['mod'], OPT_MODAL)) {
        $aviso = 'Datos incorrectos. Revisa todos los campos.';
        return;
    }

    if (!isset($_SESSION['lista-asistentes'])) {
        $_SESSION['lista-asistentes'] = [];
    }

    $_SESSION['lista-asistentes'][] = [
        'id' => getLastId() + 1,
        'complete-name' => trim((string) $datos['complete-name']),
        'email' => trim((string) $datos['email']),
        'center' => trim((string) $datos['center']),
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
$totalAsistentes = count($asistentes);
$resumenAsistentes = $totalAsistentes === 1 ? '1 asistente' : $totalAsistentes . ' asistentes';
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
                <span class="cabecera__eyebrow">Evento · Santander</span>
                <h1>Santander Tech Day</h1>
                <span class="cabecera__subtitulo">Control de asistentes · Registro en puerta con almacenamiento temporal en sesión PHP</span>
            </div>
            <span class="cabecera__etiqueta"><?= e($resumenAsistentes) ?></span>
        </header>

        <div class="tarjeta__cuerpo">
            <?php if ($aviso !== ''): ?>
                <p class="aviso aviso--error"><?= e($aviso) ?></p>
            <?php endif; ?>

            <h2 class="subtitulo-seccion">Nuevo asistente</h2>

            <form method="post">
                <div class="rejilla">
                    <?php component('form-input', [
                        'type' => 'text',
                        'name' => 'complete-name',
                        'label' => 'Nombre completo *',
                        'class' => 'campo completo',
                        'value' => '',
                        'error' => '',
                        'placeholder' => 'Ej.: Elena Vargas Ruiz',
                        'required' => true,
                    ]); ?>

                    <?php component('form-input', [
                        'type' => 'email',
                        'name' => 'email',
                        'label' => 'Correo electrónico *',
                        'class' => 'campo',
                        'value' => '',
                        'error' => '',
                        'placeholder' => 'Ej.: elena.vargas@tech.es',
                        'required' => true,
                    ]); ?>

                    <?php component('form-input', [
                        'type' => 'text',
                        'name' => 'center',
                        'label' => 'Empresa o centro *',
                        'class' => 'campo',
                        'value' => '',
                        'error' => '',
                        'placeholder' => 'Ej.: ALPE Formación',
                        'required' => true,
                    ]); ?>

                    <?php component('select', [
                        'name' => 'profile',
                        'label' => 'Perfil profesional *',
                        'class' => 'campo',
                        'value' => '',
                        'error' => '',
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
                </div>

                <button type="submit" name="addAssistant" class="boton--bloque">Registrar asistente</button>
            </form>

            <div class="seccion-titulo">
                <h2>Asistentes guardados en esta sesión (<?= $totalAsistentes ?>)</h2>

                <?php if ($totalAsistentes > 0): ?>
                    <form method="post">
                        <button class="btn-rojo" type="submit" name="clean-datos">Eliminar todos los datos</button>
                    </form>
                <?php endif; ?>
            </div>

            <?php if ($totalAsistentes === 0): ?>
                <p class="vacio">La sesión está vacía. No queda ningún asistente guardado: puedes registrar nuevos datos desde el formulario.</p>
            <?php else: ?>
                <div class="tabla-envoltorio">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nombre completo</th>
                                <th>Correo electrónico</th>
                                <th>Empresa / Centro</th>
                                <th>Perfil</th>
                                <th>Modalidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($asistentes as $asistente): ?>
                                <tr>
                                    <td><?= (int) $asistente['id'] ?></td>
                                    <td><?= e((string) $asistente['complete-name']) ?></td>
                                    <td><?= e((string) $asistente['email']) ?></td>
                                    <td><?= e((string) $asistente['center']) ?></td>
                                    <td><?= e((string) $asistente['profile']) ?></td>
                                    <td><?= e((string) $asistente['mod']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <footer class="tarjeta__pie">
            <span>Santander Tech Day · Santander</span>
            <span>Registro en sesión PHP</span>
        </footer>
    </main>
</body>

</html>
