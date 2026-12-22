<?php

declare(strict_types=1);
session_start();

unset($_SESSION['ejercicio-login']);
header('Location: login.php?salir=1');
exit;
