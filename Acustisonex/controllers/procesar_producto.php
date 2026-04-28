<?php
session_start();
require_once "../config/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $medidas = trim($_POST['medidas']); // CAMBIO AQUÍ
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);
    $descripcion = trim($_POST['descripcion']);

    // VALIDACIONES DE SEGURIDAD
    if (empty($nombre) || empty($medidas) || $precio <= 0 || $stock < 0) {
        $_SESSION['error_inventario'] = "Datos inválidos. Verifica que el precio sea mayor a 0.";
        header("Location: ../views/nuevo_producto.php");
        exit;
    }

    $nombre_imagen = "default.jpg";
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
        $ruta_destino = "../img_productos/";
        $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        
        // Validar formato de imagen
        $permitidos = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($extension, $permitidos)) {
            $_SESSION['error_inventario'] = "Formato de imagen no permitido.";
            header("Location: ../views/nuevo_producto.php");
            exit;
        }

        $nuevo_nombre = time() . "_" . preg_replace("/[^a-zA-Z0-9]/", "", $nombre) . "." . $extension;
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino . $nuevo_nombre)) {
            $nombre_imagen = $nuevo_nombre;
        }
    }

    try {
        // SQL ACTUALIZADO CON 'medidas'
        $sql = "INSERT INTO productos (nombre, medidas, precio, stock, descripcion, imagen) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $medidas, $precio, $stock, $descripcion, $nombre_imagen]);

        header("Location: ../views/inventario.php?status=success");
    } catch (PDOException $e) {
        $_SESSION['error_inventario'] = "Error en base de datos: " . $e->getMessage();
        header("Location: ../views/nuevo_producto.php");
    }
    exit;
}