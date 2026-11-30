<?php

require_once __DIR__ . '/usuarios.php';

// CASO A: Si intentan entrar a validar.php escribiendo la URL directamente (GET en vez de POST),
// se expulsa de vuelta a login.php.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit; // SIEMPRE poner exit después de header('Location: ...') para cortar la ejecución
}

// CASO B: Comprobar que existen los campos del formulario y que son cadenas de texto
// (si el examen cambia los names del <input>, por ejemplo a "user" y "clave", cámbialos aquí).
if (
    !isset($_POST['usuario'], $_POST['password']) ||
    !is_string($_POST['usuario']) ||
    !is_string($_POST['password'])
) {
    header('Location: login.php');
    exit;
}

// Recoger datos (trim quita espacios accidentales al inicio/final del usuario; a la contraseña NO conviene hacerle trim por si lleva espacios válidos)
$username = trim($_POST['usuario']);
$password = $_POST['password'];

// Buscar el usuario en el JSON
$usuario = getUsuarioByUserName($username);

// CASO C: Credenciales correctas:
// - El usuario existe ($usuario !== null)
// - password_verify() compara la contraseña plana con el hash guardado en JSON.
//   NUNCA uses == ni password_hash() para comprobar login.
if ($usuario !== null && password_verify($password, $usuario['password'])) {
    // Iniciar sesión SIEMPRE antes de escribir en $_SESSION
    session_start();

    // Buena práctica al iniciar sesión: regenerar el ID de sesión para evitar session fixation
    session_regenerate_id(true);

    // Guardar en sesión SOLO datos de identidad y rol (NUNCA guardar $_POST['password'] ni el hash)
    // Si el examen pide guardar otros datos (ej. nombre completo o email), añádelos aquí:
    $_SESSION['id_usuario'] = $usuario['id'];
    $_SESSION['usuario']    = $usuario['usuario'];
    $_SESSION['rol']        = $usuario['rol'];

    // Redirección según rol:
    // Si el examen pide más roles (ej. "editor"), añade otro elseif o un switch/match.
    if ($_SESSION['rol'] === 'admin') {
        header('Location: admin.php');
        exit;
    }

    // Por defecto (ej. rol "user" o cualquier otro usuario autenticado) va a privada.php
    header('Location: privada.php');
    exit;
}

// CASO D: Credenciales incorrectas (usuario no existe o contraseña no coincide)
// Se guarda el mensaje de error en sesión para que login.php lo muestre una vez y lo borre con unset().
session_start();
$_SESSION['error_login'] = 'Usuario o contraseña incorrectos.';

header('Location: login.php');
exit;
