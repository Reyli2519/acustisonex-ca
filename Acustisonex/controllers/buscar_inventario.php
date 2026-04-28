<?php
require_once "../config/config.php";

$busqueda = isset($_POST['query']) ? $_POST['query'] : '';
$soloBajoStock = isset($_POST['bajo_stock']) && $_POST['bajo_stock'] == 'true';

try {
    // CAMBIO: Ahora busca en la columna 'medidas' en lugar de 'densidad'
    $sql = "SELECT * FROM productos WHERE (nombre LIKE :q OR medidas LIKE :q)";
    if ($soloBajoStock) {
        $sql .= " AND stock <= 10";
    }
    
    $sql .= " ORDER BY stock ASC, nombre ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['q' => "%$busqueda%"]);
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($productos) > 0) {
        foreach ($productos as $p) {
            $isLow = ($p['stock'] <= 10);
            $tagClass = $isLow ? 'tag-low' : 'tag-ok';
            $tagText = $isLow ? 'CRÍTICO' : 'ÓPTIMO';

            echo "<tr>
                    <td>
                        <div class='prod-info'>".htmlspecialchars($p['nombre'])."</div>
                        <div class='prod-meta'>Ref: #PROD-".$p['id']."</div>
                    </td>
                    <td class='prod-meta'>".htmlspecialchars($p['medidas'])."</td> <td><div class='prod-info'>Bs. ".number_format($p['precio'], 2, ',', '.')."</div></td>
                    <td><div class='prod-info'>".$p['stock']." unds.</div></td>
                    <td><span class='status-tag $tagClass'>$tagText</span></td>
                    <td>
                        <a href='editar_producto.php?id=".$p['id']."' class='action-link edit-link'>Editar</a>
                    </td>
                </tr>";
        }
    } else {
        echo "<tr><td colspan='6' style='text-align:center; padding:50px; color:#64748b;'>No se encontraron productos con esa medida o nombre.</td></tr>";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}