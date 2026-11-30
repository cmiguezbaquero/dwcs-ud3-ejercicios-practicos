<?php

session_start();

// 1. Comprobar si el usuario está autenticado.
// Si no existe id_usuario (o el dato que guardes al hacer login), no ha iniciado sesión -> redirige a login.php.
if (!isset($_SESSION['id_usuario'], $_SESSION['usuario'], $_SESSION['rol'])) {
    header('Location: login.php');
    exit;
}

// Si el examen dice: "si es admin, redirige a admin.php" o al revés, aquí pondrías el if/header/exit correspondiente.

// Escapar SIEMPRE datos que vienen de sesión o usuario al imprimirlos en HTML (evita XSS)
$usuario = htmlspecialchars((string) $_SESSION['usuario'], ENT_QUOTES, 'UTF-8');
$rol     = htmlspecialchars((string) $_SESSION['rol'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Zona privada</title>
</head>
<body>
    <h1>Bienvenido/a, <?= $usuario ?> (Rol: <?= $rol ?>)</h1>
    <p>Contenido exclusivo para usuarios autenticados.</p>
    <a href="logout.php">Cerrar sesión</a>
</body>
</html>
