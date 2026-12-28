<?php

class Contacto
{

    function __construct(
        public  string $name,
        public  string $apellido,
        public  string $email,
        public  ?string $telefono = null
    ) {
        if (trim($name) === '')
            throw new RuntimeException('Nombre no puede ser vacio');
        if (trim($apellido) === '')
            throw new RuntimeException('Apellido no puede ser vacio');
        if (trim($email) === '' || !str_ends_with($email, '@mail.es'))
            throw new RuntimeException('Email no puede ser vacio y deber terminar en "@mail.es"');
    }
}


$marcos = new Contacto(
    email: 'marcos@mail.es',
    apellido: 'Gil',
    name: 'Marcos'
);
