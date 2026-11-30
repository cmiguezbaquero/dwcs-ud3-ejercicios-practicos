<?php
// Siempre al principio del archivo antes del HTML
session_start();

// --- PARTE A: COOKIES ---
// isset($_POST['guardar_idioma']) -> comprueba si se pulsó el botón con name="guardar_idioma"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_idioma'])) {
    // $_POST['idioma'] ?? 'gl' -> el operador '??' significa: "si existe $_POST['idioma'], úsalo; si no, usa 'gl'".
    $idioma = $_POST['idioma'] ?? 'gl';

    // setcookie('nombre_cookie', $valor, $caducidad, $ruta):
    // Crea la cookie 'idioma' durante 30 días (60 seg * 60 min * 24 h * 30 días) para todo el sitio ('/')
    setcookie('idioma', $idioma, time() + 60 * 60 * 24 * 30, '/');

    // Redirigimos porque $_COOKIE['idioma'] NO tiene el valor nuevo hasta la siguiente petición
    header("Location: index.php");
    exit;
}

// isset($_POST['eliminar']) -> comprueba si se pulsó el botón con name="eliminar"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar'])) {
    // Para borrar: MISMO nombre ('idioma'), valor vacío (''), fecha en el pasado (time() - 3600) y MISMA ruta ('/')
    setcookie('idioma', '', time() - 3600, '/');
    header("Location: index.php");
    exit;
}

// Leer la cookie: si existe $_COOKIE['idioma'] la coge; si no existe, pone 'gl' por defecto
$idioma = $_COOKIE['idioma'] ?? 'gl';
?>

<!-- --- PARTE B: MENSAJE DE ERROR DE SESIÓN EN LOGIN.PHP --- -->
<?php
// isset($_SESSION['error_login']) -> comprueba si validar.php guardó un error en la sesión
if (isset($_SESSION['error_login'])): ?>
    <p><?= htmlspecialchars($_SESSION['error_login']) ?></p>
    <?php
    // unset($_SESSION['error_login']) -> borra SOLO esa clave de la sesión para que si recargas la página desaparezca
    unset($_SESSION['error_login']);
endif;
?>
