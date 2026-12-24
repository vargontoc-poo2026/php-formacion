<?php

declare(strict_types=1);

namespace quizlab\presentation\controllers;

use quizlab\application\GetQuiz;
use quizlab\application\ListQuizes;
use View;

final readonly class QuizController
{
    public function __construct(
        private ListQuizes $list,
        private GetQuiz $get
    ) {}

    public function index(): void
    {
        $q = $this->list->execute();

        View::render('apps/applications/content/application-03/presentation/views/index', [
            'title' => 'QuizLab - Cuestionarios',
            'quizes' => $q
        ]);
    }

    public function show(string $id): void
    {
        $q = $this->get->execute($id);

        if ($q === null) {
            http_response_code(404);

            echo "<h1>Cuestionario no encontrado</h1>";
            return;
        }


        View::render('apps/applications/content/application-03/presentation/views/quiz', [
            'title' => $q->title(),
            'quiz' => $q
        ]);
    }
}
