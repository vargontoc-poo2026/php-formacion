<?php if (isset($error) && $error !== ''): ?>
    <p class="aviso"><?= $error ?></p>
<?php endif; ?>

<div class="filter-section">
    <form action="" method="get">
        <?php component('form-input', [
            'type' => 'text',
            'name' => 'filter',
            'label' => '',
            'class' => 'campo completo',
            'value' => '',
            'error' => '',
            'placeholder' => 'Buscar por nombre o apellido...',
            'required' => false,
        ]); ?>
        <button type="submit">Buscar</button>
    </form>
</div>

<div class="formulario-section">
    <form action="" method="post">

        <?php component('form-input', [
            'type' => 'text',
            'name' => 'nombre',
            'label' => 'Nombre',
            'class' => 'campo',
            'value' => '',
            'error' => '',
            'placeholder' => 'Ej: Ana',
            'required' => false,
        ]); ?>

        <?php component('form-input', [
            'type' => 'text',
            'name' => 'apellido',
            'label' => 'Apellido',
            'class' => 'campo',
            'value' => '',
            'error' => '',
            'placeholder' => 'Ej: Ana',
            'required' => false,
        ]); ?>


        <?php component('form-input', [
            'type' => 'tel',
            'name' => 'telefono',
            'label' => 'Teléfono',
            'class' => 'campo',
            'value' => '',
            'error' => '',
            'placeholder' => 'Ej: 666 22 22 22',
            'required' => false,
        ]); ?>

        <?php component('form-input', [
            'type' => 'email',
            'name' => 'correo',
            'label' => 'Correo electrónico',
            'class' => 'campo',
            'value' => '',
            'error' => '',
            'placeholder' => 'Ej: mimail@mail.es',
            'required' => false,
        ]); ?>

        <div>
            <button type="submit">+ Agregar Contacto</button>
        </div>
    </form>


</div>