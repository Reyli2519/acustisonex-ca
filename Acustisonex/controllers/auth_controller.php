<?php
session_start();
require_once '../config/config.php';
require_once '../app/models/Usuario.php';

$usuarioModel = new Usuario($pdo);

// Función auxiliar para redirigir con errores
function redireccionarConError($mensaje) {
    $_SESSION['error_auth'] = $mensaje;
    header("Location: ../index.php");
    exit;
}

// --- LÓGICA DE REGISTRO ---
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    $nombre = trim($_POST['nombre']);
    $user   = trim($_POST['usuario']);
    $pass   = $_POST['password']; // No usamos trim aquí para permitir espacios en claves si el usuario quiere

    // Validaciones de Servidor
    if (empty($nombre) || empty($user) || empty($pass)) {
        redireccionarConError("Todos los campos son obligatorios para el registro.");
    }

    if (strlen($user) < 4) {
        redireccionarConError("El nombre de usuario debe tener al menos 4 caracteres.");
    }

    if (strlen($pass) < 8) {
        redireccionarConError("La seguridad es primero: la clave debe tener al menos 8 caracteres.");
    }

    if ($usuarioModel->registrar($nombre, $user, $pass)) {
        $_SESSION['exito_auth'] = "¡Registro exitoso! Ya puedes iniciar sesión.";
        header("Location: ../index.php");
    } else {
        redireccionarConError("Error: El nombre de usuario ya está en uso.");
    }
    exit;
}

// --- LÓGICA DE LOGIN ---
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    $user = trim($_POST['usuario']);
    $pass = trim($_POST['password']);

    if (empty($user) || empty($pass)) {
        redireccionarConError("Por favor, ingresa tus credenciales.");
    }

    $auth = $usuarioModel->login($user, $pass);

    if ($auth === 'suspendido') {
        redireccionarConError("❌ Tu cuenta se encuentra suspendida. ");
    } elseif ($auth) {
        $_SESSION['user_id'] = $auth['id'];
        $_SESSION['user_nombre'] = $auth['nombre'];
        $_SESSION['user_rol'] = $auth['rol'];

        // Redirección según rol corporativo
        if ($auth['rol'] === 'admin') {
            header("Location: ../views/admin_dashboard.php");
        } else {
            header("Location: ../views/cliente_dashboard.php");
        }
    } else {
        redireccionarConError("Usuario o contraseña incorrectos.");
    }
    exit;
}