<?php

declare(strict_types=1);
session_start();

if (!isset($_SESSION['ejercicio-login'])) {
    header('Location: /login.php?salir=1');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel privado</title>
</head>

<body>
    <h1>Hola, <?= htmlspecialchars($_SESSION['ejercicio-login']['nombre']) ?></h1>
    <p>Tu rol es: <strong><?= htmlspecialchars($_SESSION['ejercicio-login']['rol']) ?> </strong> </p>
    <form action="logout.php" method="post">
        <button type="submit">Cerrar sesión</button>
    </form>
</body>

</html>