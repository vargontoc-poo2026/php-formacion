<p class="intro">Selecciona un cuestionario para comenzar.</p>

<?php if ($quizes === []): ?>
    <p class="vacio">No hay cuestionarios disponibles.</p>
<?php else: ?>
    <div class="quiz-list">
        <?php foreach ($quizes as $quiz): ?>
            <article class="quiz-card">
                <h2><?= e($quiz->title()) ?></h2>
                <p><?= e($quiz->description()) ?></p>
                <span class="quiz-card__meta"><?= count($quiz->questions()) ?> preguntas</span>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
