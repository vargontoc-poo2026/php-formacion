<?php

declare(strict_types=1);

const COLORS = [
    "red",
    "blue",
    "yellow",
    "green",
    "brown",
    "purple",
    "pink",
    "black",
    "grey"
];

const MIN_WIDTH = 120;
const NUM_RECTS = 5;



function createDivColored(int $width, string $color): string
{
    return "<div style='width:{$width}px; background-color:{$color};'>&nsbp</div>";
}

$salida = '';

for ($i = 0; $i <= NUM_RECTS; $i++) {
    $salida .= createDivColored(MIN_WIDTH + (40 * $i), COLORS[$i]);
}
?>
<?= $salida ?>

