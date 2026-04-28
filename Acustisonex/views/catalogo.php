<?php
session_start();
require_once "../config/config.php";

// Seguridad: Solo clientes
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

try {
    // Traemos todos los productos con stock
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE stock > 0 ORDER BY nombre ASC");
    $stmt->execute();
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Materiales | Acustisonexs</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f8fafc;
            --primary: #0f172a;
            --accent: #3b82f6;
            --sidebar-width: 260px;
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
        
        .client-container { max-width: 1100px; margin: 0 auto; }
        
        .header-catalogo { margin-bottom: 40px; }
        .header-catalogo h1 { font-size: 2.2rem; font-weight: 800; color: var(--primary); margin: 0; }
        
        .grid-productos {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .producto-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .producto-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
            border-color: var(--accent);
        }

        /* --- CONTENEDOR DE IMAGEN LOCAL --- */
        .producto-image-container {
            width: 100%;
            height: 180px;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 15px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .producto-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .producto-card:hover .producto-image {
            transform: scale(1.1);
        }

        .tag-categoria {
            font-size: 0.7rem;
            font-weight: 800;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 8px;
            display: block;
        }

        .nombre-prod { font-size: 1.25rem; font-weight: 700; color: var(--primary); margin-bottom: 5px; }
        .densidad-prod { color: #64748b; font-size: 0.9rem; margin-bottom: 15px; }

        .precio-box {
            background: #f1f5f9;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 15px;
        }
        .precio-label { font-size: 0.7rem; color: #64748b; font-weight: 600; display: block; }
        .precio-valor { font-size: 1.2rem; font-weight: 800; color: var(--primary); }

        .stock-info { font-size: 0.8rem; margin-bottom: 12px; font-weight: 600; }

        .btn-add {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-add:hover { background: var(--accent); }

        .cart-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--accent);
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            box-shadow: 0 10px 15px rgba(59, 130, 246, 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 100;
        }
    </style>
</head>
<body>

    <?php include "includes/sidebar_cliente.php"; ?>

    <main class="main-content">
        <div class="client-container">
            <header class="header-catalogo">
                <h1>Materiales Disponibles</h1>
                <p style="color: #64748b;">Garantía de calidad en cada unidad.</p>
            </header>

            <div class="grid-productos">
                <?php foreach ($productos as $p): ?>
                <div class="producto-card">
                    <div>
                        <div class="producto-image-container">
                            <?php 
                                // Lógica de ruta local
                                $nombre_imagen = !empty($p['imagen']) ? $p['imagen'] : 'default.jpg';
                                $ruta_final = "../img_productos/" . $nombre_imagen;
                            ?>
                            <img src="<?php echo $ruta_final; ?>" 
                                 alt="<?php echo htmlspecialchars($p['nombre']); ?>" 
                                 class="producto-image">
                        </div>

                        <span class="tag-categoria">Goma Espuma</span>
                        <div class="nombre-prod"><?php echo htmlspecialchars($p['nombre']); ?></div>
                        <div class="product-meta">
            <span> Medidas: <?php echo htmlspecialchars($p['medidas']); ?></span>
        </div>
                        
                        <div class="precio-box">
                            <span class="precio-label">Precio por unidad</span>
                            <span class="precio-valor">Bs. <?php echo number_format($p['precio'], 2, ',', '.'); ?></span>
                        </div>

                        <div class="stock-info" style="color: <?php echo ($p['stock'] <= 5) ? '#e11d48' : '#16a34a'; ?>">
                            <?php echo $p['stock']; ?> disponibles
                        </div>
                    </div>

                    <form action="../controllers/carrito_manager.php" method="POST">
                        <input type="hidden" name="producto_id" value="<?php echo $p['id']; ?>">
                        <input type="hidden" name="accion" value="agregar">
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <input type="number" name="cantidad" value="1" min="1" max="<?php echo $p['stock']; ?>" 
                                   style="width: 55px; padding: 10px; border-radius: 8px; border: 1px solid #e2e8f0; text-align: center;">
                            <button type="submit" class="btn-add">Añadir</button>
                        </div>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <?php if (isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0): ?>
    <a href="checkout.php" class="cart-float">
        🛒 Ver mi pedido (<?php echo count($_SESSION['carrito']); ?>)
    </a>
    <?php endif; ?>

</body>
</html>