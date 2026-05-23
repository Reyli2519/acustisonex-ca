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
    <h2>Acustisonexs</h2>
    <ul class="nav-menu">
        <li class="nav-item">
            <a href="cliente_dashboard.php" class="nav-link <?php echo ($current_page == 'cliente_dashboard.php') ? 'active' : ''; ?>">
                🏠 Inicio
            </a>
        </li>
        <li class="nav-item">
            <a href="catalogo.php" class="nav-link <?php echo ($current_page == 'catalogo.php') ? 'active' : ''; ?>">
                🛍️ Catálogo
            </a>
        </li>
        <li class="nav-item">
            <a href="mis_pedidos.php" class="nav-link <?php echo ($current_page == 'mis_pedidos.php') ? 'active' : ''; ?>">
                📋 Mis Pedidos
            </a>
        </li>
        <li class="nav-item">
            <a href="perfil.php" class="nav-link <?php echo ($current_page == 'perfil.php') ? 'active' : ''; ?>">
                👤 Mi Perfil
            </a>
        </li>
    </ul>
     <a href="https://wa.me/584244969231?text=Hola%20Reyli..." 
       target="_blank" 
       class="btn-logout" 
       style="color: #60a5fa; margin-bottom: 5px; display: flex; align-items: center; gap: 8px;">
       <span>💬</span> Soporte Técnico
    </a>
    <a href="../controllers/logout.php" class="btn-logout"> 🚪 Cerrar Sesión</a>
</aside>

</body>