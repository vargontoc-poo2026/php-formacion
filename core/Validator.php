<?php

declare(strict_types=1);

/**
 * Validador genérico de formularios.
 *
 * Uso:
 *   $resultado = Validator::validate($_POST, [
 *       'correo' => ['label' => 'Correo electrónico', 'rules' => ['required', 'email']],
 *       'edad'   => ['label' => 'Edad',               'rules' => ['required', 'int', 'between:18,99']],
 *   ]);
 *
 * Devuelve:
 *   [
 *     'valid'  => bool,
 *     'values' => array<string, string>, // datos limpios (trim) para repintar
 *     'errors' => array<string, string>, // un mensaje por campo inválido
 *   ]
 *
 * Reglas disponibles:
 *   required     El valor no puede quedar vacío.
 *   email        Correo válido (filter_var).
 *   tel          Teléfono español de 9 dígitos (admite +34, espacios, guiones...).
 *   date         Fecha real en formato Y-m-d.
 *   int          Número entero.
 *   name         Letras, espacios, guiones y apóstrofos.
 *   min:N        Longitud mínima (caracteres Unicode).
 *   max:N        Longitud máxima.
 *   between:A,B  Número entre A y B, ambos incluidos.
 *   in:a,b,c     Valor dentro de la lista.
 *   regex:/.../  Expresión regular personalizada.
 *
 * Si un campo está vacío, solo se evalúa `required`; el resto de reglas se
 * omiten para no acumular mensajes absurdos en campos opcionales.
 */
final class Validator
{
    /** @var array<string, mixed> */
    private array $data;

    /** @var array<string, array{label?: string, rules?: array<int, string>}> */
    private array $rules;

    /**
     * @param array<string, mixed> $data
     * @param array<string, array{label?: string, rules?: array<int, string>}> $rules
     */
    private function __construct(array $data, array $rules)
    {
        $this->data = $data;
        $this->rules = $rules;
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, array{label?: string, rules?: array<int, string>}> $rules
     * @return array{valid: bool, values: array<string, string>, errors: array<string, string>}
     */
    public static function validate(array $data, array $rules): array
    {
        return (new self($data, $rules))->run();
    }

    /**
     * @return array{valid: bool, values: array<string, string>, errors: array<string, string>}
     */
    private function run(): array
    {
        $values = [];
        $errors = [];

        foreach ($this->rules as $field => $definition) {
            $label = (string) ($definition['label'] ?? $field);
            $fieldRules = $definition['rules'] ?? [];

            // Si llega un array (socio[]=...), se trata como vacío.
            $raw = $this->data[$field] ?? '';
            $value = is_scalar($raw) ? trim((string) $raw) : '';
            $values[$field] = $value;

            foreach ($fieldRules as $rule) {
                if ($value === '' && $rule !== 'required') {
                    continue;
                }

                $error = $this->check($rule, $value, $label);
                if ($error !== null) {
                    $errors[$field] = $error;
                    break; // Un mensaje por campo: el primero que falle.
                }
            }
        }

        return [
            'valid' => $errors === [],
            'values' => $values,
            'errors' => $errors,
        ];
    }

    private function check(string $rule, string $value, string $label): ?string
    {
        if (str_starts_with($rule, 'regex:')) {
            $pattern = substr($rule, 6);
            $matches = @preg_match($pattern, $value);

            return $matches === 1 ? null : $this->message('regex', $label);
        }

        [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);

        $valid = match ($name) {
            'required' => $value !== '',
            'email' => filter_var($value, FILTER_VALIDATE_EMAIL) !== false,
            'tel' => $this->isPhone($value),
            'date' => $this->isDate($value),
            'int' => preg_match('/^-?\d+$/', $value) === 1,
            'name' => preg_match("/^[\p{L}\p{M}\s'’\-]+$/u", $value) === 1,
            'min' => $this->length($value) >= (int) $param,
            'max' => $this->length($value) <= (int) $param,
            'between' => $this->isBetween($value, (string) $param),
            'in' => in_array($value, array_map('trim', explode(',', (string) $param)), true),
            default => throw new InvalidArgumentException("Regla de validación desconocida: {$name}"),
        };

        return $valid ? null : $this->message($name, $label, $param);
    }

    private function isPhone(string $value): bool
    {
        $digits = (string) preg_replace('/[\s\-\.\(\)]/', '', $value);

        return preg_match('/^(?:\+34)?[6-9]\d{8}$/', $digits) === 1;
    }

    private function isDate(string $value): bool
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value;
    }

    private function isBetween(string $value, string $param): bool
    {
        if (!is_numeric($value)) {
            return false;
        }

        [$min, $max] = array_pad(explode(',', $param), 2, '');

        if (!is_numeric($min) || !is_numeric($max)) {
            return false;
        }

        return (float) $value >= (float) $min && (float) $value <= (float) $max;
    }

    private function length(string $value): int
    {
        $count = preg_match_all('/./us', $value);

        return $count === false ? strlen($value) : $count;
    }

    private function message(string $name, string $label, ?string $param = null): string
    {
        return match ($name) {
            'required' => "El campo «{$label}» es obligatorio.",
            'email' => "El campo «{$label}» no tiene un formato válido.",
            'tel' => "El campo «{$label}» no tiene un formato válido.",
            'date' => "El campo «{$label}» no es una fecha válida.",
            'int' => "El campo «{$label}» debe ser un número entero.",
            'name' => "El campo «{$label}» solo admite letras, espacios, guiones y apóstrofos.",
            'min' => "El campo «{$label}» debe tener al menos {$param} caracteres.",
            'max' => "El campo «{$label}» no puede superar los {$param} caracteres.",
            'between' => $this->betweenMessage($label, (string) $param),
            'in' => "El campo «{$label}» no es una opción válida.",
            'regex' => "El campo «{$label}» no tiene un formato válido.",
            default => "El campo «{$label}» no es válido.",
        };
    }

    private function betweenMessage(string $label, string $param): string
    {
        [$min, $max] = array_pad(explode(',', $param), 2, '');

        return "El campo «{$label}» debe estar entre {$min} y {$max}.";
    }
}
