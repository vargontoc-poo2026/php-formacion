<?php

declare(strict_types=1);

/* Compatibilidad: la ejecución real vive en helpers/files.php */

function execute(string $file): void
{
    run_php_file($file);
}

function serveExerciseAsset(string $file): void
{
    serve_static_file($file);
}
