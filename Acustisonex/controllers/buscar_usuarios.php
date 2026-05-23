<?php
session_start();
require_once "../config/config.php";
require_once "../app/models/Usuario.php";

// Seguridad: Solo administradores
if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'admin') {
    echo "<tr><td colspan='5' style='text-align:center; padding: 25px; color:#ef4444; font-weight:700;'>Acceso denegado</td></tr>";
    exit;
}

$usuarioModel = new Usuario($pdo);

// ACCIÓN: CAMBIAR ESTADO
if (isset($_POST['accion']) && $_POST['accion'] === 'cambiar_estado') {
    $id = intval($_POST['id']);
    $estadoActual = $_POST['estado_actual'];
    $nuevoEstado = ($estadoActual === 'activo') ? 'suspendido' : 'activo';
    
    $usuarioModel->cambiarEstado($id, $nuevoEstado);
}

// ACCIÓN: BUSCADOR
$busqueda = isset($_POST['query']) ? trim($_POST['query']) : '';
$usuarios = $usuarioModel->buscarUsuarios($busqueda);

if (count($usuarios) > 0) {
    foreach ($usuarios as $u) {
        $isSelf = ($u['id'] == $_SESSION['user_id']);
        $isSuspended = ($u['estado'] === 'suspendido');
        
        // Asignación de insignias premium heredadas de tu diseño
        $badgeEstado = $isSuspended ? 'badge-suspendido' : 'badge-activo';
        $textoEstado = $isSuspended ? 'SUSPENDIDO' : 'ACTIVO';
        
        $badgeRol = ($u['rol'] === 'admin') ? 'badge-admin' : 'badge-cliente';
        
        // Botones Operativos Premium
        $btnText = $isSuspended ? 'Activar Cuenta' : 'Suspender';
        $btnClass = $isSuspended ? 'btn-operativo btn-activar' : 'btn-operativo btn-suspender';

        echo "<tr style='border-bottom: 1px solid #e2e8f0; transition: background 0.2s;' onmouseover=\"this.style.background='#f8fafc'\" onmouseout=\"this.style.background='#ffffff'\">
                <td style='padding: 16px 25px;'>
                    <div style='font-weight: 700; color: #0f172a; font-size: 0.95rem;'>" . htmlspecialchars($u['nombre']) . "</div>
                    <div style='font-size: 0.75rem; color: #94a3b8; font-weight: 600; margin-top: 2px;'>ID: #USR-" . $u['id'] . "</div>
                </td>
                <td style='padding: 16px 25px; color: #475569; font-weight: 600; font-size: 0.9rem;'>" . htmlspecialchars($u['usuario']) . "</td>
                <td style='padding: 16px 25px;'>
                    <span class='badge-status $badgeRol'>" . htmlspecialchars($u['rol']) . "</span>
                </td>
                <td style='padding: 16px 25px;'>
                    <span class='badge-status $badgeEstado'>$textoEstado</span>
                </td>
                <td style='padding: 16px 25px; text-align: right;'>";
                if (!$isSelf) {
                    echo "<a class='$btnClass' onclick='cambiarEstadoUsuario(event, " . $u['id'] . ", \"" . $u['estado'] . "\")'>$btnText</a>";
                } else {
                    echo "<span style='font-size: 0.85rem; color: #94a3b8; font-style: italic; font-weight: 600;'>Sesión Activa</span>";
                }
        echo "</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5' style='text-align:center; padding: 45px; color:#64748b; font-weight: 600;'>No se encontraron clientes que coincidan con la búsqueda.</td></tr>";
}
?>