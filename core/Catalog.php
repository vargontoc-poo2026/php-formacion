<?php

declare(strict_types=1);

final class Catalog
{

    public static function load(string $module): array
    {
        $catalogs = [
            'clases' => BASE_PATH . '/apps/classes/catalog.php',
            'practicas' => BASE_PATH . '/apps/practices/catalog.php',
            'aplicaciones' => BASE_PATH . '/apps/applications/catalog.php'
        ];

        if (!isset($catalogs[$module])) {
            throw new InvalidArgumentException("Módulo desconocido: $module");
        }

        $catalog = require $catalogs[$module];
        if (!is_array($catalog)) {
            throw new InvalidArgumentException('El catalogo debe devolver un array');
        }

        return $catalog;
    }
}
