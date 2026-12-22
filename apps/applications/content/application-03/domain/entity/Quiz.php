<?php

declare(strict_types=1);

namespace quizlab\domain\entity;

class Quiz
{
    public function __construct(
        private readonly string $id,
        private readonly string $title,
        private readonly string $description,
        private readonly array $questions
    ) {}

    public function  title(): string
    {
        return $this->title;
    }
}
