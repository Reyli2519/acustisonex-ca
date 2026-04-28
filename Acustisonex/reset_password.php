<?php
require 'config.php';

$usuario = 'admin';
$password_plana = 'admin123';
$password_hash = password_hash($password_plana, PASSWORD_DEFAULT);

try {
    // Limpiamos la tabla para no tener conflictos de duplicados
    $pdo->exec("TRUNCATE TABLE usuarios");

    // Insertamos el usuario con el hash generado por TU propio servidor
    $sql = "INSERT INTO usuarios (nombre, usuario, password, rol) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['Administrador', $usuario, $password_hash, 'admin']);

    echo "✅ Usuario 'admin' creado con éxito.<br>";
    echo "🔑 Contraseña: <b>admin123</b><br>";
    echo "<a href='index.php'>Ir al Login</a>";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>