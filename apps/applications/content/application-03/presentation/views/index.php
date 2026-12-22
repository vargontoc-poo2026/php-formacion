<h1>QuizLab</h1>
<p>Selecciona un cuestionario para comenzar</p>

<?php if ($quizes === []): ?>
    <p>No hay cuestionarios disponibles</p>
<?php else: ?>
    <div class="quiz-list">
        <?php foreach ($quizes as $quiz): ?>
            <article class="quiz-card">
                <h2> e($quiz->title()) </h2>
                <p></p>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>