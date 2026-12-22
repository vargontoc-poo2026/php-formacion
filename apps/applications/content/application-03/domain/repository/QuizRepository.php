<?php

declare(strict_types=1);

namespace quizlab\domain\repository;

use quizlab\domain\entity\Quiz;

interface QuizRepository
{

    public function findAll(): array;

    public function findById(string $id): ?Quiz;
}
