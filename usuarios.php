<?php

/**
 * Busca un usuario en el fichero JSON por su nombre de usuario.
 * Si el examen pide buscar por otro campo (ej. "email"), cambia la clave comparada.
 *
 * @param string $username
 * @return array<string, mixed>|null
 */
function getUsuarioByUserName(string $username): ?array
{
    // 1. Leer el contenido del JSON (si el archivo está en otra subcarpeta, ajusta la ruta)
    $contenido = file_get_contents(__DIR__ . '/usuarios.json');
    if ($contenido === false) {
        return null; // Evita errores si no se puede leer el archivo
    }

    // 2. Decodificar JSON a array asociativo (el segundo parámetro true es clave para obtener arrays y no stdClass)
    $usuarios = json_decode($contenido, true);
    if (!is_array($usuarios)) {
        return null; // JSON mal formado o vacío
    }

    // 3. Recorrer usuarios y buscar coincidencia exacta de nombre de usuario
    foreach ($usuarios as $usuario) {
        if (($usuario['usuario'] ?? null) === $username) {
            return $usuario; // Devuelve el array del usuario (id, usuario, password, rol...)
        }
    }

    // 4. Si no existe, devolvemos null (en validar.php se tratará como credencial incorrecta)
    return null;
}

// --- UTILIDAD PARA GENERAR HASHES EN EL EXAMEN ---
// Si el examen te da una contraseña en texto plano (ej. "abc123.") y te pide meter su hash en usuarios.json:
// 1. Ejecuta temporalmente este echo en un archivo de prueba o por CLI:
//    echo password_hash('abc123.', PASSWORD_BCRYPT) . PHP_EOL;
// 2. Copia el hash generado ($2y$10$...) en el campo "password" de usuarios.json.
//    Cada ejecución genera un hash distinto por el salt aleatorio, pero password_verify() los reconocerá todos.
