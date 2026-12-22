<?php

declare(strict_types=1);

/**
 * Ejecuta un archivo PHP de contenido (ejercicio, teoría, aplicación).
 * Se ejecuta en su propio ámbito de archivo, igual que un include normal.
 */
function run_php_file(string $file): void
{
    if (!is_file($file)) {
        http_response_code(404);
        echo 'Archivo no encontrado';
        return;
    }

    require $file;
}

/**
 * Sirve un archivo estático de contenido (css, js, imágenes...).
 */
function serve_static_file(string $file): void
{
    $mimeTypes = [
        'css' => 'text/css',
        'js' => 'text/javascript',
        'json' => 'application/json',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'webp' => 'image/webp',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
    ];

    if (!is_file($file)) {
        http_response_code(404);
        echo 'Archivo no encontrado';
        return;
    }

    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (!isset($mimeTypes[$extension])) {
        http_response_code(404);
        return;
    }

    header('Content-Type: ' . $mimeTypes[$extension]);
    header('Content-Length: ' . (string) filesize($file));
    readfile($file);
}
