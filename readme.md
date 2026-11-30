## Parte 2: Regla de oro si un `.php` lleva HTML

* **Todo lo que toca cabeceras o sesión va ARRIBA DEL TODO del archivo, ANTES de `<!DOCTYPE html>` y ANTES de cualquier `echo`:**
  * `session_start();`
  * `setcookie(...);`
  * `header("Location: ..."); exit;`
* Si pones cualquiera de esas tres cosas después de empezar el HTML o tras un `echo`, PHP dará error de cabeceras ya enviadas.
* **En cada archivo `.php` que lea o escriba `$_SESSION`, pon `session_start();` arriba del todo.**
* **Siempre pon `exit;` justo después de `header("Location: ...");`.**
* **Siempre usa `htmlspecialchars(...)` al imprimir datos dinámicos en el HTML** (`$_SESSION['usuario']`, `$_SESSION['rol']`, mensajes de error, valores de cookies).

---

## Parte 3: Traductor de enunciados — ¿Qué pide y qué hago?

### Caso 1: "Generar las contraseñas / sustituir `HASH_DE_LA_CONTRASEÑA` en `usuarios.json`"
* **Qué archivo tocar:** `usuarios.json` (usando un script temporal `hash.php` que luego borras).
* **Qué hacer:**
  1. Ejecuta en un archivo temporal:
     ```php
     <?php
     echo password_hash("abc123.", PASSWORD_BCRYPT);
     ```
  2. Copia el texto generado (`$2y$10$...`) y pégalo entre comillas en `usuarios.json` sustituyendo `"HASH_DE_LA_CONTRASEÑA"`.
  3. Borra el archivo temporal.

### Caso 2: "Modificar el proceso de autenticación / guardar datos en sesión y redirigir según rol"
* **Qué archivo tocar:** `validar.php` (dentro del `if ($usuario !== null && password_verify($password, $usuario['password']))`, tras `session_start()`).
* **Qué hacer:**
  1. Guardar en `$_SESSION` los datos pedidos sacándolos del array `$usuario` del JSON (**nunca** la contraseña):
     ```php
     $_SESSION['id_usuario'] = $usuario['id'];
     $_SESSION['usuario']    = $usuario['usuario'];
     $_SESSION['rol']        = $usuario['rol'];
     ```
  2. Redirigir según el rol (siempre con `exit` tras `header`):
     ```php
     if ($_SESSION['rol'] === 'admin') {
         header("Location: admin.php");
         exit;
     }

     if ($_SESSION['rol'] === 'user') {
         header("Location: privada.php");
         exit;
     }
     ```

### Caso 3: "Crear página de administración / solo usuarios autenticados con rol X"
* **Qué archivo tocar:** `admin.php` (o el archivo restringido que pidan), **arriba del todo antes de `<!DOCTYPE html>`**.
* **Qué hacer (en este orden exacto):**
  1. Comprobar que está autenticado (si no, a `login.php`).
  2. Comprobar que tiene el rol permitido (si no, mensaje de acceso denegado y `exit`).
  ```php
  <?php
  session_start();

  // 1º: ¿Está autenticado? Si no existe $_SESSION['rol'], no ha iniciado sesión -> login.php
  if (!isset($_SESSION['rol'])) {
      header("Location: login.php");
      exit;
  }

  // 2º: ¿Tiene el rol 'admin'? Si es otro rol (ej. 'user'), acceso denegado y cortar página
  if ($_SESSION['rol'] !== 'admin') {
      echo "<p>Acceso denegado</p>";
      exit;
  }
  ?>
  ```

### Caso 4: "Mostrar información del usuario desde `$_SESSION` sin volver a consultar `usuarios.json`"
* **Qué archivo tocar:** dentro del `<body>` HTML de `privada.php` y `admin.php`.
* **Qué hacer:** imprimir las variables guardadas en `$_SESSION` usando `htmlspecialchars()`:
  ```html
  <h1>
      Bienvenido/a, <?= htmlspecialchars($_SESSION['usuario']) ?>
      Rol: <?= htmlspecialchars($_SESSION['rol']) ?>
  </h1>
  ```

### Caso 5: "Crear, leer o eliminar una cookie"
* **Qué archivo tocar:** **arriba del todo** del `.php` correspondiente (ej. `index.php`), **antes de `<!DOCTYPE html>`**.
* **Qué hacer:**
  * **Crear / actualizar (ej. 30 días):**
    ```php
    setcookie('idioma', $idioma, time() + 60 * 60 * 24 * 30, '/');
    header("Location: index.php"); // Obligatorio redirigir para verla en $_COOKIE en la siguiente petición
    exit;
    ```
  * **Eliminar (mismo nombre, misma ruta `'/'`, valor vacío `''` y fecha pasada):**
    ```php
    setcookie('idioma', '', time() - 3600, '/');
    header("Location: index.php");
    exit;
    ```
  * **Leer (con valor por defecto):**
    ```php
    $idioma = $_COOKIE['idioma'] ?? 'gl';
    ```

### Caso 6: "Añadir o eliminar elementos de una sesión (sin destruir la sesión)"
* **Qué archivo tocar:** script de acción (`anadir.php`, `vaciar.php`) o arriba del `.php` tras `session_start()`.
* **Qué hacer:**
  * **Añadir / incrementar:**
    ```php
    if (!isset($_SESSION['cesta'])) {
        $_SESSION['cesta'] = [];
    }
    $_SESSION['cesta'][$id] = ($_SESSION['cesta'][$id] ?? 0) + 1;
    ```
  * **Eliminar solo un elemento o vaciar `$_SESSION['cesta']` SIN cerrar sesión (NO usar `session_destroy()`):**
    ```php
    unset($_SESSION['cesta']);
    header("Location: cesta.php");
    exit;
    ```

### Caso 7: "Cerrar sesión por completo (`logout.php`)"
* **Qué archivo tocar:** `logout.php`.
* **Qué hacer:**
  ```php
  <?php
  session_start();
  $_SESSION = [];

  if (ini_get("session.use_cookies")) {
      $params = session_get_cookie_params();
      setcookie(
          session_name(),
          '',
          time() - 42000,
          $params['path'],
          $params['domain'],
          $params['secure'],
          $params['httponly']
      );
  }

  session_destroy();
  header("Location: login.php");
  exit;
  ```

---

## Parte 4: Guía rápida de claves y símbolos en PHP

* **`$variable`**: variables normales (`$usuario`, `$id`, `$idioma`).
* **`$_POST['clave']` / `$_GET['clave']`**: la `'clave'` es el `name="..."` del `<input>` o `<select>` del formulario HTML (o `?clave=valor` en la URL).
* **`$_COOKIE['clave']`**: la `'clave'` es el primer argumento usado en `setcookie('clave', ...)`.
* **`$_SESSION['clave']`**: la `'clave'` es el nombre que tú eliges para guardar datos en sesión (`'id_usuario'`, `'usuario'`, `'rol'`, `'cesta'`, `'error_login'`).
* **`$usuario['clave']`**: la `'clave'` debe coincidir **exactamente** con la propiedad del `usuarios.json` (`"id"`, `"usuario"`, `"password"`, `"rol"`).
* **`isset($x)` vs `!isset($x)`**:
  * `isset($x)`: *"existe y no es null"* (antes de leer o hacer `unset`).
  * `!isset($x)`: *"NO existe"* (para echar a quien no tiene sesión o inicializar `$_SESSION['cesta'] = []` la primera vez).
* **`foreach ($lista as $item)`**: recorre una lista simple (ej. lista de usuarios del JSON).
* **`foreach ($array as $clave => $valor)`**: recorre un array asociativo cuando necesitas clave y valor (ej. `$_SESSION['cesta']` donde `$id => $cantidad`).

---

## Parte 5: Código completo de referencia (`usuarios.php`, `login.php`, `validar.php`)

### `usuarios.php`
```php
<?php

function getUsuarioByUserName($username)
{
    $contenido = file_get_contents("usuarios.json");
    $usuarios = json_decode($contenido, true);

    foreach ($usuarios as $usuario) {
        if ($usuario['usuario'] === $username) {
            return $usuario;
        }
    }

    return null;
}
```

### `login.php`
```php
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
</head>
<body>
    <h1>Iniciar sesión</h1>

    <?php if (isset($_SESSION['error_login'])): ?>
        <p style="color: red;"><?= htmlspecialchars($_SESSION['error_login']) ?></p>
        <?php unset($_SESSION['error_login']); ?>
    <?php endif; ?>

    <form action="validar.php" method="POST">
        <label for="usuario">Usuario</label>
        <input type="text" name="usuario" id="usuario" required>

        <label for="password">Contraseña</label>
        <input type="password" name="password" id="password" required>

        <button type="submit">Entrar</button>
    </form>
</body>
</html>
```

### `validar.php`
```php
<?php

require_once 'usuarios.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

if (
    !isset($_POST['usuario'], $_POST['password']) ||
    !is_string($_POST['usuario']) ||
    !is_string($_POST['password'])
) {
    header("Location: login.php");
    exit;
}

$username = $_POST['usuario'];
$password = $_POST['password'];

$usuario = getUsuarioByUserName($username);

if ($usuario !== null && password_verify($password, $usuario['password'])) {
    session_start();

    $_SESSION['id_usuario'] = $usuario['id'];
    $_SESSION['usuario']    = $usuario['usuario'];
    $_SESSION['rol']        = $usuario['rol'];

    if ($_SESSION['rol'] === 'admin') {
        header("Location: admin.php");
        exit;
    }

    if ($_SESSION['rol'] === 'user') {
        header("Location: privada.php");
        exit;
    }
} else {
    session_start();
    $_SESSION['error_login'] = "Usuario o contraseña incorrectos.";
    header("Location: login.php");
    exit;
}
```