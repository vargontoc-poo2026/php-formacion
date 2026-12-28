<a class="nav-volver" href="/practices">Volver a prácticas</a>

<span class="eyebrow">Práctica</span>
<h1><?= e($title ?? $name ?? 'Práctica') ?></h1>
<p class="lead">Ejercicios prácticos para este bloque</p>

<?php foreach ($contents ?? [] as $category => $entries): ?>

    <section class="bloque">
        <h2><?= e(ucfirst($category)) ?></h2>
        <?php if (empty($entries)): ?>
            <p class="vacio">No hay prácticas disponibles.</p>
        <?php else: ?>
            <ul class="lista-archivos">
                <?php foreach ($entries as $entry): ?>
                    <?php
                    $ruta = $entry['entry'] ?? '';
                    $rutaCodificada = implode('/', array_map('rawurlencode', explode('/', $ruta)));
                    $url = '/practices/' . rawurlencode($name) . '/practicas/' . $rutaCodificada;
                    $extension = strtoupper(pathinfo($ruta, PATHINFO_EXTENSION));
                    ?>

                    <li>
                        <a href="<?= e($url) ?>">
                            <span class="archivo__icono" aria-hidden="true">&lt;/&gt;</span>
                            <span class="archivo__texto">
                                <span class="archivo__titulo"><?= e($entry['title'] ?? $ruta) ?></span>
                                <?php if (!empty($entry['description'])): ?>
                                    <span class="archivo__descripcion"><?= e($entry['description']) ?></span>
                                <?php endif; ?>
                            </span>

                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

<?php endforeach; ?>