<?php
class Usuario {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Registro de nuevo usuario/cliente
    public function registrar($nombre, $usuario, $password, $rol = 'cliente') {
        $query = "INSERT INTO usuarios (nombre, usuario, password, rol) VALUES (:nombre, :usuario, :password, :rol)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'nombre'   => $nombre,
            'usuario'  => $usuario,
            'password' => $password, // Aquí podrías usar password_hash si decides volver a encriptar
            'rol'      => $rol
        ]);
    }

    public function login($user, $pass) {
        $query = "SELECT * FROM usuarios WHERE usuario = :u AND password = :p";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['u' => $user, 'p' => $pass]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>