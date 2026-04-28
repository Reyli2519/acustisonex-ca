<?php
session_start();
require_once "../config/config.php"; 

// Seguridad: Solo administradores
if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

try {
    // Consulta inicial: lo más crítico (pocas unidades) sale arriba
    $stmt = $pdo->prepare("SELECT * FROM productos ORDER BY stock ASC, nombre ASC");
    $stmt->execute();
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error en la conexión: " . $e->getMessage();
    die();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario Pro | Acustisonexs</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f1f5f9;
            --primary-dark: #0f172a;
            --accent-blue: #3b82f6;
            --danger-soft: #fff1f2;
            --danger-text: #e11d48;
            --success-soft: #f0fdf4;
            --success-text: #16a34a;
            --border-color: #e2e8f0;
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
        
        .inventory-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: flex-end; 
            margin-bottom: 40px; 
        }

        .header-title h1 { font-size: 2rem; font-weight: 800; margin: 0; letter-spacing: -0.02em; }
        .header-title p { color: #64748b; margin-top: 5px; font-size: 1rem; }

        .btn-add-pro {
            background: var(--primary-dark);
            color: white;
            padding: 14px 28px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.2);
            border: none;
            cursor: pointer;
        }

        .btn-add-pro:hover { transform: translateY(-2px); box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.2); }

        .controls-wrapper {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            align-items: center;
        }

        .search-bar {
            flex-grow: 1;
            padding: 15px 25px;
            border: 2px solid transparent;
            background: white;
            border-radius: 14px;
            max-width: 500px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            outline: none;
        }
        .search-bar:focus { border-color: var(--accent-blue); }

        .btn-filter {
            background: white;
            border: 2px solid var(--border-color);
            padding: 0 20px;
            height: 52px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .table-card {
            background: white;
            border-radius: 20px;
            padding: 10px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05);
            border: 1px solid rgba(255,255,255,0.8);
        }

        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        th { 
            padding: 20px; 
            color: #94a3b8; 
            font-size: 0.75rem; 
            text-transform: uppercase; 
            letter-spacing: 0.1em; 
            font-weight: 700;
            border-bottom: 1px solid #f1f5f9;
            text-align: left;
        }

        td { padding: 20px; border-bottom: 1px solid #f8fafc; }
        
        .prod-info { font-weight: 700; color: var(--primary-dark); font-size: 1rem; }
        .prod-meta { font-size: 0.85rem; color: #64748b; font-weight: 500; }

        .status-tag {
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 800;
            display: inline-block;
        }
        .tag-low { background: var(--danger-soft); color: var(--danger-text); }
        .tag-ok { background: var(--success-soft); color: var(--success-text); }

        .action-link {
            text-decoration: none;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 8px 16px;
            border-radius: 8px;
            transition: 0.2s;
        }
        .edit-link { color: var(--accent-blue); }
        .edit-link:hover { background: #eff6ff; }
        .delete-link { color: var(--danger-text); margin-left: 5px; }
        .delete-link:hover { background: var(--danger-soft); }
    </style>
</head>
<body>

    <?php include "includes/sidebar_admin.php"; ?>
    
    <main class="main-content">
        <header class="inventory-header">
            <div class="header-title">
                <h1>Almacén de Materiales</h1>
                <p>Monitoreo de unidades en tiempo real - Acustisonexs C.A.</p>
            </div>
            <button onclick="location.href='nuevo_producto.php'" class="btn-add-pro">
                <span>+</span> Registrar Nuevo Producto
            </button>
        </header>

        <div class="controls-wrapper">
            <input type="text" id="inputBusqueda" class="search-bar" placeholder="🔍 Buscar por nombre o densidad...">
            
            <button id="btnFiltroStock" class="btn-filter">
                <span id="filtroIcono">⭕</span> Solo Unidades Bajas
            </button>
        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Información del Producto</th>
                        <th>Medidas</th>
                        <th>Precio (Bs.)</th>
                        <th>Unidades Disponibles</th>
                        <th>Estado</th>
                        <th>Gestión</th>
                    </tr>
                </thead>
                <tbody id="tablaResultados">
                    <?php foreach ($productos as $p): ?>
                    <tr>
                        <td>
                            <div class="prod-info"><?php echo htmlspecialchars($p['nombre']); ?></div>
                            <div class="prod-meta">Ref: #PROD-<?php echo $p['id']; ?></div>
                        </td>
                       <td style="color: #64748b; font-size: 0.9rem;"><?php echo htmlspecialchars($p['medidas']); ?></td>
                        <td><div class="prod-info">Bs. <?php echo number_format($p['precio'], 2, ',', '.'); ?></div></td>
                        <td>
                            <div class="prod-info" style="color: <?php echo ($p['stock'] <= 10) ? 'var(--danger-text)' : 'inherit'; ?>">
                                <?php echo $p['stock']; ?> <span style="font-size: 0.7rem;">UNDS</span>
                            </div>
                        </td>
                        <td>
                            <?php if ($p['stock'] <= 10): ?>
                                <span class="status-tag tag-low">BAJA DISP.</span>
                            <?php else: ?>
                                <span class="status-tag tag-ok">DISPONIBLE</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="editar_producto.php?id=<?php echo $p['id']; ?>" class="action-link edit-link">Editar</a>
                            <br>
                            <br>
                            <a href="../controllers/eliminar_producto.php?id=<?php echo $p['id']; ?>" class="action-link delete-link" onclick="return confirm('¿Eliminar producto?')">Borrar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
    let filtroActivo = false;
    const inputBusqueda = document.getElementById('inputBusqueda');
    const btnFiltro = document.getElementById('btnFiltroStock');
    const icono = document.getElementById('filtroIcono');

    function actualizarTabla() {
        let formData = new FormData();
        formData.append('query', inputBusqueda.value);
        formData.append('bajo_stock', filtroActivo);

        fetch('../controllers/buscar_inventario.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById('tablaResultados').innerHTML = data;
        })
        .catch(error => console.error('Error:', error));
    }

    inputBusqueda.addEventListener('keyup', actualizarTabla);

    btnFiltro.addEventListener('click', function() {
        filtroActivo = !filtroActivo;
        
        if(filtroActivo) {
            this.style.borderColor = 'var(--danger-text)';
            this.style.color = 'var(--danger-text)';
            this.style.background = 'var(--danger-soft)';
            icono.innerText = '🔴';
        } else {
            this.style.borderColor = 'var(--border-color)';
            this.style.color = 'inherit';
            this.style.background = 'white';
            icono.innerText = '⭕';
        }
        
        actualizarTabla();
    });
    </script>
</body>
</html>