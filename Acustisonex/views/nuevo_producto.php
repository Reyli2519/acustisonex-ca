<?php
session_start();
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
    <title>Nuevo Producto | Acustisonexs</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f1f5f9;
            --primary-dark: #0f172a;
            --accent-blue: #3b82f6;
            --sidebar-width: 260px;
        }

        body { 
            display: flex; 
            background: var(--bg-body); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            margin: 0; 
            min-height: 100vh;
        }

        .main-content { 
            margin-left: var(--sidebar-width); 
            padding: 40px; 
            width: calc(100% - var(--sidebar-width)); 
            box-sizing: border-box; 
        }

        /* --- NUEVO: Header Superior con Botón --- */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .header-info h2 { font-size: 1.8rem; font-weight: 800; color: var(--primary-dark); margin: 0; }
        .header-info p { color: #64748b; margin: 5px 0 0 0; font-size: 0.95rem; }

        .header-actions { display: flex; gap: 12px; }

        /* Estilo Premium para el botón superior */
        .btn-save-top {
            background: var(--primary-dark);
            color: white;
            padding: 12px 28px;
            border-radius: 12px;
            border: none;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.1);
        }

        .btn-save-top:hover {
            background: var(--accent-blue);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.2);
        }

        .btn-cancel {
            background: white;
            color: #64748b;
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: 0.3s;
        }
        .btn-cancel:hover { background: #f8fafc; color: var(--primary-dark); }

        /* --- Cuerpo del Formulario --- */
        .form-grid-container {
            display: grid;
            grid-template-columns: 2fr 1fr; /* Dividimos en dos columnas: datos y foto */
            gap: 30px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .input-group { margin-bottom: 20px; }
        .input-group label { 
            display: block; 
            font-weight: 700; 
            font-size: 0.8rem; 
            color: #475569; 
            margin-bottom: 8px; 
            text-transform: uppercase;
        }
        
        .input-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #f1f5f9;
            border-radius: 10px;
            font-family: inherit;
            background: #f8fafc;
            transition: all 0.3s;
            box-sizing: border-box;
        }

        .input-control:focus { 
            border-color: var(--accent-blue); 
            background: white;
            outline: none; 
        }

        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

        input[type="file"]::file-selector-button {
            background: var(--primary-dark);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 10px;
        }
    </style>
</head>
<body>

    <?php include "includes/sidebar_admin.php"; ?>
    
    <main class="main-content">
        <form action="../controllers/procesar_producto.php" method="POST" enctype="multipart/form-data">
            
            <header class="page-header">
                <div class="header-info">
                    <h2>Registrar Material</h2>
                    <p>Gestión de inventario para Acustisonexs C.A.</p>
                </div>
                <div class="header-actions">
                    <a href="inventario.php" class="btn-cancel">Cancelar</a>
                    <button type="submit" class="btn-save-top">
                        <span>💾</span> Guardar Producto
                    </button>
                </div>
            </header>

            <div class="form-grid-container">
                <div class="card">
                    <div class="input-group">
                        <label>Nombre del Producto</label>
                        <input type="text" name="nombre" class="input-control" placeholder="Ej: Lámina de Goma Espuma" required>
                    </div>

                    <div class="input-group">
                        <label>Medidas (Largo x Ancho)</label> <input type="text" name="medidas" class="input-control" placeholder="Ej: 190x140" required>
                    </div>

                    <div class="row">
                        <div class="input-group">
                            <label>Precio (Bs.)</label>
                            <input type="number" step="0.01" name="precio" class="input-control" placeholder="0.00" required>
                        </div>
                        <div class="input-group">
                            <label>Unidad Inicial</label>
                            <input type="number" name="stock" class="input-control" placeholder="0" required>
                        </div>
                    </div>

                    <div class="input-group" style="margin-bottom: 0;">
                        <label>Descripción detallada</label>
                        <textarea name="descripcion" class="input-control" rows="4" placeholder="Especificaciones del material..."></textarea>
                    </div>
                </div>

                <div class="card">
                    <div class="input-group">
                        <label>Fotografía del Producto</label>
                        <div style="border: 2px dashed #e2e8f0; border-radius: 15px; padding: 20px; text-align: center;">
                            <input type="file" name="imagen" class="input-control" accept="image/*" style="border: none; background: transparent;">
                            <p style="font-size: 0.75rem; color: #94a3b8; margin-top: 10px;">
                                Se recomienda formato cuadrado (JPG/PNG).
                            </p>
                        </div>
                    </div>
                    
                    <div style="background: #fef9c3; border-radius: 10px; padding: 15px; border: 1px solid #fde047;">
                        <p style="font-size: 0.8rem; color: #854d0e; margin: 0;">
                            <strong>Nota:</strong> Al guardar, el producto aparecerá inmediatamente en el catálogo de clientes.
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </main>

</body>
</html>