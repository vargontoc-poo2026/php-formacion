<?php

declare(strict_types=1);

namespace quizlab\domain\entity;

use RuntimeException;

class AnswerOption
{

    public function __construct(
        private readonly string $key,
        private readonly string $text
    ) {}
}
