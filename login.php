<?php
include 'conexion.php';
session_start();

$mensaje = '';
$tipo_mensaje = '';

// Si ya está logueado, redirigir al panel
if (isset($_SESSION['admin_logueado'])) {
    header("Location: admin/panel.php");
    exit;
}

// Si se envió el formulario
if ($_POST) {
    $usuario = limpiarDatos($_POST['usuario']);
    $password = limpiarDatos($_POST['password']);
    
    if (!empty($usuario) && !empty($password)) {
        // Consultar admin en la base de datos
        $sql = "SELECT * FROM admin WHERE usuario = '$usuario' AND password = '$password'";
        $resultado = mysqli_query($conexion, $sql);
        
        if (mysqli_num_rows($resultado) > 0) {
            $_SESSION['admin_logueado'] = true;
            $_SESSION['admin_usuario'] = $usuario;
            header("Location: admin/panel.php");
            exit;
        } else {
            $mensaje = "Usuario o contraseña incorrectos";
            $tipo_mensaje = 'error';
        }
    } else {
        $mensaje = "Por favor completa todos los campos";
        $tipo_mensaje = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrador - Cancha Satélite Norte</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1>🔐 Panel de Administrador</h1>
            <p><a href="index.php" style="color: white; text-decoration: underline;">← Volver al inicio</a></p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="form-container" style="max-width: 400px;">
                <h2 style="text-align: center; margin-bottom: 2rem;">Iniciar Sesión</h2>

                <?php if (!empty($mensaje)): ?>
                    <div class="alert alert-<?php echo $tipo_mensaje; ?>">
                        <?php echo $mensaje; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="usuario">👤 Usuario</label>
                        <input type="text" id="usuario" name="usuario" required 
                               placeholder="Ingresa tu usuario"
                               value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="password">🔒 Contraseña</label>
                        <input type="password" id="password" name="password" required 
                               placeholder="Ingresa tu contraseña">
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn" style="width: 100%; font-size: 1.1rem;">
                            🚀 Ingresar al Panel
                        </button>
                    </div>
                </form>

                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-top: 2rem; text-align: center;">
                    <h4 style="color: #4a7c59; margin-bottom: 1rem;">ℹ️ Acceso Administrativo</h4>
                    <p style="color: #666; font-size: 0.9rem; margin: 0;">
                        Este panel es exclusivo para administradores de la cancha.<br>
                        Si no tienes credenciales de acceso, contacta al propietario.
                    </p>
                </div>

                <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 1rem; border-radius: 8px; margin-top: 1rem;">
                    <p style="color: #856404; font-size: 0.9rem; margin: 0; text-align: center;">
                        <strong>Demo:</strong> Usuario: <code>admin</code> | Contraseña: <code>123456</code>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Información sobre funciones del panel -->
    <section class="section" style="background: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">Panel de Administración</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <h3>📋 Gestionar Reservas</h3>
                    <p>Visualiza todas las reservas, acepta o rechaza solicitudes según disponibilidad.</p>
                </div>
                <div class="feature-card">
                    <h3>👥 Control de Usuarios</h3>
                    <p>Administra la información de usuarios registrados y sus reservas históricas.</p>
                </div>
                <div class="feature-card">
                    <h3>💬 Gestionar Testimonios</h3>
                    <p>Revisa y aprueba testimonios de usuarios antes de publicarlos en el sitio.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Cancha Deportiva Satélite Norte - Warnes, Santa Cruz, Bolivia</p>
        </div>
    </footer>
</body>
</html>