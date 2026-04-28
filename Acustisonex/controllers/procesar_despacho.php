<?php
session_start();
require_once "../config/config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pedido_id'])) {
    $pedido_id = $_POST['pedido_id'];

    try {
        $pdo->beginTransaction();

        // 1. Obtener los productos de este pedido y el stock actual de una vez
        $stmtItems = $pdo->prepare("
            SELECT dp.producto_id, dp.cantidad, pr.stock as stock_actual, pr.nombre 
            FROM detalle_pedidos dp 
            JOIN productos pr ON dp.producto_id = pr.id 
            WHERE dp.pedido_id = ?
        ");
        $stmtItems->execute([$pedido_id]);
        $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

        foreach ($items as $item) {
            // Validación: ¿Hay suficientes unidades?
            if ($item['stock_actual'] < $item['cantidad']) {
                throw new Exception("Stock insuficiente para el producto: " . $item['nombre']);
            }

            // 2. Restar las unidades del inventario
            $updateInv = $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
            $updateInv->execute([$item['cantidad'], $item['producto_id']]);
        }

        // 3. Cambiar estatus del pedido a 'Entregado'
        $updatePedido = $pdo->prepare("UPDATE pedidos SET estatus = 'Entregado' WHERE id = ?");
        $updatePedido->execute([$pedido_id]);

        $pdo->commit();
        // Redirigimos al nuevo nombre del archivo: pedidos.php
        header("Location: ../views/pedidos.php?msg=despacho_exitoso");

    } catch (Exception $e) {
        $pdo->rollBack();
        // Redirigimos con un mensaje de error
        header("Location: ../views/detalle_pedido.php?id=$pedido_id&error=" . urlencode($e->getMessage()));
    }
} else {
    header("Location: ../views/pedidos.php");
}