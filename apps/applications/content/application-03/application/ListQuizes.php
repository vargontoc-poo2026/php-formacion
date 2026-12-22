<?php

declare(strict_types=1);

namespace quizlab\application;

use quizlab\domain\repository\QuizRepository;

final readonly class ListQuizes
{
    public function __construct(
        private  QuizRepository $repository
    ) {}

    public function execute(): array
    {
        return $this->repository->findAll();
    }
}
