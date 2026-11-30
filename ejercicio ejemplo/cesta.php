<?php
session_start();

// --- AÑADIR ELEMENTO A $_SESSION['cesta'] (anadir.php) ---
// Supongamos que llega un producto con $id (por POST o GET)
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // !isset($_SESSION['cesta']) -> si es el primer producto y aún no existe el array 'cesta' en $_SESSION, lo creamos vacío
    if (!isset($_SESSION['cesta'])) {
        $_SESSION['cesta'] = [];
    }

    // $_SESSION['cesta'] es un array donde:
    //   - la CLAVE ($id) es el identificador del producto (ej. 1)
    //   - el VALOR es la cantidad (ej. 2)
    // ($_SESSION['cesta'][$id] ?? 0) + 1 -> si ya estaba, coge su cantidad y suma 1; si no estaba, parte de 0 y suma 1.
    $_SESSION['cesta'][$id] = ($_SESSION['cesta'][$id] ?? 0) + 1;
}

// --- RECORRER $_SESSION['cesta'] PARA MOSTRARLO (cesta.php) ---
// Si $_SESSION['cesta'] no existe aún, usamos [] vacío para que el foreach no dé error
$cesta = $_SESSION['cesta'] ?? [];

// foreach ($cesta as $id => $cantidad):
// Como es un array asociativo clave => valor, este foreach saca:
//   - en $id: la clave (el ID del producto)
//   - en $cantidad: el valor (cuántas unidades hay de ese producto)
foreach ($cesta as $id => $cantidad) {
    // $productos[$id] busca en el catálogo el producto cuya clave es $id
    $producto = $productos[$id];
    $subtotal = $producto['precio'] * $cantidad;
}

// --- ELIMINAR SOLO LA CESTA SIN CERRAR SESIÓN (vaciar.php) ---
// unset($_SESSION['cesta']) borra únicamente la clave 'cesta', pero $_SESSION['usuario'] sigue intacto
unset($_SESSION['cesta']);
header("Location: cesta.php");
exit;
