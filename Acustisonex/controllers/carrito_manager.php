<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    $id = $_POST['producto_id'];
    $cantidad = intval($_POST['cantidad']);

    // Inicializar el carrito si no existe
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }

    if ($_POST['accion'] === 'agregar') {
        // Si el producto ya está en el carrito, sumamos la cantidad
        if (isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id] += $cantidad;
        } else {
            $_SESSION['carrito'][$id] = $cantidad;
        }
    }

    // Redirigir de vuelta al catálogo con éxito
    header("Location: ../views/catalogo.php?status=agregado");
    exit;
}