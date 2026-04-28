<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acustisonex C.A. | Gestión Profesional</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        .msg-alerta-estetica {
            padding: 10px;
            border-radius: 6px;
            margin: 15px 0;
            font-size: 0.8rem;
            text-align: center;
            font-weight: 600;
            animation: fadeIn 0.3s ease;
        }
        .error-estilo { background: #fef2f2; color: #dc2626; border: 1px solid #fee2e2; }
        .exito-estilo { background: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="split-container">
        <div class="left-side">
            <div class="overlay"></div>
            <div class="brand-content">
                <h1>Acustisonexs<span>C.A.</span></h1>
                <p>Innovación en soluciones de goma espuma y confort industrial.</p>
            </div>
        </div>

        <div class="right-side">
            
            <div class="login-form-container" id="login-form">
                <div class="form-header">
                    <h2>Panel Administrativo</h2>
                    <p>Acceso para personal y clientes de Acustisonex.</p>
                </div>

                <?php if(isset($_SESSION['error_auth'])): ?>
                    <div class="msg-alerta-estetica error-estilo">
                        ⚠️ <?php echo $_SESSION['error_auth']; unset($_SESSION['error_auth']); ?>
                    </div>
                <?php endif; ?>
                <?php if(isset($_SESSION['exito_auth'])): ?>
                    <div class="msg-alerta-estetica exito-estilo">
                        ✅ <?php echo $_SESSION['exito_auth']; unset($_SESSION['exito_auth']); ?>
                    </div>
                <?php endif; ?>

                <div id="js-alerta-login"></div> <form action="controllers/auth_controller.php" method="POST" id="form-login">
                    <input type="hidden" name="action" value="login">
                    <div class="input-wrapper">
                        <label>Usuario</label>
                        <input type="text" name="usuario" placeholder="Ej: admin_acustisonex">
                    </div>
                    <div class="input-wrapper">
                        <label>Contraseña</label>
                        <input type="password" name="password" placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn-premium">Entrar al Sistema</button>
                </form>
                <p style="margin-top:25px; text-align:center; color: #64748b;">
                    ¿Eres nuevo? <a href="#" onclick="toggleForm()" style="color: #3b82f6; text-decoration: none; font-weight: 600;">Regístrate</a>
                </p>
            </div>

            <div class="login-form-container" id="register-form" style="display: none;">
                <div class="form-header">
                    <h2>Crear Cuenta</h2>
                    <p>Únete a nuestra plataforma de pedidos mayoristas.</p>
                </div>

                <div id="js-alerta-registro"></div> <form action="controllers/auth_controller.php" method="POST" id="form-registro">
                    <input type="hidden" name="action" value="register">
                    <div class="input-wrapper">
                        <label>Nombre Completo</label>
                        <input type="text" name="nombre" placeholder="Ej: Juan Pérez">
                    </div>
                    <div class="input-wrapper">
                        <label>Usuario</label>
                        <input type="text" name="usuario" placeholder="Nombre de usuario">
                    </div>
                    <div class="input-wrapper">
                        <label>Contraseña</label>
                        <input type="password" name="password" placeholder="Mínimo 8 caracteres">
                    </div>
                    <button type="submit" class="btn-premium">Crear Cuenta</button>
                </form>
                <p style="margin-top:25px; text-align:center; color: #64748b;">
                    ¿Ya tienes cuenta? <a href="#" onclick="toggleForm()" style="color: #3b82f6; text-decoration: none; font-weight: 600;">Inicia sesión</a>
                </p>
            </div>

            <div class="form-footer" style="position: absolute; bottom: 30px;">
                <p>&copy; 2026 Acustisonexs C.A. - Todos los derechos reservados.</p>
            </div>
        </div>
    </div>

    <script>
    // Función para mostrar errores estéticos 
    function mostrarErrorLocal(mensaje, contenedorId) {
        const contenedor = document.getElementById(contenedorId);
        contenedor.innerHTML = `<div class="msg-alerta-estetica error-estilo">⚠️ ${mensaje}</div>`;
        
        // Limpiar el mensaje 
        setTimeout(() => { contenedor.innerHTML = ''; }, 5000);
    }

    function toggleForm() {
        const login = document.getElementById('login-form');
        const register = document.getElementById('register-form');
        if (login.style.display === 'none') {
            login.style.display = 'block';
            register.style.display = 'none';
        } else {
            login.style.display = 'none';
            register.style.display = 'block';
        }
    }
    // VALIDACIÓN REGISTRO
    document.getElementById('form-registro').addEventListener('submit', function(e) {
        const nombre = this.querySelector('input[name="nombre"]').value.trim();
        const usuario = this.querySelector('input[name="usuario"]').value.trim();
        const pass = this.querySelector('input[name="password"]').value;

        if (nombre === "" || usuario === "" || pass === "") {
            e.preventDefault();
            mostrarErrorLocal("Todos los campos son requeridos.", "js-alerta-registro");
        } else if (pass.length < 8) {
            e.preventDefault();
            mostrarErrorLocal("La clave debe tener al menos 8 caracteres.", "js-alerta-registro");
        }
    });

    // VALIDACIÓN LOGIN
    document.getElementById('form-login').addEventListener('submit', function(e) {
        const usuario = this.querySelector('input[name="usuario"]').value.trim();
        const pass = this.querySelector('input[name="password"]').value.trim();

        if (usuario === "" || pass === "") {
            e.preventDefault();
            mostrarErrorLocal("Ingresa tus credenciales.", "js-alerta-login");
        }
    });
    </script>
</body>
</html>