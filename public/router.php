<?php
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path === false || $path === null || !str_starts_with($path, '/')) {
    http_response_code(400);
    exit;
}

$file = realpath(__DIR__ . $path);
$public = realPath(__DIR__);

if($file !== false && str_starts_with($file, $public .DIRECTORY_SEPARATOR) && is_file($file)) {
    return false;

}
require_once __DIR__ . '/index.php';
