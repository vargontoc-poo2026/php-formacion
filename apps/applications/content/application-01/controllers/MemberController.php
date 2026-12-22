<?php

declare(strict_types=1);

/**
 * Reglas específicas del formulario «Alta de socio» (Aplicación 01).
 * La lógica de validación es genérica y vive en core/Validator.php.
 */

const MEMBER_RULES = [
    'socio' => [
        'label' => 'Nombre y apellidos',
        'rules' => ['required', 'min:3', 'max:80', 'name'],
    ],
    'correo' => [
        'label' => 'Correo electrónico',
        'rules' => ['required', 'email', 'max:120'],
    ],
    'movil' => [
        'label' => 'Teléfono móvil',
        'rules' => ['required', 'tel'],
    ],
    'alta' => [
        'label' => 'Fecha de alta',
        'rules' => ['required', 'date'],
    ],
    'libros' => [
        'label' => 'Libros al mes',
        'rules' => ['required', 'int', 'between:1,15'],
    ],
    'genero' => [
        'label' => 'Género favorito',
        'rules' => ['required', 'in:black-novel,sci-fi,fantasy,history'],
    ],
    'formato' => [
        'label' => 'Formato preferido',
        'rules' => ['required', 'in:Papel,Digital'],
    ],
    'comentario' => [
        'label' => 'Recomendación',
        'rules' => ['max:500'],
    ],
];

/**
 * @return array{valid: bool, values: array<string, string>, errors: array<string, string>}
 */
function validateMember(array $data): array
{
    return Validator::validate($data, MEMBER_RULES);
}
