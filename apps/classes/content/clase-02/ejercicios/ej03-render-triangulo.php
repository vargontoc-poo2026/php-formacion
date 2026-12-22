<?php

declare(strict_types=1);

$filas = 5;


function numAstericos(int $num): string
{
    return str_repeat("*", $num);
}

function renderTriangle(int $rows)
{
    $r = [];
    for ($i = 1; $i <= $rows; $i++) {
        $r[] = $i;
    }

    echo implode('<br>', array_map(function ($value) {
        return str_repeat("*", $value);
    }, $r));
}

renderTriangle($filas);
