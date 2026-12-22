<?php
$rutaActual = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$rutaActual = rtrim($rutaActual, '/') ?: '/';

$enlaces = [
    '/' => 'Inicio',
    '/classes' => 'Clases',
    '/practices' => 'Prácticas',
    '/applications' => 'Aplicaciones',
];
?>
<nav class="nav" aria-label="Navegación principal">
    <?php foreach ($enlaces as $href => $texto): ?>
        <?php
        $activo = $href === '/'
            ? $rutaActual === '/'
            : ($rutaActual === $href || str_starts_with($rutaActual, $href . '/'));
        ?>
        <a href="<?= $href ?>"<?= $activo ? ' aria-current="page"' : '' ?>><?= $texto ?></a>
    <?php endforeach; ?>
</nav>
