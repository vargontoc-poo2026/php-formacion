<?php

declare(strict_types=1);

require_once __DIR__ . '/controllers/MemberController.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: index.php');
    exit;
}

$resultado = validateMember($_POST);

// Si hay errores, volvemos al índice con los datos en flash (patrón PRG).
if (!$resultado['valid']) {
    flash_set('member_form', [
        'values' => $resultado['values'],
        'errors' => $resultado['errors'],
    ]);

    header('Location: index.php', true, 303);
    exit;
}

$values = $resultado['values'];
$titulo = 'Registro de socio';
?>
<!DOCTYPE html>
<html lang="es">
<?php component('header', [
    'title' => $titulo,
    'styles' => ['/global.css', '/apps/application-01.css'],
]); ?>
<body>
    <div class="tarjeta">
        <h1>¡Bienvenido al club, <?= e($values['socio']) ?>!</h1>

        <div class="ficha">
            <p><strong>Correo:</strong> <?= e($values['correo']) ?></p>
            <p><strong>Teléfono móvil:</strong> <?= e($values['movil']) ?></p>
            <p><strong>Fecha de alta:</strong> <?= e($values['alta']) ?></p>
            <p><strong>Ritmo de lectura:</strong> <?= e($values['libros']) ?> libros al mes</p>
            <p><strong>Género favorito:</strong> <?= e($values['genero']) ?></p>
            <p><strong>Formato preferido:</strong> <?= e($values['formato']) ?></p>
            <p><strong>Recomendación:</strong> <?= e($values['comentario']) ?></p>
        </div>

        <a class="boton-volver" href="index.php">Registrar otro socio</a>
    </div>
</body>
</html>
