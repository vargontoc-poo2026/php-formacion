<?php

declare(strict_types=1);
define('BASE_PATH', dirname(__DIR__));

require_once dirname(__DIR__) . '/core/bootstrap.php';
require_once BASE_PATH . '/core/Router.php';
require_once BASE_PATH . '/core/View.php';
require_once BASE_PATH . '/core/Catalog.php';
require_once BASE_PATH . '/core/Validator.php';

$router = new Router();

require_once BASE_PATH . '/apps/home/routes.php';
require_once BASE_PATH . '/apps/classes/routes.php';
require_once BASE_PATH . '/apps/practices/routes.php';
require_once BASE_PATH . '/apps/applications/routes.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$uri = rtrim($uri ?: '/', '/') ?: '/';

$router->dispatch($method, $uri);
