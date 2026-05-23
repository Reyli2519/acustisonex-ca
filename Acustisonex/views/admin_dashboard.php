<?php
session_start();
// Seguridad: Solo administradores
if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Acustisonexs C.A.</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 260px;
            --admin-blue: #2563eb;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        body { display: flex; background: #f1f5f9; min-height: 100vh; margin: 0; font-family: 'Inter', sans-serif; }

        /* Sidebar Administrativo */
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
            z-index: 100;
        }

        .sidebar h2 { font-size: 1.2rem; margin-bottom: 40px; color: #60a5fa; font-weight: 800; border-left: 4px solid #3b82f6; padding-left: 10px; }
        
        .nav-menu { list-style: none; flex-grow: 1; padding: 0; }
        .nav-item { margin-bottom: 8px; }
        .nav-link {
            color: #94a3b8;
            text-decoration: none;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            border-radius: 8px;
            transition: 0.3s;
            font-size: 0.95rem;
        }
        .nav-link:hover, .nav-link.active {
            background: #1e293b;
            color: white;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            padding: 40px;
        }

        /* Tarjetas de Métricas */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .metric-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        .metric-label { color: #64748b; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; }
        .metric-value { font-size: 1.6rem; font-weight: 700; color: #0f172a; margin: 5px 0; }
        .metric-change { font-size: 0.8rem; display: flex; align-items: center; gap: 4px; }

        /* Estilos de Tabla Admin */
        .admin-section {
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn-add {
            background: var(--admin-blue);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .status-pill {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .status-low { background: #fee2e2; color: #991b1b; } /* Stock bajo */
        .status-ok { background: #dcfce7; color: #166534; }  /* Stock ok */

        .btn-logout { margin-top: auto; color: #94a3b8; text-decoration: none; font-size: 0.9rem; padding: 10px; }
        .btn-logout:hover { color: #f87171; }
    </style>
</head>
<body>
    
    <?php 
// para reparar un error que no me habia dado cuenta disculpe profesora jajja 
$current_page = basename($_SERVER['SCRIPT_NAME']); 
?>
<aside class="sidebar">
    <div class="brand">
        <h2>Acustisonexs<span>Admin</span></h2>
    </div>
    <nav class="menu">
        <a href="admin_dashboard.php" class="menu-item <?php echo ($current_page == 'admin_dashboard.php') ? 'active' : ''; ?>">📊 Inicio</a>
        <a href="inventario.php" class="menu-item <?php echo ($current_page == 'inventario.php') ? 'active' : ''; ?>">📦 Inventario Goma</a>
        <a href="pedidos.php" class="menu-item <?php echo ($current_page == 'pedidos.php') ? 'active' : ''; ?>">🛒 Pedidos Recibidos</a>
        <a href="usuarios.php" class="menu-item <?php echo ($current_page == 'usuarios.php') ? 'active' : ''; ?>">👥 Gestión Clientes</a>
        <a href="reportes.php" class="menu-item <?php echo ($current_page == 'reportes.php') ? 'active' : ''; ?>">📈 Reportes Venta</a>
        
        <div style="margin-top: auto; padding-top: 20px;">
            <p style="color: #64748b; font-size: 0.8rem; margin-bottom: 10px; padding-left: 15px;">
                Sesión: <?php echo htmlspecialchars($_SESSION['user_nombre'] ?? 'Admin'); ?>
            </p>
            <a href="../controllers/logout.php" class="menu-item logout" style="color: #ef4444;">🚪 Cerrar Sesión</a>
        </div>
    </nav>
</aside>


    <aside class="sidebar">
    <h2>Acustisonexs Admin</h2>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="admin_dashboard.php" class="nav-link <?php echo ($current_page == 'admin_dashboard.php') ? 'active' : ''; ?>">
                📊 Inicio
            </a>
        </li>
        <li class="nav-item">
            <a href="inventario.php" class="nav-link <?php echo ($current_page == 'inventario.php') ? 'active' : ''; ?>">
                📦 Inventario Goma
            </a>
        </li>
        <li class="nav-item">
            <a href="pedidos.php" class="nav-link <?php echo ($current_page == 'pedidos.php') ? 'active' : ''; ?>">
                🛒 Pedidos Recibidos
            </a>
        </li>
        <li class="nav-item">
            <a href="usuarios.php" class="nav-link <?php echo ($current_page == 'usuarios.php') ? 'active' : ''; ?>">
                👥 Gestión Clientes
            </a>
        </li>
        <li class="nav-item">
            <a href="reportes.php" class="nav-link <?php echo ($current_page == 'reportes.php') ? 'active' : ''; ?>">
                📈 Reportes Venta
            </a>
        </li>
    </ul>
    
    <a href="https://wa.me/584244969231?text=Hola%20Reyli..." 
       target="_blank" 
       class="btn-logout" 
       style="color: #60a5fa; margin-bottom: 5px; display: flex; align-items: center; gap: 8px;">
       <span>💬</span> Soporte Técnico
    </a>
    
    <a href="../controllers/logout.php" class="btn-logout" style="color: #f87171;">
       🚪 Cerrar Sesión
    </a>
</aside>
    <main class="main-content">
        <header style="margin-bottom: 30px;">
            <h1 style="font-size: 1.6rem; color: #0f172a;">Resumen Operativo</h1>
            <p style="color: #64748b;">Panel de control administrativo para la gestión de producción y ventas.</p>
        </header>

        <div class="metrics-grid">
            <div class="metric-card">
                <span class="metric-label">Ventas del Mes</span>
                <div class="metric-value">$12,450.00</div>
                <div class="metric-change" style="color: var(--success);">↑ 12% vs mes anterior</div>
            </div>
            <div class="metric-card">
                <span class="metric-label">Pedidos Activos</span>
                <div class="metric-value">18</div>
                <div class="metric-change" style="color: var(--warning);">5 en espera de corte</div>
            </div>
            <div class="metric-card">
                <span class="metric-label">Nuevos Clientes</span>
                <div class="metric-value">06</div>
                <div class="metric-change" style="color: var(--success);">Nuevos este mes</div>
            </div>
          
        </div>

        <section class="admin-section">
            <div class="table-header">
                <h2 style="font-size: 1.1rem; color: #1e293b; margin: 0;">Control de Stock Crítico</h2>
                <a href="#" class="btn-add">+ Añadir Producto</a>
            </div>
            
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 2px solid #f1f5f9; color: #64748b; font-size: 0.8rem; text-transform: uppercase;">
                        <th style="padding: 12px;">Referencia</th>
                        <th>Material / Densidad</th>
                        <th>Stock Actual</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px; font-weight: 600;">D-20-IND</td>
                        <td>Goma Espuma Densidad 20 (Industrial)</td>
                        <td>14 Bloques</td>
                        <td><span class="status-pill status-ok">NORMAL</span></td>
                        <td><button style="border:none; background:none; color: #3b82f6; cursor:pointer; font-weight:600;">Editar</button></td>
                    </tr>
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px; font-weight: 600;">AC-SOFT-2</td>
                        <td>Bloque Acústico Pro-Soft (Gris)</td>
                        <td>03 Bloques</td>
                        <td><span class="status-pill status-low">BAJO STOCK</span></td>
                        <td><button style="border:none; background:none; color: #3b82f6; cursor:pointer; font-weight:600;">Editar</button></td>
                    </tr>
                </tbody>
            </table>
        </section>
    </main>

</body>
</html>