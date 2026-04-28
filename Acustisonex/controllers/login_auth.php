<?php
session_start();
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario  = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    
    if (!empty($usuario) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = :u AND password = :p");
        $stmt->execute(['u' => $usuario, 'p' => $password]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nombre'] = $user['nombre'];
            $_SESSION['user_rol'] = $user['rol']; // <--- ESTO ES LO QUE FALTA

            if($user['rol'] === 'admin'){
                header("Location: ../admin/admin_dashboard.php");
            } else {
                header("Location: ../views/cliente_dashboard.php");
            }
            exit;
        } else {
            echo "<script>alert('Datos incorrectos'); window.location.href='../index.php';</script>";
        }
    }
}
?>