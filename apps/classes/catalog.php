<?php
return  [
    // Clase 01
    'clase-01' => [
        'title' => 'Clase 01 - Datos y operadores',
        'ejercicios' => [[
            'title' => 'Ficha',
            'description' => 'Guardad nombre, nota y si está matriculado. Mostrar dato junto a su tipo con gettype()',
            'entry' => 'ej01-ficha.php'
        ]],
        'teoria' => []
    ],
    'clase-02' => [
        'title' => 'Clase 02 - Bucles y condicionales',
        'ejercicios' => [[
            'title' => 'Div Coloreado',
            'description' => 'Mediante un blucle generar disitntos divs de ditintos coloeres',
            'entry' => 'ej01-bucles-colores.php'
        ], [
            'title' => 'Dibujar triangulo',
            'description' => 'Mediante map renderizar un triangulo de 5 filas',
            'entry' => 'ej03-render-triangulo.php'
        ]],
        'teoria' => []
    ],
    // Clase 021

    // Clase 06
    'clase-06' => [
        'title' => 'Clase 06 - Sesiones y seguridad',
        'ejercicios' => [],
        'teoria' => [
            ['title' => 'Login', 'description' => 'Sistema login', 'entry' => 'login/login.php']
        ]
    ],
    "clase-07" => [
        "title" => "Clase 07 - Objetos",
        "ejercicios" => [
            ['title' => 'Clase Contacto', 'descripción' => 'Crear objeto contacto', 'entry' => 'ej01-contacto.php'],
            ['title' => 'Agenda', 'descripcion' => 'Pequeño formulario para crear un array de objetos', 'entry' => 'ej02-agenda.php']
        ],
        "teoria" => []
    ]
];
