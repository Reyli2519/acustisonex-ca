<?php
session_start();
require_once "../config/config.php";

if (!isset($_SESSION['user_id']) || !isset($_SESSION['carrito']) || count($_SESSION['carrito']) == 0) {
    header("Location: catalogo.php");
    exit;
}

$total = 0;
$productos_carrito = [];

// Buscamos los detalles de los productos que están en el carrito
if (!empty($_SESSION['carrito'])) {
    $ids = implode(',', array_keys($_SESSION['carrito']));
    $stmt = $pdo->query("SELECT * FROM productos WHERE id IN ($ids)");
    $productos_carrito = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Pedido | Acustisonexs</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { display: flex; background: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; }
        .main-content { margin-left: 260px; padding: 50px; width: 100%; box-sizing: border-box; }
        .checkout-card { background: white; border-radius: 20px; padding: 30px; max-width: 800px; margin: 0 auto; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }
        .item-checkout { display: flex; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid #f1f5f9; }
        .btn-confirmar { width: 100%; padding: 18px; background: #0f172a; color: white; border: none; border-radius: 12px; font-weight: 700; font-size: 1.1rem; cursor: pointer; transition: 0.3s; margin-top: 20px; }
        .btn-confirmar:hover { background: #3b82f6; }
    </style>
</head>
<body>
    <?php include "includes/sidebar_cliente.php"; ?>

    <main class="main-content">
        <div class="checkout-card">
            <h1 style="margin-bottom: 30px; font-weight: 800;">Resumen de tu Pedido</h1>
            
            <?php foreach ($productos_carrito as $p): 
                $subtotal = $p['precio'] * $_SESSION['carrito'][$p['id']];
                $total += $subtotal;
            ?>
            <div class="item-checkout">
                <div>
                    <b style="display: block;"><?php echo $p['nombre']; ?></b>
                    <span style="color: #64748b; font-size: 0.9rem;">Cantidad: <?php echo $_SESSION['carrito'][$p['id']]; ?> unidades</span>
                </div>
                <div style="font-weight: 700;">Bs. <?php echo number_format($subtotal, 2, ',', '.'); ?></div>
            </div>
            <?php endforeach; ?>

            <div style="margin-top: 30px; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 1.2rem; font-weight: 600;">Total a pagar:</span>
                <span style="font-size: 2rem; font-weight: 800; color: #0f172a;">Bs. <?php echo number_format($total, 2, ',', '.'); ?></span>
            </div>

            <form action="../controllers/finalizar_compra.php" method="POST">
    <button type="submit" class="btn-premium">Confirmar y Realizar Pedido</button>
</form>
        </div>
    </main>
</body>
</html>