<?php

declare(strict_types=1);

function component(string $name, array $props = []): void
{
    $components = [
        'form-input' => BASE_PATH . '/components/form-input.php',
        'navbar' => BASE_PATH . '/components/navigator.php',
        'header' => BASE_PATH . '/components/header.php',
        'select' => BASE_PATH . '/components/select-input.php',
        'textarea' => BASE_PATH . '/components/textarea-input.php'
        ];

    if (!isset($components[$name])) {
        throw new InvalidArgumentException("Componente desconocido: $name");
    }

    $path = $components[$name];
    require $path;
}
