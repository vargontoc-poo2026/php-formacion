<h1>Prácticas del curso</h1>
<p class="lead">Elije un bloque para consultar las prácticas</p>

<?php if (empty($practicas)): ?>
    <p class="aviso">Todavia no hay prácticas disponibles.</p>
<?php else: ?>
    <ul class="lista-clases">
        <?php foreach ($practicas as $practica => $titulo): ?>
            <li>
                <a href="/practices/<?= rawurlencode($practica) ?>">
                    <?= $titulo ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>