<?php

final readonly class AgendaController
{



    public function index(): void
    {

        View::render(
            "apps/classes/content/clase-17/ejercicios/agenda/views/home/index",
            ['titulo' => 'Agenda - Registro de contactos', 'contactos' => []]
        );
    }

    public function filter(string $filter): void
    {

        View::render(
            "apps/classes/content/clase-17/ejercicios/agenda/views/home/index",
            ['titulo' => '', 'contactos' => []]
        );
    }

    public function crearContacto(array $contacto): void
    {
        // Validamos que el formulario viene bien
        $errores = [];
        if (!$this->validateFormulario($contacto)) {
            $this->addError($errores, 'Formulario incompleto');
        } else {
            // Validamos campo a campo
            $this->addError($errores, $this->validarNombre($contacto['nombre']));
            $this->addError($errores, $this->validarApellidos($contacto['apellidos']));
            $this->addError($errores, $this->validarCorreo($contacto['correo']));
            $this->addError($errores, $this->validarTelefono($contacto['telefono']));
        }

        if (count($errores) === 0) {
            // Creamos el contacto
        }

        View::render(
            "apps/classes/content/clase-17/ejercicios/agenda/views/home/index",
            ['titulo' => '', 'contactos' => [], 'error' => implode('<br>', $errores)]
        );
    }

    private function validarNombre(string $value): string
    {
        if (trim($value) === '')
            return 'El campo Nombre es obligatorio';

        return '';
    }


    private function validarApellidos(string $value): string
    {
        if (trim($value) === '')
            return 'El campo Apellidos es obligatorio';


        return '';
    }


    private function validarCorreo(string $value): string
    {
        if (trim($value) === '')
            return 'El campo Correo electronico es obligatorio';
        return '';
    }


    private function validarTelefono(string $value): string
    {
        if (!is_numeric(trim($value)))
            return 'El campo teléfono no tiene formato correcto';
        return '';
    }


    private function addError(array &$errores, string $error): void
    {
        if ($error !== '') {
            array_push($errores, $error);
        }
    }

    private function validateFormulario(array $formulario): bool
    {
        foreach (['nombre', 'apellidos', 'correo', 'telefono'] as $field) {
            if (!array_key_exists($field, $formulario)) {
                return false;
            }
        }

        return true;
    }
}
