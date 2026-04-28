<?php
session_start();
require_once "../config/config.php";

// 1. Seguridad: Solo clientes logueados
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // 2. Consulta de Pedidos
    // Intentamos obtener los pedidos del usuario
    $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY fecha DESC");
    $stmt->execute([$user_id]);
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // 3. Manejo de Errores: Si la tabla no existe, mostramos una alerta amigable
    $error_msg = $e->getMessage();
    $pedidos = []; // Inicializamos como array vacío para que el HTML no rompa
    $tabla_no_existe = strpos($error_msg, "doesn't exist") !== false;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Pedidos | Acustisonexs</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #0f172a; --accent: #3b82f6; --bg: #f8fafc; }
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
        
        /* Alerta de Error */
        .db-error-notice {
            background: #fff1f2;
            border: 1px solid #fda4af;
            padding: 20px;
            border-radius: 12px;
            color: #9f1239;
            margin-bottom: 20px;
        }

        .card-pedidos {
            background: white;
            border-radius: 15px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        table { width: 100%; border-collapse: collapse; }
        th { background: #f1f5f9; padding: 15px; text-align: left; font-size: 0.75rem; color: #64748b; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: var(--primary); font-size: 0.9rem; }

        .status { padding: 5px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; }
        .status-pendiente { background: #fef3c7; color: #92400e; }
        .status-pagado { background: #dcfce7; color: #166534; }
        
        .btn-view { color: var(--accent); text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>

    <?php include "includes/sidebar_cliente.php"; ?>

    <main class="main-content">
        <h1 style="font-weight: 800; color: var(--primary); margin: 0;">Mis Pedidos</h1>
        <p style="color: #64748b; margin-bottom: 30px;">Historial de compras y materiales solicitados.</p>

        <?php if (isset($tabla_no_existe) && $tabla_no_existe): ?>
            <div class="db-error-notice">
                <strong>⚠️ Error de Base de Datos:</strong> La tabla <code>pedidos</code> no existe en tu sistema.
                <p style="font-size: 0.85rem; margin-top: 10px;">
                    Para solucionar esto, debes ejecutar el script SQL que crea las tablas <b>pedidos</b> y <b>detalle_pedidos</b> en phpMyAdmin.
                </p>
            </div>
        <?php endif; ?>

        <div class="card-pedidos">
            <?php if (!empty($pedidos)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Ref.</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Total</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pedidos as $p): ?>
                        <tr>
                            <td style="font-weight: 700;">#AC-<?php echo $p['id']; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($p['fecha'])); ?></td>
                            <td>
                                <span class="status status-<?php echo strtolower($p['estado']); ?>">
                                    <?php echo htmlspecialchars($p['estado']); ?>
                                </span>
                            </td>
                            <td style="font-weight: 800;">Bs. <?php echo number_format($p['total'], 2, ',', '.'); ?></td>
                            <td><a href="detalle_pedido.php?id=<?php echo $p['id']; ?>" class="btn-view">Ver Detalle</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="padding: 60px; text-align: center; color: #94a3b8;">
                    <p style="font-size: 1.1rem;">No se encontraron pedidos en tu cuenta.</p>
                    <a href="catalogo.php" style="color: var(--accent); text-decoration: none; font-weight: 700;">Explorar materiales →</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>