<?php

// Obligatorio en TODO archivo que use $_SESSION, antes de tocar $_SESSION o imprimir HTML
session_start();

// Supongamos que el examen pide guardar productos en $_SESSION['cesta'] (id => cantidad)
// o añadir un elemento a un array/lista en sesión.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int) $_POST['id'];

    if ($id > 0) {
        // Si aún no existe la clave 'cesta' en la sesión, la inicializamos como array vacío
        if (!isset($_SESSION['cesta']) || !is_array($_SESSION['cesta'])) {
            $_SESSION['cesta'] = [];
        }

        // Si ya existía ese producto en la cesta, suma 1; si no, empieza en 0 + 1 = 1
        $_SESSION['cesta'][$id] = ($_SESSION['cesta'][$id] ?? 0) + 1;
    }
}

header('Location: cesta.php');
exit;
