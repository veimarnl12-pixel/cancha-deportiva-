<?php
include 'conexion.php';
session_start();

$mensaje = '';
$tipo_mensaje = '';

// Si ya está logueado, redirigir
if (isset($_SESSION['usuario_logueado'])) {
    header("Location: perfil_usuario.php");
    exit;
}

if ($_POST) {
    $email = limpiarDatos($_POST['email']);
    $password = limpiarDatos($_POST['password']);
    
    if (!empty($email) && !empty($password)) {
        $sql = "SELECT * FROM usuarios WHERE email = '$email' AND password = '$password'";
        $resultado = mysqli_query($conexion, $sql);
        
        if (mysqli_num_rows($resultado) > 0) {
            $usuario = mysqli_fetch_assoc($resultado);
            $_SESSION['usuario_logueado'] = true;
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_email'] = $usuario['email'];
            
            header("Location: perfil_usuario.php");
            exit;
        } else {
            $mensaje = "Email o contraseña incorrectos";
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
    <title>Iniciar Sesión - Usuario</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1>🔐 Iniciar Sesión - Usuario</h1>
            <p>
                <a href="index.php" style="color: white; text-decoration: underline;">← Volver al inicio</a> | 
                <a href="registro.php" style="color: white; text-decoration: underline;">¿No tienes cuenta? Regístrate</a>
            </p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="form-container" style="max-width: 400px;">
                <h2 style="text-align: center; margin-bottom: 2rem;">Acceso de Usuario</h2>

                <?php if (!empty($mensaje)): ?>
                    <div class="alert alert-<?php echo $tipo_mensaje; ?>">
                        <?php echo $mensaje; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="email">📧 Email</label>
                        <input type="email" id="email" name="email" required 
                               placeholder="tu@email.com"
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="password">🔒 Contraseña</label>
                        <input type="password" id="password" name="password" required 
                               placeholder="Tu contraseña">
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn" style="width: 100%; font-size: 1.1rem;">
                            🚀 Iniciar Sesión
                        </button>
                    </div>
                </form>

                <div style="text-align: center; margin-top: 2rem;">
                    <p style="color: #666;">
                        ¿No tienes cuenta? <a href="registro.php" style="color: #4a7c59; font-weight: bold;">Regístrate gratis aquí</a>
                    </p>
                </div>

                <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 1rem; border-radius: 8px; margin-top: 1rem;">
                    <p style="color: #856404; font-size: 0.9rem; margin: 0; text-align: center;">
                        <strong>Usuarios demo:</strong><br>
                        Email: <code>juan@email.com</code> | Contraseña: <code>juan123</code><br>
                        Email: <code>maria@email.com</code> | Contraseña: <code>maria123</code>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Información sobre beneficios -->
    <section class="section" style="background: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">¿Por qué registrarse?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <h3>⭐ Deja Testimonios</h3>
                    <p>Comparte tu experiencia y ayuda a otros usuarios conocer la calidad de nuestras instalaciones.</p>
                </div>
                <div class="feature-card">
                    <h3>📋 Historial de Reservas</h3>
                    <p>Ve todas tus reservas pasadas, presentes y futuras en un solo lugar.</p>
                </div>
                <div class="feature-card">
                    <h3>⚡ Reservas Más Rápidas</h3>
                    <p>Tus datos se guardan automáticamente para hacer reservas futuras en segundos.</p>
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