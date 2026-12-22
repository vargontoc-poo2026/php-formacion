<?php

declare(strict_types=1);

/**
 * Recorre un directorio y registra una ruta por cada archivo:
 *  - .php  -> GET y POST ejecutando el archivo
 *  - assets -> GET sirviendo el archivo
 *
 * La URL resultante es $urlBase + ruta relativa codificada.
 */
function register_file_routes(Router $router, string $urlBase, string $directory): void
{
    if (!is_dir($directory)) {
        return;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS)
    );

    $urlBase = rtrim($urlBase, '/');

    foreach ($iterator as $fileInfo) {
        if (!$fileInfo->isFile()) {
            continue;
        }

        $file = $fileInfo->getPathname();
        $relative = str_replace('\\', '/', substr($file, strlen($directory) + 1));
        $url = $urlBase . '/' . implode('/', array_map('rawurlencode', explode('/', $relative)));
        $extension = strtolower($fileInfo->getExtension());

        if ($extension === 'php') {
            $handler = static fn() => run_php_file($file);
            $router->get($url, $handler);
            $router->post($url, $handler);
            continue;
        }

        if (in_array($extension, ['css', 'js', 'json', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'webp', 'ico', 'woff', 'woff2', 'ttf'], true)) {
            $router->get($url, static fn() => serve_static_file($file));
        }
    }
}
