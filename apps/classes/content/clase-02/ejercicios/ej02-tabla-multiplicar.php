<?php

declare(strict_types=1);

$number = 5;

function spanMult(int $n, int $m)
{
    return "<span><strong>{$n} x {$m} =</strong> {($n * $m)}";
}

function tabla(int $number): array
{
    $results = [];
    for ($i = 0; $i < 10; $i++) {
        $results[] = spanMult($number, $i);
    }
    return $results;
}

echo implode('<br>', tabla($number));
