<?php
session_start();
require_once "../config/config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$pedido_id = isset($_GET['id']) ? $_GET['id'] : null;
$user_id = $_SESSION['user_id'];
$user_rol = isset($_SESSION['user_rol']) ? $_SESSION['user_rol'] : 'cliente';

if (!$pedido_id) {
    header("Location: pedidos.php");
    exit;
}

try {
    // Forzamos que los nombres de las columnas sean siempre en minúsculas para evitar errores
    $pdo->setAttribute(PDO::ATTR_CASE, PDO::CASE_LOWER);

    $stmtPed = $pdo->prepare("SELECT p.*, u.nombre as cliente_nombre 
                             FROM pedidos p 
                             JOIN usuarios u ON p.usuario_id = u.id 
                             WHERE p.id = ?");
    $stmtPed->execute([$pedido_id]);
    $pedido = $stmtPed->fetch(PDO::FETCH_ASSOC);

    if (!$pedido) {
        die("Pedido no encontrado.");
    }

    if ($user_rol !== 'admin' && $pedido['usuario_id'] != $user_id) {
        header("Location: pedidos.php");
        exit;
    }

    $stmtDet = $pdo->prepare("SELECT dp.*, pr.nombre as producto_nombre 
                             FROM detalle_pedidos dp 
                             JOIN productos pr ON dp.producto_id = pr.id 
                             WHERE dp.pedido_id = ?");
    $stmtDet->execute([$pedido_id]);
    $items = $stmtDet->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error crítico: " . $e->getMessage());
}

// Limpiamos el texto del estado para evitar errores visuales
$estado_texto = trim($pedido['estado']);
$estado_clase = strtolower($estado_texto);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle #<?php echo $pedido_id; ?> | Acustisonexs</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { display: flex; background: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; overflow-y: auto; }
        .main-content { margin-left: 280px; padding: 50px; width: calc(100% - 280px); box-sizing: border-box; }
        .card { background: white; border-radius: 24px; padding: 40px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        .header-flex { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; }
        .btn-back { text-decoration: none; color: #3b82f6; font-weight: 700; display: inline-block; margin-bottom: 10px; }
        .admin-status-panel { background: #f1f5f9; padding: 15px 25px; border-radius: 16px; display: flex; align-items: center; gap: 15px; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 30px; border-bottom: 2px solid #f1f5f9; padding-bottom: 20px; }
        .info-box label { display: block; color: #94a3b8; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; }
        .info-box span { font-size: 1.1rem; font-weight: 700; color: #0f172a; }
        
        /* ESTILOS DE ESTADOS */
        .status-badge-text { padding: 6px 14px; border-radius: 10px; font-size: 0.75rem; font-weight: 800; display: inline-block; text-transform: uppercase; }
        .status-pendiente { background: #eff6ff; color: #3b82f6; border: 1px solid #dbeafe; }
        .status-pagado { background: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; }
        .status-entregado { background: #f0f9ff; color: #0369a1; border: 1px solid #e0f2fe; }
        .status-cancelado { background: #fef2f2; color: #ef4444; border: 1px solid #fee2e2; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 15px; color: #94a3b8; font-size: 0.8rem; border-bottom: 2px solid #f1f5f9; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; }
        .total-highlight { font-size: 1.5rem; font-weight: 800; color: #3b82f6; }
        .alert-success { background: #f0fdf4; color: #16a34a; padding: 15px; border-radius: 12px; margin-bottom: 20px; font-weight: 600; border: 1px solid #bbf7d0; }
    </style>
</head>
<body>

    <?php 
    if ($user_rol === 'admin') {
        include "../views/includes/sidebar_admin.php"; 
    } else {
        include "../views/includes/sidebar_cliente.php"; 
    }
    ?>

    <main class="main-content">
        <?php if (isset($_GET['msj'])): ?>
            <div class="alert-success">✓ Estado del pedido actualizado correctamente.</div>
        <?php endif; ?>

        <div class="header-flex">
            <div>
                <a href="pedidos.php" class="btn-back">← Volver a la lista</a>
                <h1 style="font-weight: 800; margin: 0;">Orden #<?php echo $pedido_id; ?></h1>
            </div>

            <?php if ($user_rol === 'admin'): ?>
                <div class="admin-status-panel">
                    <form action="../controllers/actualizar_estado.php" method="POST" style="display: flex; align-items: center; gap: 12px;">
                        <input type="hidden" name="pedido_id" value="<?php echo $pedido_id; ?>">
                        <label style="font-size: 0.75rem; font-weight: 800; color: #64748b;">ESTADO:</label>
                        <select name="estado" style="padding: 8px; border-radius: 8px; border: 1px solid #cbd5e1; font-weight: 600;">
                            <option value="Pendiente" <?php echo ($estado_texto == 'Pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                            <option value="Pagado" <?php echo ($estado_texto == 'Pagado') ? 'selected' : ''; ?>>Pagado</option>
                            <option value="Entregado" <?php echo ($estado_texto == 'Entregado') ? 'selected' : ''; ?>>Entregado</option>
                            <option value="Cancelado" <?php echo ($estado_texto == 'Cancelado') ? 'selected' : ''; ?>>Cancelado</option>
                        </select>
                        <button type="submit" style="background: #0f172a; color: white; border: none; padding: 8px 18px; border-radius: 8px; font-weight: 700; cursor: pointer;">Actualizar</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="info-row">
                <div class="info-box">
                    <label>Cliente</label>
                    <span><?php echo htmlspecialchars($pedido['cliente_nombre']); ?></span>
                </div>
                <div class="info-box">
                    <label>Fecha de Compra</label>
                    <span><?php echo date('d/m/Y H:i', strtotime($pedido['fecha'])); ?></span>
                </div>
                <div class="info-box">
                    <label>Estatus Actual</label>
                    <span class="status-badge-text status-<?php echo $estado_clase; ?>">
                        <?php echo !empty($estado_texto) ? strtoupper($estado_texto) : 'SIN ESTADO'; ?>
                    </span>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cant.</th>
                        <th>Precio Unit.</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td style="font-weight: 700;"><?php echo htmlspecialchars($item['producto_nombre']); ?></td>
                        <td><?php echo $item['cantidad']; ?></td>
                        <td>Bs. <?php echo number_format($item['precio_unitario'], 2, ',', '.'); ?></td>
                        <td style="font-weight: 700;">Bs. <?php echo number_format($item['precio_unitario'] * $item['cantidad'], 2, ',', '.'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="text-align: right; margin-top: 30px; padding-top: 20px; border-top: 2px solid #f1f5f9;">
                <label style="display:block; color:#94a3b8; font-weight:700;">TOTAL DE LA ORDEN</label>
                <span class="total-highlight">Bs. <?php echo number_format($pedido['total'], 2, ',', '.'); ?></span>
            </div>
        </div>
    </main>
</body>
</html>