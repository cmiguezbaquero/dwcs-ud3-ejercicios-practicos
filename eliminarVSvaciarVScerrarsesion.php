<?php

session_start();

// --- OPCIÓN 1: Eliminar SOLO una clave concreta de $_SESSION (ej. vaciar la cesta sin cerrar sesión) ---
// Úsala cuando te pidan "eliminar un elemento/variable de sesión" o "vaciar la cesta manteniendo la sesión".
unset($_SESSION['cesta']);
// (Si quisieras quitar solo un producto concreto de la cesta: unset($_SESSION['cesta'][$id]); )

// --- OPCIÓN 2: Vaciar TODAS las variables de sesión, pero manteniendo la sesión activa ---
// $_SESSION = []; // o session_unset();

// --- OPCIÓN 3: DESTRUIR / CERRAR LA SESIÓN POR COMPLETO (como en logout.php) ---
// Úsala cuando te pidan "cerrar sesión" o "destruir la sesión".
// 1. Vaciar array de sesión:
// $_SESSION = [];
// 2. Caducar la cookie de sesión del navegador (ej. PHPSESSID) con los mismos parámetros:
// if (ini_get('session.use_cookies')) {
//     $params = session_get_cookie_params();
//     setcookie(
//         session_name(),
//         '',
//         time() - 42000,
//         $params['path'],
//         $params['domain'],
//         $params['secure'],
//         $params['httponly']
//     );
// }
// 3. Borrar los datos de sesión en el servidor:
// session_destroy();

header('Location: cesta.php');
exit;
