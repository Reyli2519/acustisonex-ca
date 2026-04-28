<?php
session_start();
require_once "../config/config.php";

// 1. Seguridad: Solo usuarios logueados
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_rol = isset($_SESSION['user_rol']) ? $_SESSION['user_rol'] : 'cliente';

try {
    if ($user_rol === 'admin') {
        // Lógica de Administrador: Ver todos los pedidos
        $query = "SELECT p.*, u.nombre as cliente_nombre 
                  FROM pedidos p 
                  LEFT JOIN usuarios u ON p.usuario_id = u.id 
                  ORDER BY p.fecha DESC";
        $stmt = $pdo->query($query);
    } else {
        // Lógica de Cliente: Ver solo sus propios pedidos
        $query = "SELECT p.*, 'Personal' as cliente_nombre 
                  FROM pedidos p 
                  WHERE p.usuario_id = ? 
                  ORDER BY p.fecha DESC";
        $stmt = $pdo->prepare($query);
        $stmt->execute([$user_id]);
    }
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error de Sistema: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Pedidos | Acustisonexs</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f8fafc;
            --primary-dark: #0f172a;
        }

       body { 
    background: var(--bg-body); 
    font-family: 'Plus Jakarta Sans', sans-serif; 
    margin: 0; 
    display: flex;
    min-height: 100vh;
}


.main-content {
    flex: 1;
    overflow-y: auto; 
}

        .page-header { margin-bottom: 40px; }
        .page-header h1 { font-size: 2.2rem; font-weight: 800; color: #0f172a; margin: 0; }
        .page-header p { color: #64748b; font-size: 1.1rem; margin-top: 5px; }

        .table-card {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);
            border: 1px solid #f1f5f9;
        }

        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        th { 
            padding: 20px; 
            color: #94a3b8; 
            font-size: 0.8rem; 
            text-transform: uppercase; 
            font-weight: 700;
            border-bottom: 1px solid #f1f5f9;
            text-align: left;
        }

        td { padding: 20px; border-bottom: 1px solid #f8fafc; font-size: 0.95rem; }

        .status-pill {
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 800;
        }
        .status-pendiente { background: #eff6ff; color: #3b82f6; }
        .status-completado { background: #f0fdf4; color: #16a34a; }

        .btn-view {
            text-decoration: none;
            color: #0f172a;
            font-weight: 700;
            padding: 10px 18px;
            background: #f1f5f9;
            border-radius: 12px;
            transition: 0.2s;
            font-size: 0.85rem;
        }
        .btn-view:hover { background: #0f172a; color: white; }
    </style>
</head>
<body>

    <?php 
        // UBICACIÓN DE MENÚ CORREGIDA
        if ($user_rol === 'admin') {
            include "../views/includes/sidebar_admin.php"; 
        } else {
            include "../views/includes/sidebar_cliente.php"; 
        }
    ?>
    
    <main class="main-content">
        <header class="page-header">
            <h1><?php echo ($user_rol === 'admin') ? "Gestión de Ventas" : "Mis Pedidos"; ?></h1>
            <p>Monitoreo oficial de órdenes de Acustisonexs.</p>
        </header>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>ID Pedido</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Total (Bs.)</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($pedidos) > 0): ?>
                        <?php foreach ($pedidos as $p): ?>
                        <tr>
                            <td style="font-weight: 800; color: #0f172a;">#ORD-<?php echo $p['id']; ?></td>
                            <td style="font-weight: 600;">
                                <?php echo htmlspecialchars($p['cliente_nombre']); ?>
                            </td>
                            <td style="color: #64748b;">
                                <?php echo date('d/m/Y', strtotime($p['fecha'])); ?>
                            </td>
                            <td style="font-weight: 800; color: #0f172a;">
                                Bs. <?php echo number_format($p['total'], 2, ',', '.'); ?>
                            </td>
                            <td>
                                <span class="status-pill status-<?php echo strtolower($p['estado']); ?>">
                                    <?php echo strtoupper($p['estado']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="detalle_pedido.php?id=<?php echo $p['id']; ?>" class="btn-view">🔍 Ver Detalles</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 60px; color: #94a3b8;">No se encontraron registros.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>