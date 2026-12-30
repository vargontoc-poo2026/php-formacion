<?php

final class Contact
{

    function __construct(
        public string $name,
        public string $apellido,
        public string $email,
        public ?string $telefono = null
    ) {}
}
