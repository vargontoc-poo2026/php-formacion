<!DOCTYPE html>
<html lang="es">
<?php component('header', [
    'title' => $title ?? 'Multi-App PHP',
    'styles' => $styles ?? ['/global.css'],
    'scripts' => $scripts ?? [],
]); ?>
<body>
    <header class="site-header">
        <div class="site-header__inner">
            <a class="marca" href="/">
                <span class="marca__icono" aria-hidden="true">PHP</span>
                <span class="marca__texto">
                    <strong>Multi-App PHP</strong>
                    <small>Curso de PHP · ALPE Formación</small>
                </span>
            </a>

            <?php component('navbar'); ?>

            <span class="tag">Entorno de aprendizaje</span>
        </div>
    </header>

    <main class="page">
        <div class="card">
            <?= $content ?? '' ?>
        </div>
    </main>

    <footer class="site-footer">
        <span>Multi-App PHP · PHP 8.5</span>
        <span>Programación Orientada a Objetos · Santander</span>
    </footer>
</body>
</html>
