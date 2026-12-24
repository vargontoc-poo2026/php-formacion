<?php

declare(strict_types=1);

session_start();

$aviso = '';
$titulo = 'Lista de la compra · Sesiones PHP';

function addProduct(string $art, string $cant, string &$error): void
{
    $art = trim($art);
    $cant = trim($cant);

    if ($art === '' || $cant === '' || !is_numeric($cant)) {
        $error = 'Datos incorrectos. Introduce un artículo y una cantidad válida.';
        return;
    }

    if ((int) $cant < 1 || (int) $cant > 99) {
        $error = 'Introduce una cantidad entre 1 y 99 unidades.';
        return;
    }

    $_SESSION['lista-compra'][] = [
        'articulo' => $art,
        'cantidad' => (int) $cant,
    ];
}

function cleanProducts(): void
{
    unset($_SESSION['lista-compra']);
}

if (!isset($_SESSION['lista-compra']) || !is_array($_SESSION['lista-compra'])) {
    $_SESSION['lista-compra'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['addProduct'])) {
        addProduct(
            is_scalar($_POST['articulo'] ?? '') ? (string) $_POST['articulo'] : '',
            is_scalar($_POST['cantidad'] ?? '') ? (string) $_POST['cantidad'] : '',
            $aviso
        );
    }

    if (isset($_POST['vaciar'])) {
        cleanProducts();
    }
}

$products = $_SESSION['lista-compra'] ?? [];
$total = 0;
foreach ($products as $product) {
    $total += (int) $product['cantidad'];
}
$totalProductos = count($products);
$resumenUnidades = $total === 1 ? '1 unidad' : $total . ' unidades';
?>
<!DOCTYPE html>
<html lang="es">
<?php
component('header', [
    'title' => $titulo,
    'styles' => ['/global.css', '/apps/application-01.css']
])
?>

<body>
    <main class="tarjeta tarjeta--app">
        <header class="cabecera">
            <div class="cabecera__texto">
                <span class="cabecera__eyebrow">Lista de la compra · Sesiones PHP</span>
                <h1>Lista de la compra (<?= $total ?>)</h1>
                <span class="cabecera__subtitulo">Añade artículos y conserva tu lista durante la sesión</span>
            </div>
            <span class="cabecera__etiqueta"><?= $totalProductos ?> productos</span>
        </header>

        <div class="tarjeta__cuerpo">
            <p class="intro">Escribe el artículo y la cantidad que quieres añadir a tu lista de la compra.</p>

            <?php if ($aviso !== ''): ?>
                <p class="aviso aviso--error"><?= e($aviso) ?></p>
            <?php endif; ?>

            <!-- Formulario: añadir al carrito -->
            <form class="fila-form" method="post">
                <?php component('form-input', [
                    'type' => 'text',
                    'name' => 'articulo',
                    'label' => 'Artículo *',
                    'class' => 'campo',
                    'value' => '',
                    'error' => '',
                    'placeholder' => 'Ej.: Leche entera',
                    'required' => true,
                ]); ?>

                <?php component('form-input', [
                    'type' => 'number',
                    'name' => 'cantidad',
                    'label' => 'Cantidad *',
                    'class' => 'campo',
                    'value' => '1',
                    'error' => '',
                    'min' => 1,
                    'max' => 99,
                    'required' => true,
                ]); ?>

                <button type="submit" name="addProduct">Añadir</button>
            </form>

            <?php if ($totalProductos === 0): ?>
                <p class="vacio">Todavía no has añadido ningún producto.</p>
            <?php else: ?>
                <!-- Eliminar elementos del carrito -->
                <form class="acciones" method="post">
                    <button class="btn-rojo" type="submit" name="vaciar">Eliminar datos</button>
                </form>

                <!-- Tabla de resultado -->
                <div class="tabla-envoltorio">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Artículo</th>
                                <th>Cantidad</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $i => $product): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= e((string) $product['articulo']) ?></td>
                                    <td><?= (int) $product['cantidad'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <footer class="tarjeta__pie">
            <span>Lista de la compra · Sesiones PHP</span>
            <span><?= e($resumenUnidades) ?> en total</span>
        </footer>
    </main>
</body>

</html>
