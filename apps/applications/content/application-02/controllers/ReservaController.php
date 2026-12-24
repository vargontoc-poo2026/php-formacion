<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/constants.php';

const RESERVE_RULES = [
    'cliente' => [
        'label' => 'Nombre y apellidos',
        'rules' => ['required', 'min:3', 'max:80', 'name'],
    ],
    'correo' => [
        'label' => 'Correo electrónico',
        'rules' => ['required', 'email', 'max:120'],
    ],
    'movil' => [
        'label' => 'Teléfono de contacto',
        'rules' => ['required', 'tel'],
    ],
    F_FECHA_RESERVA => [
        'label' => 'Fecha de reserva',
        'rules' => ['required', 'date'],
    ],
    'comensales' => [
        'label' => 'Número de comensales',
        'rules' => ['required', 'int', 'between:1,12'],
    ],
    F_HORA_RESERVA => [
        'label' => 'Hora',
        'rules' => ['required', 'in:T1,T2,T3,T4,T5,T6,T7,T8,T9,T10'],
    ],
    F_ZONA => [
        'label' => 'Zona preferida',
        'rules' => ['required', 'in:IN,OUT'],
    ],
    'comentario' => [
        'label' => 'Peticiones especiales o alergias',
        'rules' => ['max:500'],
    ],
];

function validateReserva(array $data): array
{
    return Validator::validate($data, RESERVE_RULES);
}
