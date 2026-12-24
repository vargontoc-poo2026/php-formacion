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

    public function getId(): string
    {
        return $this->id;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function description(): string
    {
        return $this->description;
    }

    /** @return Question[] */
    public function questions(): array
    {
        return $this->questions;
    }
}
