<?php
session_start();
require_once "../config/config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['carrito'])) {
    $user_id = $_SESSION['user_id']; 
    $total = 0; 

    try {
        $pdo->beginTransaction();

        foreach ($_SESSION['carrito'] as $id => $cant) {
            $stmt = $pdo->prepare("SELECT precio, stock FROM productos WHERE id = ?");
            $stmt->execute([$id]);
            $prod = $stmt->fetch();
            $total += ($prod['precio'] * $cant);
        }

        // INSERTAR: Usando los nombres de tu captura de pantalla
        $stmtPed = $pdo->prepare("INSERT INTO pedidos (usuario_id, fecha, total, estado) VALUES (?, NOW(), ?, 'Pendiente')");
        $stmtPed->execute([$user_id, $total]);
        $pedido_id = $pdo->lastInsertId();

        foreach ($_SESSION['carrito'] as $id => $cant) {
            $insDetalle = $pdo->prepare("INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, (SELECT precio FROM productos WHERE id = ?))");
            $insDetalle->execute([$pedido_id, $id, $cant, $id]);

            $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?")->execute([$cant, $id]);
        }

        $pdo->commit();
        unset($_SESSION['carrito']);
        header("Location: ../views/mis_pedidos.php?success=1");

    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        die("Error al insertar pedido: " . $e->getMessage());
    }
}