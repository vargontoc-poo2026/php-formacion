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
$comentario = trim($values['comentario'] ?? '');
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
                <span class="cabecera__eyebrow">Club de Lectura · Santander</span>
                <h1>¡Bienvenido al club, <?= e($values['socio']) ?>!</h1>
                <span class="cabecera__subtitulo">Estos son los datos de tu alta como socio</span>
            </div>
            <span class="cabecera__etiqueta">Socio registrado</span>
        </header>

        <div class="tarjeta__cuerpo">
            <span class="estado-ok">✓ Alta registrada correctamente</span>

            <div class="ficha">
                <span class="ficha__titulo">Datos del socio</span>
                <p><span>Correo electrónico</span><strong><?= e($values['correo']) ?></strong></p>
                <p><span>Teléfono móvil</span><strong><?= e($values['movil']) ?></strong></p>
                <p><span>Fecha de alta</span><strong><?= e($values['alta']) ?></strong></p>
                <p><span>Ritmo de lectura</span><strong><?= e($values['libros']) ?> libros al mes</strong></p>
                <p><span>Género favorito</span><strong><?= e($values['genero']) ?></strong></p>
                <p><span>Formato preferido</span><strong><?= e($values['formato']) ?></strong></p>
            </div>

            <div class="ficha">
                <span class="ficha__titulo">Recomendación</span>
                <p class="ficha__texto"><?= e($comentario !== '' ? $comentario : 'Sin recomendaciones por ahora.') ?></p>
            </div>

            <a class="boton-volver" href="index.php">← Registrar otro socio</a>
        </div>

        <footer class="tarjeta__pie">
            <span>Club de Lectura · Santander</span>
            <span>Ficha generada con PHP</span>
        </footer>
    </main>
</body>
</html>
