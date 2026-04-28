<?php
session_start();
require_once "../config/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nombre = trim($_POST['nombre']);
    $medidas = trim($_POST['medidas']); // Cambiado de $densidad a $medidas
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);

    // Validación rápida
    if (empty($nombre) || empty($medidas) || $precio <= 0) {
        header("Location: ../views/editar_producto.php?id=$id&error=datos_invalidos");
        exit;
    }

    try {
        // SQL actualizado con la nueva columna
        $sql = "UPDATE productos SET nombre = ?, medidas = ?, precio = ?, stock = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $medidas, $precio, $stock, $id]);

        header("Location: ../views/inventario.php?status=updated");
    } catch (PDOException $e) {
        echo "Error al actualizar: " . $e->getMessage();
    }
    exit;
}