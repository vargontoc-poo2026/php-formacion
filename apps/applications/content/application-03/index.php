<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

use quizlab\infrastructure\persistence\QuizMapper;
use quizlab\infrastructure\persistence\JsonQuizRepository;

$repository = new JsonQuizRepository(__DIR__ . '/data/quizes.json', new QuizMapper());
var_dump($repository->findAll());
