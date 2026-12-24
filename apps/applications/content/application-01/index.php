<?php
$titulo = 'Club de Lectura · Alta de socio';

// Patrón PRG: el POST inválido redirige aquí con los datos en flash.
$flash = flash_get('member_form');
$values = $flash['values'] ?? [];
$errors = $flash['errors'] ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<?php component('header', [
    'title' => $titulo,
    'styles' => ['/global.css', '/apps/application-01.css'],
]); ?>
<body>
    <main class="tarjeta tarjeta--app">
        <header class="cabecera">
            <div class="cabecera__texto">
                <span class="cabecera__eyebrow">Club de Lectura · Santander</span>
                <h1>Club de Lectura · Alta de socio</h1>
                <span class="cabecera__subtitulo">Completa tus datos para formar parte del club</span>
            </div>
            <span class="cabecera__etiqueta">Alta de socio</span>
        </header>

        <div class="tarjeta__cuerpo">
            <p class="intro">Rellena el siguiente formulario con tus datos. Al enviarlo verás tu ficha de socio.</p>

            <?php if ($errors !== []): ?>
                <p class="aviso aviso--error">Revisa los campos marcados antes de continuar.</p>
            <?php endif; ?>

            <form action="club_recibir.php" method="post" novalidate>
                <div class="rejilla">
                    <?php component('form-input', [
                        'type' => 'text',
                        'name' => 'socio',
                        'label' => 'Nombre y apellidos *',
                        'class' => 'campo completo',
                        'value' => $values['socio'] ?? '',
                        'error' => $errors['socio'] ?? '',
                        'placeholder' => 'Ej.: Marta Ríos',
                        'required' => true,
                    ]); ?>

                    <?php component('form-input', [
                        'type' => 'email',
                        'name' => 'correo',
                        'label' => 'Correo electrónico *',
                        'class' => 'campo',
                        'value' => $values['correo'] ?? '',
                        'error' => $errors['correo'] ?? '',
                        'placeholder' => 'Ej.: marta@correo.es',
                        'required' => true,
                    ]); ?>

                    <?php component('form-input', [
                        'type' => 'tel',
                        'name' => 'movil',
                        'label' => 'Teléfono móvil *',
                        'class' => 'campo',
                        'value' => $values['movil'] ?? '',
                        'error' => $errors['movil'] ?? '',
                        'placeholder' => 'Ej.: 600 123 456',
                        'required' => true,
                    ]); ?>

                    <?php component('form-input', [
                        'type' => 'date',
                        'name' => 'alta',
                        'label' => 'Fecha de alta *',
                        'class' => 'campo',
                        'value' => $values['alta'] ?? '',
                        'error' => $errors['alta'] ?? '',
                        'required' => true,
                    ]); ?>

                    <?php component('form-input', [
                        'type' => 'number',
                        'name' => 'libros',
                        'label' => 'Libros al mes *',
                        'class' => 'campo',
                        'value' => $values['libros'] ?? '2',
                        'error' => $errors['libros'] ?? '',
                        'min' => 1,
                        'max' => 15,
                        'required' => true,
                    ]); ?>

                    <?php component('select', [
                        'name' => 'genero',
                        'label' => 'Género favorito *',
                        'class' => 'campo',
                        'value' => $values['genero'] ?? '',
                        'error' => $errors['genero'] ?? '',
                        'options' => [
                            'black-novel' => 'Novela negra · Misterio',
                            'sci-fi' => 'Ciencia ficción',
                            'fantasy' => 'Fantasía',
                            'history' => 'Historia y ensayo',
                        ],
                        'required' => true,
                    ]); ?>

                    <?php component('form-input', [
                        'type' => 'radio',
                        'name' => 'formato',
                        'label' => 'Formato preferido *',
                        'class' => 'campo',
                        'value' => $values['formato'] ?? 'Papel',
                        'error' => $errors['formato'] ?? '',
                        'options' => [
                            'Papel' => 'Papel',
                            'Digital' => 'Digital',
                        ],
                        'required' => true,
                    ]); ?>

                    <?php component('textarea', [
                        'name' => 'comentario',
                        'label' => 'Autor o libro recomendado',
                        'class' => 'campo completo',
                        'value' => $values['comentario'] ?? '',
                        'error' => $errors['comentario'] ?? '',
                        'placeholder' => 'Ej.: La sombra del viento, de Carlos Ruiz Zafón',
                        'rows' => 3,
                    ]); ?>
                </div>

                <button type="submit" class="boton--bloque">Registrar socio</button>
            </form>
        </div>

        <footer class="tarjeta__pie">
            <span>Club de Lectura · Santander</span>
            <span>Alta de socios con PHP</span>
        </footer>
    </main>
</body>
</html>
