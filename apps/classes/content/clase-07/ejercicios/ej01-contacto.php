<?php

class Contacto
{

    function __construct(
        public readonly string $name,
        public readonly string $apellido,
        public readonly string $email,
        public readonly ?string $telefono = null
    ) {}
}


$marcos = new Contacto(
    email: 'marcos@mail.com',
    apellido: 'Gil',
    name: 'Marcos'
);

echo "{$marcos->name} {$marcos->apellido} <br>";
echo $marcos->telefono ?? 'Sin teléfono';
