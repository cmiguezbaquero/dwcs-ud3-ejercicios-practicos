<?php
// --- EN admin.php ---
session_start();

// 1ª comprobación: ¿está logueado? Si no existe $_SESSION['rol'], lo mandamos a login.php
if (!isset($_SESSION['rol'])) {
    header("Location: login.php");
    exit;
}

// 2ª comprobación: sí está logueado, pero ¿su clave 'rol' es distinta de 'admin'?
if ($_SESSION['rol'] !== 'admin') {
    echo "<p>Acceso denegado</p>";
    exit; // Corta la página para que no cargue el panel de admin de debajo
}
?>
