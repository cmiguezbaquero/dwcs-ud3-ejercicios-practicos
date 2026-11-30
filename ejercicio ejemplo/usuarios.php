<?php

// $username es la variable que recibe el nombre escrito en el formulario
function getUsuarioByUserName($username)
{
    // 1. file_get_contents() lee el archivo de texto entero y lo mete en el string $contenido
    $contenido = file_get_contents("usuarios.json");

    // 2. json_decode(..., true) convierte ese texto JSON en un array de arrays asociativos.
    //    El 'true' es OBLIGATORIO para poder usar corchetes como $usuario['usuario'].
    $usuarios = json_decode($contenido, true);

    // 3. foreach ($array as $elemento): recorre la lista de usuarios uno por uno.
    //    En cada vuelta, $usuario es un array con las claves del JSON: 'id', 'usuario', 'password', 'rol'.
    foreach ($usuarios as $usuario) {
        // $usuario['usuario'] -> accede a la clave 'usuario' del JSON (si en el examen la clave se llama 'nombre' o 'email', cambias 'usuario' por esa clave)
        // === $username -> compara si coincide exactamente con el que buscamos
        if ($usuario['usuario'] === $username) {
            return $usuario; // Devuelve el array completo de ese usuario y sale de la función
        }
    }

    // Si termina el foreach y no encontró ninguno, devuelve null
    return null;
}
