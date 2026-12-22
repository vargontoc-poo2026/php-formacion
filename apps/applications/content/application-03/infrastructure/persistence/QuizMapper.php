<?php

declare(strict_types=1);

namespace quizlab\infrastructure\persistence;

use quizlab\domain\entity\Quiz;
use quizlab\domain\entity\Question;
use quizlab\domain\entity\AnswerOption;

final class QuizMapper
{

    public function toDomain(array $data): Quiz
    {
        $questions = [];
        foreach ($data['questions'] as $question) {


            $options = [];
            foreach ($question['options'] as $option) {
                $options[] = new AnswerOption($option['id'], $option['text']);
            }
            $questions[] = new Question($question['id'], $question['text'], $options, $question['correctOptionId']);
        }


        return new Quiz($data['id'], $data['title'], $data['description'], $questions);
    }
}
