<?php
class Usuario {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Registro de nuevo usuario/cliente
    public function registrar($nombre, $usuario, $password, $rol = 'cliente') {
        $query = "INSERT INTO usuarios (nombre, usuario, password, rol, estado) VALUES (:nombre, :usuario, :password, :rol, 'activo')";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'nombre'   => $nombre,
            'usuario'  => $usuario,
            'password' => $password,
            'rol'      => $rol
        ]);
    }

    // Login modificado para validar que el usuario no esté suspendido
    public function login($user, $pass) {
        $query = "SELECT * FROM usuarios WHERE usuario = :u AND password = :p";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['u' => $user, 'p' => $pass]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario) {
            if ($usuario['estado'] === 'suspendido') {
                return 'suspendido'; // Retornamos un flag específico para avisar al controlador
            }
            return $usuario;
        }
        return false;
    }

    // Obtener y filtrar usuarios para la gestión del Admin (Buscador en tiempo real)
    public function buscarUsuarios($busqueda = '') {
        $query = "SELECT id, nombre, usuario, rol, estado FROM usuarios WHERE 1=1";
        
        if (!empty($busqueda)) {
            $query .= " AND (nombre LIKE :q OR usuario LIKE :q)";
        }
        
        $query .= " ORDER BY rol ASC, nombre ASC";
        $stmt = $this->conn->prepare($query);
        
        if (!empty($busqueda)) {
            $stmt->execute(['q' => "%$busqueda%"]);
        } else {
            $stmt->execute();
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Cambiar estado de un usuario (Bloquear / Activar)
    public function cambiarEstado($id, $nuevoEstado) {
        $query = "UPDATE usuarios SET estado = :estado WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            'estado' => $nuevoEstado,
            'id'     => $id
        ]);
    }
}
?>