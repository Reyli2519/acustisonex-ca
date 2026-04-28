<?php
session_start();
require_once "../config/config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['user_rol'] === 'admin') {
    $pedido_id = $_POST['pedido_id'];
    $nuevo_estado = $_POST['estado'];

    try {
        $stmt = $pdo->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
        $stmt->execute([$nuevo_estado, $pedido_id]);
        
        header("Location: ../views/detalle_pedido.php?id=" . $pedido_id . "&msj=1");
    } catch (PDOException $e) {
        die("Error al actualizar: " . $e->getMessage());
    }
}