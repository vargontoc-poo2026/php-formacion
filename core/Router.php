<?php
declare(strict_types=1);

final class Router {
    private array $routes = [];

    public function get(string $uri, callable $handler) : void {
        $this->add('GET', $uri, $handler);
    }

    
    public function post(string $uri, callable $handler) : void {
        $this->add('POST', $uri, $handler);
    }

    private function add(string $method, string $uri, callable $handler) : void {
        $this->routes[$method][$uri] = $handler;
    }

    public function dispatch(string $method, string $uri) : void {
        if(isset($this->routes[$method][$uri])) {
            $handler = $this->routes[$method][$uri];
            $handler();
            return;
        }

        $allowed = [];

        foreach($this->routes as $rm => $paths) {
            if(isset($paths[$uri])){
                $allowed[] = $rm;
            }
        }

        if($allowed !== []) {
            header('Allow: ' . implode(', ', $allowed));
            $this->renderError(
                405,
                'Método no permitido',
                'La ruta «' . $uri . '» no admite el método ' . $method . '.'
            );
            return;
        }

        $this->renderError(
            404,
            'Página no encontrada',
            'La ruta «' . $uri . '» no existe.'
        );
    }

    private function renderError(int $status, string $heading, string $message) : void {
        http_response_code($status);

        View::render('views/errors/error', [
            'title' => $status . ' · ' . $heading,
            'status' => $status,
            'heading' => $heading,
            'message' => $message,
        ]);
    }
}
