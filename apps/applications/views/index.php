<h1><?= e($title ?? 'Aplicaciones') ?></h1>
<p class="lead">Lista de aplicaciones disponibles.</p>

<?php if (empty($apps)): ?>
    <p class="aviso">No hay aplicaciones disponibles.</p>
<?php else: ?>
    <ul class="apps-grid">
        <?php foreach ($apps as $app): ?>
            <?php
            $ruta = $app['entry'] ?? '';
            $url = '/applications/' . implode('/', array_map('rawurlencode', explode('/', $ruta)));
            ?>

            <li>
                <a class="app-card" href="<?= e($url) ?>">
                    <span class="app-card__icono" aria-hidden="true">&lt;/&gt;</span>
                    <span class="app-card__titulo"><?= e($app['title'] ?? $ruta) ?></span>
                    <?php if (!empty($app['description'])): ?>
                        <span class="app-card__descripcion"><?= e($app['description']) ?></span>
                    <?php endif; ?>
                    <span class="app-card__flecha">Abrir aplicación →</span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
