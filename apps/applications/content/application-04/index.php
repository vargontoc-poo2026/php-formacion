<?php

declare(strict_types=1);

session_start();

$aviso = "";

$titulo = 'Lista de la compra -Sesiones PHP';
$total = 0;

function addProduct(string $art, string $cant, int &$total, string &$error): void
{
    if ($art === '' || $cant === '' || !is_numeric($cant)) {
        $error = 'Datos incorrectos';
        return;
    }

    if ($cant === 0) {
        $error = "Introduce una cantidad entre 1 a 99 unideades";
        return;
    }

    $_SESSION['lista-compra'][] = [
        "articulo" => $art,
        "cantidad" => $cant
    ];

    foreach ($_SESSION['lista-compra'] as $prod) {
        $total += $prod['cantidad'];
    }
}

function cleanProducts(int &$total)
{
    unset($_SESSION['lista-compra']);
    $total = 0;
}

if (!isset($_SESSION['lista-compra'])) {
    $_SESSION['lista-compra'] = [];
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['addProduct'])) {
        addProduct($_POST["articulo"], $_POST["cantidad"], $total, $aviso);
    }

    if (isset($_POST["vaciar"])) {
        cleanProducts($total);
    }
}
$products = $_SESSION['lista-compra'] ?? [];

?>
<!DOCTYPE html>
<html lang="en">
<?php
component('header', [
    'title' => $titulo,
    'styles' => ['/global.css', '/apps/application-01.css']
])
?>

<body>
    <div class="tarjeta">
        <h1>Lista de la compra (<?= $total ?>) </h1>
    </div>
    <?php if ($aviso !== ""): ?>
        <p class="aviso"><?= $aviso ?> </p>
    <?php endif; ?>

    <!-- Formulario: Añadir al carrito  -->
    <form class="fila-form" method="post">
        <?php component('form-input', [
            'type' => 'text',
            'name' => 'articulo',
            'label' => 'Articulo *',
            'class' => '',
            'value' => '',
            'error' => '',
            'placeholder' => 'Ej.: Leche entera',
            'required' => true,
        ]); ?>

        <?php component('form-input', [
            'type' => 'number',
            'name' => 'cantidad',
            'label' => 'Cantidad *',
            'class' => '',
            'value' => '1',
            'error' => '',
            'min' => 1,
            'max' => 99,
            'required' => true,
        ]); ?>

        <button type="submit" name="addProduct">Añadir</button>
    </form>
    <!-- Eliminar elementos del carrito  -->
    <form class="acciones" method="post">
        <button class="btn-rojo" type="submit" name="vaciar">Eliminar datos</button>
    </form>

    <!-- Tabla de resultado -->
    <?php if (empty($products)): ?>
        <p class="vacio">Todavia no has añadido ninún producto</p>
    <?php endif; ?>


    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Articulo</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $i => $product): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= $product['articulo'] ?></td>
                    <td><?= $product['cantidad'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>