<?php

declare(strict_types=1);

namespace quizlab\application;

use quizlab\domain\repository\QuizRepository;
use quizlab\domain\entity\Quiz;

final readonly class GetQuiz
{
    public function __construct(
        private readonly QuizRepository $repository
    ) {}

    public function execute(string $id): ?Quiz
    {
        return $this->repository->findById($id);
    }
}
