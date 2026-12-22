<?php

declare(strict_types=1);
$error = '';

session_start();
$usuarios = require __DIR__ . '/usuarios.php';

$esEnvio = $_SERVER['REQUEST_METHOD'] === 'POST';
$clave = $_POST['clave'] ?? '';
$usuario = trim($_POST['usuario'] ?? '');
$haSalido = isset($_GET['salir']);

if (isset($_SESSION['ejercicio-login'])) {
    header('Location: panel.php');
    exit;
}

if ($esEnvio) {
    $datos = $usuarios[$usuario] ?? '';

    if ($datos !== null && $datos !== '' && password_verify($clave, $datos['hash'])) {
        session_regenerate_id(true);

        $_SESSION['ejercicio-login'] = [
            'usuario' => $usuario,
            'nombre' => $datos['nombre'],
            'rol' => $datos['rol']
        ];

        header('Location: panel.php');
        exit;
    }
    $error = "Usuario o contraseña incorrectas";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
</head>

<body>
    <h1>Iniciar sesión</h1>
    <?php if ($haSalido): ?>
        <p style="color: green">Has cerrado la sesión</p>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <p style="color: red"><?= htmlspecialchars($error) ?> </p>
    <?php endif; ?>

    <form action="" method="post">
        <div class="form-input">
            <label for="usuario">Usuario:</label>
            <input type="text" name="usuario" id="usuario">
        </div>

        <div class="form-input">
            <label for="clave">Contraseña:</label>
            <input type="password" name="clave" id="clave">
        </div>
        <button type="submit">Entrar</button>
    </form>


</body>

</html>