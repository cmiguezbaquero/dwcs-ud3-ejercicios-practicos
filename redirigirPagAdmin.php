<?php

session_start();

// PASO 1: ¿Está autenticado?
// Si NO ha iniciado sesión, redirige a login.php (no se queda en admin.php).
if (!isset($_SESSION['id_usuario'], $_SESSION['usuario'], $_SESSION['rol'])) {
    header('Location: login.php');
    exit;
}

// PASO 2: ¿Tiene el permiso / rol necesario?
// Si SÍ está autenticado (ej. rol 'user'), pero NO es 'admin':
// - Si el enunciado pide "mostrar mensaje de acceso denegado y detener la ejecución": haz esto.
// - Si el enunciado en su lugar pide "redirigir a privada.php": cambia el bloque por header('Location: privada.php'); exit;
if ($_SESSION['rol'] !== 'admin') {
    http_response_code(403);
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Acceso denegado</title>
    </head>
    <body>
        <h1>Acceso denegado</h1>
        <p>No tienes permisos suficientes para acceder a esta página.</p>
        <a href="privada.php">Ir a la zona privada</a>
    </body>
    </html>
    <?php
    exit; // Detiene la ejecución para que no se renderice nada más debajo
}

$usuario = htmlspecialchars((string) $_SESSION['usuario'], ENT_QUOTES, 'UTF-8');
$rol     = htmlspecialchars((string) $_SESSION['rol'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de administración</title>
</head>
<body>
    <h1>Panel de administración</h1>
    <p>Bienvenido/a, <?= $usuario ?> (Rol: <?= $rol ?>)</p>
    <a href="privada.php">Zona privada</a>
    <a href="logout.php">Cerrar sesión</a>
</body>
</html>
