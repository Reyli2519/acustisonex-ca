<?php
session_start();
require_once "../config/config.php";

// Seguridad corporativa: Solo administradores
if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Estadísticas rápidas para las tarjetas premium superiores
try {
    $stmtTotal = $pdo->query("SELECT COUNT(*) FROM usuarios");
    $totalUsuarios = $stmtTotal->fetchColumn();

    $stmtClientes = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'cliente'");
    $totalClientes = $stmtClientes->fetchColumn();

    $stmtSuspended = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE estado = 'suspendido'");
    $totalSuspended = $stmtSuspended->fetchColumn();
} catch (PDOException $e) {
    $totalUsuarios = 0;
    $totalClientes = 0;
    $totalSuspended = 0;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Clientes | Acustisonexs</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #f1f5f9;
            --primary-dark: #0f172a;
            --accent-blue: #3b82f6;
            --sidebar-width: 260px;
        }

        body { 
            display: flex; 
            background: var(--bg-body); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            margin: 0; 
            min-height: 100vh;
        }

        .main-content { 
            margin-left: var(--sidebar-width); 
            padding: 40px; 
            width: calc(100% - var(--sidebar-width)); 
            box-sizing: border-box; 
        }

        /* Ajustes específicos para las píldoras de estado dentro del diseño premium */
        .badge-status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            text-align: center;
        }
        .badge-activo { background: #dcfce7; color: #16a34a; }
        .badge-suspendido { background: #fee2e2; color: #ef4444; }
        .badge-admin { background: #dbeafe; color: #2563eb; }
        .badge-cliente { background: #f3e8ff; color: #9333ea; }

        /* Botón de acción premium estilizado con los bordes de tu hoja de estilos */
        .btn-operativo {
            display: inline-block;
            padding: 10px 16px;
            font-size: 0.8rem;
            font-weight: 700;
            border-radius: 10px;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s ease;
            cursor: pointer;
            border: 1px solid transparent;
        }
        .btn-suspender {
            background: #fff5f5;
            color: #e11d48;
            border: 1px solid #fee2e2;
        }
        .btn-suspender:hover {
            background: #e11d48;
            color: #ffffff;
            border-color: #e11d48;
        }
        .btn-activar {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #dcfce7;
        }
        .btn-activar:hover {
            background: #16a34a;
            color: #ffffff;
            border-color: #16a34a;
        }
    </style>
</head>
<body>

   <?php include "includes/sidebar_admin.php"; ?>

    <main class="main-content">
        
        <header class="inventory-header">
            <div>
                <h1>Gestión de Clientes</h1>
                <p class="subtitle">Audita las credenciales, verifica roles del personal y controla los accesos al sistema.</p>
            </div>
        </header>

       <div style="display: flex; gap: 20px; width: 100%; margin-bottom: 30px;">
            <div class="card" style="flex: 1; padding: 25px;">
                <div style="font-size: 1.5rem; margin-bottom: 8px;">👥</div>
                <label style="color: #64748b; font-size: 0.85rem; font-weight: 600; display: block; margin-bottom: 5px;">Usuarios Registrados</label>
                <h3 style="font-size: 1.8rem; margin: 0; font-weight: 800; color: var(--primary-dark);"><?php echo $totalUsuarios; ?></h3>
            </div>
            
            <div class="card" style="flex: 1; padding: 25px;">
                <div style="font-size: 1.5rem; margin-bottom: 8px;">🏢</div>
                <label style="color: #64748b; font-size: 0.85rem; font-weight: 600; display: block; margin-bottom: 5px;">Clientes Activos</label>
                <h3 style="font-size: 1.8rem; margin: 0; font-weight: 800; color: var(--primary-dark);"><?php echo $totalClientes; ?></h3>
            </div>
            
            <div class="card" style="flex: 1; padding: 25px;">
                <div style="font-size: 1.5rem; margin-bottom: 8px;">🚫</div>
                <label style="color: #64748b; font-size: 0.85rem; font-weight: 600; display: block; margin-bottom: 5px;">Cuentas Suspendidas</label>
                <h3 style="font-size: 1.8rem; margin: 0; font-weight: 800; color: #ef4444;"><?php echo $totalSuspended; ?></h3>
            </div>
        </div>

     <div class="actions-bar" style="margin-bottom: 30px; background: #ffffff; padding: 15px; border-radius: 16px; border: 1px solid #e2e8f0;">
            <div class="search-box" style="width: 100%; display: flex; align-items: center; gap: 12px;">
                <span class="search-icon" style="font-size: 1.1rem; color: #64748b; display: flex; align-items: center; justify-content: center;">🔍</span>
                <input type="text" id="inputBusqueda" placeholder="Buscar cliente por nombre corporativo o usuario en tiempo real..." style="flex: 1; border: none; outline: none; font-size: 0.95rem; font-family: 'Plus Jakarta Sans', sans-serif; background: transparent;">
            </div>
        </div>
        <div class="card" style="padding: 0; overflow: hidden;">
            <div style="padding: 20px 25px; border-bottom: 1px solid #e2e8f0; background: #ffffff;">
                <h3 style="margin: 0; font-size: 1.1rem; font-weight: 700; color: var(--primary-dark);">Listado Centralizado de Cuentas</h3>
            </div>
            <div id="modalConfirmacion" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.3); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center;">
        <div class="card" style="max-width: 450px; width: 90%; padding: 30px; border-radius: 20px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04); background: #ffffff; text-align: center; transform: translateY(-20px); animation: modalFadeIn 0.25s forwards ease-out;">
            <div id="modalIcono" style="font-size: 3rem; margin-bottom: 15px;">⚠️</div>
            <h3 id="modalTitulo" style="margin: 0 0 10px 0; font-size: 1.3rem; font-weight: 800; color: var(--primary-dark);">¿Confirmar Acción Operativa?</h3>
            <p id="modalMensaje" style="color: #64748b; font-size: 0.95rem; line-height: 1.5; margin: 0 0 25px 0;">Esta acción modificará los privilegios de acceso del usuario de forma inmediata en el sistema.</p>
            
            <div style="display: flex; gap: 12px; justify-content: center;">
                <button id="btnCancelarModal" style="flex: 1; padding: 12px 20px; border-radius: 12px; border: 1px solid #e2e8f0; background: #ffffff; color: #64748b; font-weight: 700; font-size: 0.9rem; cursor: pointer; transition: all 0.2s;">Cancelar</button>
                <button id="btnConfirmarModal" style="flex: 1; padding: 12px 20px; border-radius: 12px; border: none; background: #ef4444; color: #ffffff; font-weight: 700; font-size: 0.9rem; cursor: pointer; transition: all 0.2s;">Confirmar</button>
            </div>
        </div>
    </div>

    <style>
        @keyframes modalFadeIn {
            to { transform: translateY(0); opacity: 1; }
        }
        #btnCancelarModal:hover { background: #f8fafc; color: var(--primary-dark); }
    </style>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                            <th style="padding: 16px 25px; color: #64748b; font-weight: 700; font-size: 0.85rem; text-transform: uppercase;">Nombre / Empresa</th>
                            <th style="padding: 16px 25px; color: #64748b; font-weight: 700; font-size: 0.85rem; text-transform: uppercase;">Usuario</th>
                            <th style="padding: 16px 25px; color: #64748b; font-weight: 700; font-size: 0.85rem; text-transform: uppercase;">Rol Administrativo</th>
                            <th style="padding: 16px 25px; color: #64748b; font-weight: 700; font-size: 0.85rem; text-transform: uppercase;">Estado</th>
                            <th style="padding: 16px 25px; color: #64748b; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaResultados" style="background: #ffffff;">
                        </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
    const inputBusqueda = document.getElementById('inputBusqueda');

    function actualizarTabla() {
        let formData = new FormData();
        formData.append('query', inputBusqueda.value);

        fetch('../controllers/buscar_usuarios.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById('tablaResultados').innerHTML = data;
        })
        .catch(error => console.error('Error al actualizar el listado:', error));
    }

    // Variables globales para almacenar los datos temporales del usuario a modificar
    let usuarioIdDestino = null;
    let usuarioEstadoDestino = null;

    const modal = document.getElementById('modalConfirmacion');
    const modalTitulo = document.getElementById('modalTitulo');
    const modalMensaje = document.getElementById('modalMensaje');
    const modalIcono = document.getElementById('modalIcono');
    const btnConfirmar = document.getElementById('btnConfirmarModal');
    const btnCancelar = document.getElementById('btnCancelarModal');

    // Abre el modal profesional configurando sus textos según la acción
    function cambiarEstadoUsuario(e, id, estadoActual) {
        e.preventDefault();
        
        // Guardamos los datos en memoria
        usuarioIdDestino = id;
        usuarioEstadoDestino = estadoActual;

        if (estadoActual === 'activo') {
            modalIcono.innerText = '🚫';
            modalIcono.style.color = '#ef4444';
            modalTitulo.innerText = 'Suspender Acceso';
            modalMensaje.innerText = 'El usuario perderá el acceso al sistema de forma inmediata. Podrás reactivarlo cuando lo consideres necesario.';
            btnConfirmar.style.background = '#ef4444';
            btnConfirmar.innerText = 'Suspender Cuenta';
        } else {
            modalIcono.innerText = '✅';
            modalIcono.style.color = '#16a34a';
            modalTitulo.innerText = 'Reactivar Acceso';
            modalMensaje.innerText = 'Se restaurarán las credenciales de este usuario permitiéndole iniciar sesión de manera habitual.';
            btnConfirmar.style.background = '#16a34a';
            btnConfirmar.innerText = 'Activar Cuenta';
        }

        // Mostrar modal con flexbox
        modal.style.display = 'flex';
    }

    // Ejecuta la petición AJAX real cuando el administrador da clic en "Confirmar"
    btnConfirmar.addEventListener('click', function() {
        if (!usuarioIdDestino) return;

        let formData = new FormData();
        formData.append('accion', 'cambiar_estado');
        formData.append('id', usuarioIdDestino);
        formData.append('estado_actual', usuarioEstadoDestino);
        formData.append('query', inputBusqueda.value);

        fetch('../controllers/buscar_usuarios.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById('tablaResultados').innerHTML = data;
            cerrarModal();
        })
        .catch(error => console.error('Error al ejecutar cambio de estado:', error));
    });

    // Cierra el modal limpiando variables
    function cerrarModal() {
        modal.style.display = 'none';
        usuarioIdDestino = null;
        usuarioEstadoDestino = null;
    }

    btnCancelar.addEventListener('click', cerrarModal);
    
    // Cerrar también si hace clic fuera de la tarjeta del modal
    modal.addEventListener('click', function(e) {
        if (e.target === modal) cerrarModal();
    });

    inputBusqueda.addEventListener('keyup', actualizarTabla);
    window.addEventListener('DOMContentLoaded', actualizarTabla);
    </script>
</body>
</html>