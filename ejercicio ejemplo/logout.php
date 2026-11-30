<?php
// --- EN logout.php (Cierre total de sesión) ---
session_start();

// 1. Vacía todas las claves de $_SESSION en memoria
$_SESSION = [];

// 2. Borra la cookie PHPSESSID del navegador poniendo fecha pasada (time() - 42000)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), // Devuelve 'PHPSESSID'
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// 3. Borra el fichero de sesión en el servidor
session_destroy();

// 4. Devuelve al login
header("Location: login.php");
exit;
