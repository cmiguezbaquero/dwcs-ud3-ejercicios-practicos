<?php
// --- EN privada.php ---
session_start();

// !isset($_SESSION['rol']) -> "si NO existe la clave 'rol' en la sesión, es que no ha iniciado sesión"
if (!isset($_SESSION['rol'])) {
    header("Location: login.php");
    exit;
}
// En el HTML mostramos los datos guardados en $_SESSION con htmlspecialchars() para evitar inyección HTML/XSS
?>
<h1>Bienvenido/a, <?= htmlspecialchars($_SESSION['usuario']) ?> Rol: <?= htmlspecialchars($_SESSION['rol']) ?></h1>
