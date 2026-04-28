<?php
session_start();
require_once "../config/config.php";

// 1. Validaciones de seguridad y contenido
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    header("Location: ../views/catalogo.php?error=carrito_vacio");
    exit;
}

$user_id = $_SESSION['user_id'];
$total_pedido = 0;

// Calculamos el total antes de procesar
foreach ($_SESSION['carrito'] as $item) {
    $total_pedido += $item['precio'] * $item['cantidad'];
}

try {
    // Iniciamos una transacción para asegurar que se guarden ambas tablas o ninguna
    $pdo->beginTransaction();

    // 2. Insertar en la tabla 'pedidos'
    $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, total, estado, fecha) VALUES (?, ?, 'Pendiente', NOW())");
    $stmt->execute([$user_id, $total_pedido]);
    
    // Obtenemos el ID del pedido recién creado
    $pedido_id = $pdo->lastInsertId();

    // 3. Insertar cada producto en 'detalle_pedidos'
    $stmt_detalle = $pdo->prepare("INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");

    foreach ($_SESSION['carrito'] as $id_producto => $detalles) {
        $stmt_detalle->execute([
            $pedido_id,
            $id_producto,
            $detalles['cantidad'],
            $detalles['precio']
        ]);
    }

    // Si todo salió bien, confirmamos los cambios
    $pdo->commit();

    // 4. Limpiamos el carrito y redirigimos
    unset($_SESSION['carrito']);
    header("Location: ../views/mis_pedidos.php?success=pedido_realizado");
    exit;

} catch (PDOException $e) {
    // Si algo falla, revertimos cualquier cambio en la DB
    $pdo->rollBack();
    die("Error al procesar la compra: " . $e->getMessage());
}