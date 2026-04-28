<?php
session_start();
require_once "../config/config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Obtener el producto actual
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$producto) {
        header("Location: inventario.php");
        exit;
    }
} else {
    header("Location: inventario.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Material | Acustisonexs</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bg-body: #f1f5f9; --primary-dark: #0f172a; --accent-blue: #3b82f6; }
        body { display: flex; background: var(--bg-body); font-family: 'Plus Jakarta Sans', sans-serif; margin: 0; }
        .main-content { margin-left: 260px; padding: 50px; width: 100%; display: flex; justify-content: center; }
        
        .form-card {
            background: white; padding: 40px; border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05);
            width: 100%; max-width: 600px;
        }

        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-weight: 700; font-size: 0.85rem; color: #475569; margin-bottom: 8px; text-transform: uppercase; }
        
        .input-control {
            width: 100%; padding: 12px 16px; border: 2px solid #e2e8f0;
            border-radius: 12px; font-family: inherit; box-sizing: border-box;
        }

        .btn-update {
            background: var(--accent-blue); color: white; padding: 16px;
            border-radius: 12px; border: none; width: 100%;
            font-weight: 700; cursor: pointer; transition: 0.3s;
        }
        .btn-update:hover { background: #2563eb; transform: translateY(-2px); }
    </style>
</head>
<body>

    <?php include "includes/sidebar_admin.php"; ?>
    
    <main class="main-content">
        <div class="form-card">
            <header style="margin-bottom: 30px;">
                <h2 style="margin:0; color: var(--primary-dark);">Editar Producto</h2>
                <p style="color: #64748b;">Modificando: <strong><?php echo htmlspecialchars($producto['nombre']); ?></strong></p>
            </header>

            <form action="../controllers/actualizar_producto.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">

                <div class="input-group">
                    <label>Nombre del Material</label>
                    <input type="text" name="nombre" class="input-control" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
                </div>

               <div class="input-group">
                    <label>Medidas del Producto</label> <input type="text" name="medidas" class="input-control" value="<?php echo htmlspecialchars($producto['medidas']); ?>" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="input-group">
                        <label>Precio Actual (bs)</label>
                        <input type="number" step="0.01" name="precio" class="input-control" value="<?php echo $producto['precio']; ?>" required>
                    </div>
                    <div class="input-group">
                        <label>Unidades en Almacén</label>
                        <input type="number" name="stock" class="input-control" value="<?php echo $producto['stock']; ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn-update">Actualizar Información</button>
                <a href="inventario.php" style="display:block; text-align:center; margin-top:20px; text-decoration:none; color:#64748b; font-size:0.9rem;">Cancelar y volver</a>
            </form>
        </div>
    </main>

</body>
</html>