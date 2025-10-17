<?php
include 'conexion.php';
session_start();

$mensaje = '';
$tipo_mensaje = '';

if ($_POST) {
    $nombre = limpiarDatos($_POST['nombre']);
    $email = limpiarDatos($_POST['email']);
    $telefono = limpiarDatos($_POST['telefono']);
    $password = limpiarDatos($_POST['password']);
    $confirmar_password = limpiarDatos($_POST['confirmar_password']);
    
    // Validaciones
    $errores = [];
    
    if (empty($nombre)) $errores[] = "El nombre es obligatorio";
    if (empty($email)) $errores[] = "El email es obligatorio";
    if (empty($telefono)) $errores[] = "El teléfono es obligatorio";
    if (empty($password)) $errores[] = "La contraseña es obligatoria";
    if ($password != $confirmar_password) $errores[] = "Las contraseñas no coinciden";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "Email no válido";
    
    // Verificar si el email ya existe
    if (empty($errores)) {
        $sql_check = "SELECT id FROM usuarios WHERE email = '$email'";
        $resultado_check = mysqli_query($conexion, $sql_check);
        if (mysqli_num_rows($resultado_check) > 0) {
            $errores[] = "Este email ya está registrado";
        }
    }
    
    if (empty($errores)) {
        // Registrar usuario
        $sql = "INSERT INTO usuarios (nombre, email, telefono, password) VALUES ('$nombre', '$email', '$telefono', '$password')";
        
        if (mysqli_query($conexion, $sql)) {
            $mensaje = "¡Registro exitoso! Ya puedes iniciar sesión y dejar testimonios.";
            $tipo_mensaje = 'success';
        } else {
            $mensaje = "Error al registrar usuario. Inténtalo de nuevo.";
            $tipo_mensaje = 'error';
        }
    } else {
        $mensaje = implode("<br>", $errores);
        $tipo_mensaje = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario - Cancha Satélite Norte</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1>📝 Registro de Usuario</h1>
            <p>
                <a href="index.php" style="color: white; text-decoration: underline;">← Volver al inicio</a> | 
                <a href="login_usuario.php" style="color: white; text-decoration: underline;">¿Ya tienes cuenta? Inicia sesión</a>
            </p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="form-container">
                <h2>Crear Cuenta de Usuario</h2>
                <p style="margin-bottom: 2rem; color: #666;">
                    Regístrate para poder dejar testimonios y tener un historial de tus reservas.
                </p>

                <?php if (!empty($mensaje)): ?>
                    <div class="alert alert-<?php echo $tipo_mensaje; ?>">
                        <?php echo $mensaje; ?>
                    </div>
                    
                    <?php if ($tipo_mensaje == 'success'): ?>
                        <div style="text-align: center; margin: 2rem 0;">
                            <a href="login_usuario.php" class="btn">Iniciar Sesión</a>
                            <a href="index.php" class="btn" style="background: #6c757d;">Volver al Inicio</a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nombre">Nombre Completo *</label>
                        <input type="text" id="nombre" name="nombre" required 
                               value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>" 
                               placeholder="Tu nombre completo">
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                               placeholder="tu@email.com">
                    </div>

                    <div class="form-group">
                        <label for="telefono">Teléfono *</label>
                        <input type="tel" id="telefono" name="telefono" required 
                               value="<?php echo isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : ''; ?>" 
                               placeholder="70123456">
                    </div>

                    <div class="form-group">
                        <label for="password">Contraseña *</label>
                        <input type="password" id="password" name="password" required 
                               placeholder="Mínimo 4 caracteres" minlength="4">
                    </div>

                    <div class="form-group">
                        <label for="confirmar_password">Confirmar Contraseña *</label>
                        <input type="password" id="confirmar_password" name="confirmar_password" required 
                               placeholder="Repite tu contraseña">
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn" style="width: 100%; font-size: 1.1rem;">
                            🚀 Crear Cuenta
                        </button>
                    </div>
                </form>

                <div style="background: #e8f5e8; padding: 1.5rem; border-radius: 8px; margin-top: 2rem;">
                    <h4 style="color: #4a7c59; margin-bottom: 1rem;">✨ Beneficios de Registrarse</h4>
                    <ul style="color: #666; line-height: 1.8; margin: 0; padding-left: 1.5rem;">
                        <li>Deja testimonios y calificaciones sobre la cancha</li>
                        <li>Historial completo de todas tus reservas</li>
                        <li>Datos guardados para futuras reservas más rápidas</li>
                        <li>Notificaciones por email sobre el estado de tus reservas</li>
                    </ul>
                </div>

                <div style="text-align: center; margin-top: 2rem;">
                    <p style="color: #666;">
                        ¿Ya tienes cuenta? <a href="login_usuario.php" style="color: #4a7c59; font-weight: bold;">Inicia sesión aquí</a>
                    </p>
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