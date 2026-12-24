<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use quizlab\application\ListQuizes;
use quizlab\infrastructure\persistence\QuizMapper;
use quizlab\infrastructure\persistence\JsonQuizRepository;

$repository = new JsonQuizRepository(__DIR__ . '/data/quizes.json', new QuizMapper());
$listQuizes = new ListQuizes($repository);
$quizes = $listQuizes->execute();
$titulo = 'QuizLab · Cuestionarios';
$totalPreguntas = 0;
foreach ($quizes as $quiz) {
    $totalPreguntas += count($quiz->questions());
}
$resumenCuestionarios = count($quizes) === 1 ? '1 cuestionario' : count($quizes) . ' cuestionarios';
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
                <span class="cabecera__eyebrow">QuizLab · Cuestionarios</span>
                <h1>QuizLab</h1>
                <span class="cabecera__subtitulo">Pon a prueba tus conocimientos de PHP</span>
            </div>
            <span class="cabecera__etiqueta"><?= e($resumenCuestionarios) ?></span>
        </header>

        <div class="tarjeta__cuerpo">
            <?php require __DIR__ . '/presentation/views/index.php'; ?>
        </div>

        <footer class="tarjeta__pie">
            <span>QuizLab · Práctica de Programación Orientada a Objetos</span>
            <span><?= $totalPreguntas ?> preguntas en total</span>
        </footer>
    </main>
</body>
</html>
