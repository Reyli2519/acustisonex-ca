<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Acustisonex C.A.</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        .main-wrapper { display: flex; height: 100vh; background: #f4f7f6; }
        .sidebar { width: 250px; background: #2c3e50; color: white; padding: 20px; }
        .content { flex: 1; padding: 30px; }
        .nav-links { list-style: none; padding: 0; }
        .nav-links a { color: #bdc3c7; text-decoration: none; display: block; padding: 10px 0; }
        .nav-links a:hover { color: white; }
    </style>
</head>
<body style="display: block; background: #f4f7f6;">
    <div class="main-wrapper">
        <nav class="sidebar">
            <h2>Acustisonex</h2>
            <ul class="nav-links">
                <li><a href="#">📦 Inventario</a></li>
                <li><a href="#">🏭 Producción</a></li>
                <li><a href="#">🛒 Ventas</a></li>
                <li><hr></li>
                <li><a href="../controllers/logout.php" style="color: #e74c3c;">Cerrar Sesión</a></li>
            </ul>
        </nav>
        <main class="content">
            <h1>Bienvenido, <?php echo $_SESSION['user_nombre']; ?></h1>
            <p>Panel de administración de Goma Espuma.</p>
        </main>
    </div>
</body>
</html>