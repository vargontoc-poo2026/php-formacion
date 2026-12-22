<h1>Clases del curso</h1>
<p class="lead">Elige una sesión para consultar su teoría y sus ejercicios.</p>

<?php if (empty($clases)): ?>
    <p class="aviso">Todavía no hay clases disponibles.</p>
<?php else: ?>
    <ul class="lista-clases">
        <?php foreach ($clases as $clase => $titulo): ?>
            <li>
                <a href="/classes/<?= rawurlencode($clase) ?>">
                    <?= e($titulo) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
