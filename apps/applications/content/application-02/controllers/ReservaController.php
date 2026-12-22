<?php

declare(strict_types=1);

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
        'rules' => ['required', 'int', 'between:1,15'],
    ],
    F_HORA_RESERVA => [
        'label' => 'Género favorito',
        'rules' => ['required', 'in:T1,T2,T3,T4,T5,T6,T7,T8,T9,T10'],
    ],
    F_ZONA => [
        'label' => 'Hora',
        'rules' => ['required', 'in:IN,OUT'],
    ],
    'comentario' => [
        'label' => 'Recomendación',
        'rules' => ['max:500'],
    ],
];

function validateReserva(array $data): array
{
    return Validator::validate($data, RESERVE_RULES);
}
