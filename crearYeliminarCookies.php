<?php

// Duración habitual en los ejercicios: 30 días en segundos
// (Si el examen pide 1 hora: time() + 3600; si pide cookie de sesión al cerrar navegador: omite expires o pon 0)
$duracion30Dias = time() + (60 * 60 * 24 * 30);

// --- 1. CREAR O ACTUALIZAR COOKIE ---
// IMPORTANTE: setcookie() debe ejecutarse ANTES de cualquier echo o HTML.
// Si el examen cambia el nombre de la cookie (ej. "tema", "historial", "visitas"), cambia 'idioma' por el nombre pedido.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_idioma'])) {
    $idiomaElegido = $_POST['idioma'] ?? 'gl';
    $idiomasValidos = ['gl', 'es']; // Lista blanca de valores permitidos

    if (in_array($idiomaElegido, $idiomasValidos, true)) {
        // Evita guardar booleanos (true/false); si necesitas un flag, usa '1' o '0'
        setcookie('idioma', $idiomaElegido, [
            'expires'  => $duracion30Dias,
            'path'     => '/',       // '/' disponible en todo el sitio; '/tienda/' solo en esa ruta y subrutas
            'httponly' => true,      // Impide acceso desde JS (document.cookie)
            'samesite' => 'Lax',     // Protección básica frente a CSRF
            // 'secure' => true,     // Actívalo si el enunciado exige solo HTTPS
        ]);
    }

    // REGLA DE ORO: una cookie creada/modificada con setcookie() NO aparece en $_COOKIE
    // en esta misma petición. Redirigimos para que el navegador haga una nueva petición y ya venga en $_COOKIE.
    header('Location: index.php');
    exit;
}

// --- 2. ELIMINAR COOKIE ---
// Para borrar una cookie, se llama a setcookie() con el MISMO nombre y MISMO path/domain que al crearla,
// valor vacío '' y una fecha de caducidad en el pasado (ej. time() - 3600).
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_idioma'])) {
    setcookie('idioma', '', [
        'expires'  => time() - 3600,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    // Redirigimos también tras borrar para reflejar el cambio limpiamente en la siguiente petición
    header('Location: index.php');
    exit;
}

// --- 3. CONSULTAR COOKIE ---
// Si la cookie no existe (primera visita o tras eliminarla), usamos un valor por defecto.
$idioma = $_COOKIE['idioma'] ?? 'gl';

// Comprobación defensiva por si el usuario manipuló la cookie en el navegador
if (!in_array($idioma, ['gl', 'es'], true)) {
    $idioma = 'gl';
}
