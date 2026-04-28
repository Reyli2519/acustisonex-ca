<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'cliente') {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Cliente | Acustisonexs C.A.</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-soft: #eef2ff;
        }

        body { display: flex; background: #f8fafc; min-height: 100vh; margin: 0; font-family: 'Inter', sans-serif; }

        .sidebar {
            width: var(--sidebar-width);
            background: #0f172a;
            color: white;
            padding: 30px 20px;
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
        }

        .sidebar h2 { font-size: 1.4rem; margin-bottom: 40px; color: #3b82f6; font-weight: 800; }
        
        .nav-menu { list-style: none; flex-grow: 1; padding: 0; }
        .nav-item { margin-bottom: 10px; }
        .nav-link {
            color: #94a3b8;
            text-decoration: none;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: 500;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            padding: 40px;
            max-width: 1200px;
        }

        .header-welcome { margin-bottom: 40px; }
        .header-welcome h1 { font-size: 1.8rem; color: #1e293b; margin: 0; }
        .header-welcome p { color: #64748b; margin-top: 5px; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #f1f5f9;
        }
        .stat-card h3 { font-size: 0.85rem; color: #64748b; margin: 0 0 10px 0; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-card .value { font-size: 1.8rem; font-weight: 700; color: #0f172a; }

        .btn-logout {
            margin-top: auto;
            color: #f87171;
            text-decoration: none;
            font-weight: 600;
            padding: 10px 15px;
            display: block;
        }

        /* Estilo para los botones que faltaba en el CSS interno */
        .btn-premium {
            cursor: pointer;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            background: #0f172a;
            color: white;
            transition: 0.2s;
        }
        .btn-premium:hover { opacity: 0.9; transform: translateY(-1px); }
    </style>
</head>
<body>

   <?php include "includes/sidebar_cliente.php"; ?>

    <main class="main-content">
        <div class="header-welcome">
            <h1>Hola, <?php echo htmlspecialchars($_SESSION['user_nombre']); ?> 👋</h1>
            <p>Bienvenido a tu panel de cliente. Aquí puedes gestionar tus compras de goma espuma.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Pedidos en Tránsito</h3>
                <div class="value">02</div>
                <p style="color: #10b981; font-size: 0.8rem; margin: 5px 0 0 0;">↑ 1 llegando hoy</p>
            </div>
            
            <div class="stat-card">
                <h3>Facturación Pendiente</h3>
                <div class="value">$840.00</div>
                <p style="color: #f87171; font-size: 0.8rem; margin: 5px 0 0 0;">Vence en 3 días</p>
            </div>

            <div class="stat-card">
                <h3>Pedidos Completados</h3>
                <div class="value">24</div>
                <div style="display: flex; align-items: center; gap: 5px; margin-top: 10px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <p style="color: #64748b; font-size: 0.8rem; margin: 0;">Historial total de cuenta</p>
                </div>
            </div>
        </div>

       <section class="quick-actions" style="margin-bottom: 40px;">
    <h2 style="margin-bottom: 20px; font-size: 1.2rem; color: #1e293b;">Acciones Rápidas</h2>
    <div style="display: flex; gap: 15px;">
        <button class="btn-premium" style="padding: 12px 25px;" onclick="location.href='catalogo.php'">
            Ver Catálogo Nuevo
        </button>
        
        <button class="btn-premium" style="padding: 12px 25px; background: white; color: #0f172a; border: 1.5px solid #e2e8f0;" onclick="location.href='mis_pedidos.php'">
            Descargar Facturas
        </button>
    </div>
</section>

        <section class="order-status">
            <h2 style="margin-bottom: 20px; font-size: 1.2rem; color: #1e293b;">Seguimiento de Despacho</h2>
            <div style="background: white; border-radius: 12px; padding: 25px; border: 1px solid #f1f5f9; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="border-bottom: 2px solid #f8fafc; color: #64748b; font-size: 0.85rem;">
                            <th style="padding: 10px;">ID PEDIDO</th>
                            <th>PRODUCTO</th>
                            <th>ESTADO</th>
                            <th>FECHA EST.</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 0.9rem; color: #1e293b;">
                        <tr style="border-bottom: 1px solid #f8fafc;">
                            <td style="padding: 15px; font-weight: 600;">#AC-9821</td>
                            <td>Goma Espuma D20 (1.90m x 0.80m)</td>
                            <td><span style="background: #fef3c7; color: #92400e; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">CORTANDO</span></td>
                            <td>25 Mar 2026</td>
                        </tr>
                        <tr>
                            <td style="padding: 15px; font-weight: 600;">#AC-9750</td>
                            <td>Bloque Acústico Pro-Soft</td>
                            <td><span style="background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">EN RUTA</span></td>
                            <td>HOY</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

</body>
</html>