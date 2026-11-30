<?php

// require_once carga el archivo con la función getUsuarioByUserName() una sola vez
require_once 'usuarios.php';

// $_SERVER['REQUEST_METHOD'] indica si la página se pidió por GET o POST.
// !== 'POST' significa: "si NO viene de enviar el formulario por POST, échalo a login.php".
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit; // Corta el script para que no siga ejecutando nada más
}

// isset($a, $b) -> devuelve true si ambas existen y no son null.
// !isset(...)   -> el '!' niega, así que significa: "si NO existen usuario o password...".
// Las claves 'usuario' y 'password' vienen del atributo name="..." de los <input> del formulario HTML.
if (
    !isset($_POST['usuario'], $_POST['password']) ||
    !is_string($_POST['usuario']) ||
    !is_string($_POST['password'])
) {
    header("Location: login.php");
    exit;
}

// Guardamos en variables normales lo que llegó en $_POST
$username = $_POST['usuario'];
$password = $_POST['password'];

// Llamamos a la función de usuarios.php; $usuario será un array (si existe) o null (si no existe)
$usuario = getUsuarioByUserName($username);

// $usuario !== null -> comprueba que el usuario sí existía en el JSON.
// password_verify($password, $usuario['password']) ->
//    - 1er parámetro ($password): la contraseña escrita en el formulario (texto normal).
//    - 2º parámetro ($usuario['password']): el hash guardado en la clave 'password' del JSON.
if ($usuario !== null && password_verify($password, $usuario['password'])) {

    // Iniciamos sesión para poder guardar datos en el array superglobal $_SESSION
    session_start();

    // Creamos las claves que queramos dentro de $_SESSION.
    // A la izquierda: la clave nueva que inventamos para la sesión ('id_usuario', 'usuario', 'rol').
    // A la derecha: el valor sacado del array $usuario del JSON ($usuario['id'], $usuario['usuario'], $usuario['rol']).
    $_SESSION['id_usuario'] = $usuario['id'];
    $_SESSION['usuario']    = $usuario['usuario'];
    $_SESSION['rol']        = $usuario['rol'];

    // Redirección según el valor guardado en la clave 'rol' de $_SESSION
    if ($_SESSION['rol'] === 'admin') {
        header("Location: admin.php");
        exit;
    }

    if ($_SESSION['rol'] === 'user') {
        header("Location: privada.php");
        exit;
    }
} else {
    // Si falló usuario o contraseña:
    session_start();
    // Guardamos el mensaje de error en la clave 'error_login' de $_SESSION
    $_SESSION['error_login'] = "Usuario o contraseña incorrectos.";
    header("Location: login.php");
    exit;
}
