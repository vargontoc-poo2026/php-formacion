<?php

declare(strict_types=1);

namespace quizlab\infrastructure\persistence;

use JsonException;
use Override;
use RuntimeException;
use quizlab\domain\entity\Quiz;
use quizlab\infrastructure\persistence\QuizMapper;
use quizlab\domain\repository\QuizRepository;

final class JsonQuizRepository implements QuizRepository
{

    public function __construct(
        private readonly String $filePath,
        private readonly QuizMapper $mapper
    ) {}

    #[Override]
    public function findAll(): array
    {
        $data = $this->readData();
        return array_map(fn(array $item): Quiz => $this->mapper->toDomain($item), $data['quizes']);
    }

    #[Override]
    public function findById(string $id): ?Quiz
    {
        foreach ($this->findAll() as $quiz) {
            if ($quiz->getId() === $id) {
                return $quiz;
            }
        }

        return null;
    }

    private function readData(): array
    {
        $content = file_get_contents($this->filePath);
        if ($content === false) {
            throw new RuntimeException("No se pudo leer el archivo de cuestionarios");
        }

        try {
            $data = json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new RuntimeException("El JSON de cuestionarios no es valido");
        }

        if (!is_array($data) || !isset($data['quizes']) || !is_array($data["quizes"])) {
            throw new RuntimeException("Estructure de cuestionarios incorrecta");
        }

        return $data;
    }
}
