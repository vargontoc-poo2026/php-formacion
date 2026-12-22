<?php

declare(strict_types=1);

namespace quizlab\domain\entity;


class Question
{

    public function __construct(
        private readonly string $id,
        private readonly string $text,
        private readonly array $options,
        private readonly string $correct
    ) {}

    public function text()
    {
        return $this->text;
    }

    public function isCorrect(string $optionId)
    {
        return $this->correct === $optionId;
    }
}
