<?php

declare(strict_types=1);

function session_start_once(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Guarda datos de un solo uso (patrón flash) para el siguiente request.
 */
function flash_set(string $key, array $data): void
{
    session_start_once();
    $_SESSION[$key] = $data;
}

/**
 * Recupera y elimina los datos flash. Si no existen, devuelve $default.
 * No arranca sesión nueva si el visitante aún no tiene cookie de sesión.
 */
function flash_get(string $key, array $default = []): array
{
    if (session_status() === PHP_SESSION_NONE) {
        if (!isset($_COOKIE[session_name()])) {
            return $default;
        }

        session_start();
    }

    $data = $_SESSION[$key] ?? $default;
    unset($_SESSION[$key]);

    return $data;
}
