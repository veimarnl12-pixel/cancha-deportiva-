<?php
include 'conexion.php';
session_start();

// Verificar si está logueado
if (!isset($_SESSION['usuario_logueado'])) {
    header("Location: login_usuario.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$mensaje = '';
$tipo_mensaje = '';

// Procesar nuevo testimonio
if ($_POST && isset($_POST['accion']) && $_POST['accion'] == 'testimonio') {
    $calificacion = (int)$_POST['calificacion'];
    $mensaje = limpiarDatos($_POST['mensaje']);
    
    if ($calificacion >= 1 && $calificacion <= 5 && !empty($mensaje)) {
        // Verificar si ya tiene un testimonio
        $sql_check = "SELECT id FROM testimonios WHERE id = $usuario_id";
        $check_result = mysqli_query($conexion, $sql_check);
        
        if (mysqli_num_rows($check_result) == 0) {
            $sql = "INSERT INTO testimonios (usuario_id, calificacion, mensaje) VALUES ($usuario_id, $calificacion, '$mensaje')";
            if (mysqli_query($conexion, $sql)) {
                $mensaje = "¡Testimonio enviado exitosamente! Será revisado por el administrador antes de publicarse.";
                $tipo_mensaje = 'success';
            } else {
                $mensaje = "Error al enviar testimonio: " . mysqli_error($conexion);
                $tipo_mensaje = 'error';
            }
        } else {
            $mensaje = "Ya has enviado un testimonio anteriormente.";
            $tipo_mensaje = 'error';
        }
    } else {
        $mensaje = "Por favor completa todos los campos correctamente. Calificación y comentario son obligatorios.";
        $tipo_mensaje = 'error';
    }
}

// Obtener información del usuario
$sql_usuario = "SELECT * FROM usuarios WHERE id = $usuario_id";
$usuario = mysqli_fetch_assoc(mysqli_query($conexion, $sql_usuario));

// Obtener reservas del usuario
$sql_reservas = "SELECT * FROM reservas WHERE email = '{$usuario['email']}' ORDER BY fecha_creacion DESC";
$resultado_reservas = mysqli_query($conexion, $sql_reservas);

// Verificar si ya tiene testimonio
$sql_testimonio = "SELECT * FROM testimonios WHERE id = $usuario_id";
$testimonio_existente = mysqli_query($conexion, $sql_testimonio);
$tiene_testimonio = mysqli_num_rows($testimonio_existente) > 0;
$testimonio = $tiene_testimonio ? mysqli_fetch_assoc($testimonio_existente) : null;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - <?php echo htmlspecialchars($usuario['nombre']); ?></title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1>👤 Mi Perfil</h1>
            <p>Bienvenido, <?php echo htmlspecialchars($usuario['nombre']); ?>!</p>
            <p>
                <a href="index.php" style="color: white; text-decoration: underline;">🏠 Inicio</a> | 
                <a href="logout_usuario.php" style="color: white; text-decoration: underline;">🚪 Cerrar Sesión</a>
            </p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <?php if (!empty($mensaje)): ?>
                <div class="alert alert-<?php echo $tipo_mensaje; ?>" style="margin-bottom: 2rem;">
                    <?php echo $mensaje; ?>
                </div>
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 3rem;">
                <!-- Información del Usuario -->
                <div class="feature-card">
                    <h3>📋 Mi Información</h3>
                    <p><strong>Nombre:</strong> <?php echo htmlspecialchars($usuario['nombre']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
                    <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($usuario['telefono']); ?></p>
                    <p><strong>Registrado:</strong> <?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?></p>
                </div>

                <!-- Estadísticas -->
                <div class="feature-card">
                    <h3>📊 Mis Estadísticas</h3>
                    <p><strong>Total de reservas:</strong> <?php echo mysqli_num_rows($resultado_reservas); ?></p>
                    <?php 
                    $reservas_aceptadas = 0;
                    $reservas_pendientes = 0;
                    mysqli_data_seek($resultado_reservas, 0);
                    while($r = mysqli_fetch_assoc($resultado_reservas)) {
                        if($r['estado'] == 'aceptada') $reservas_aceptadas++;
                        if($r['estado'] == 'pendiente') $reservas_pendientes++;
                    }
                    mysqli_data_seek($resultado_reservas, 0);
                    ?>
                    <p><strong>Reservas aceptadas:</strong> <?php echo $reservas_aceptadas; ?></p>
                    <p><strong>Reservas pendientes:</strong> <?php echo $reservas_pendientes; ?></p>
                </div>
                
            </div>

            <!-- Sección de Testimonio -->
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); margin-bottom: 3rem;">
                <h2 style="margin-bottom: 2rem; color: #4a7c59;">⭐ Mi Testimonio</h2>
                
                <?php if (!$tiene_testimonio): ?>
                    <div style="background: #e8f5e8; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
                        <p style="color: #4a7c59; margin-bottom: 1rem; font-weight: bold;">
                            ¿Has usado nuestra cancha? ¡Comparte tu experiencia con otros usuarios!
                        </p>
                        <p style="color: #666; margin: 0;">
                            Tu opinión ayuda a otros usuarios a conocer la calidad de nuestras instalaciones.
                        </p>
                    </div>
                    
                    <form method="POST" action="" style="background: #f8f9fa; padding: 2rem; border-radius: 8px;">
                        <input type="hidden" name="accion" value="testimonio">
                        
                        <div class="form-group">
                            <label style="display: block; margin-bottom: 1rem; font-weight: bold; color: #333;">Calificación (obligatorio) *</label>
                            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                                <label style="display: flex; align-items: center; cursor: pointer; background: white; padding: 10px 15px; border-radius: 5px; border: 2px solid #ddd;">
                                    <input type="radio" name="calificacion" value="1" required style="margin-right: 8px;"> 
                                    ⭐ 1 estrella - Malo
                                </label>
                                <label style="display: flex; align-items: center; cursor: pointer; background: white; padding: 10px 15px; border-radius: 5px; border: 2px solid #ddd;">
                                    <input type="radio" name="calificacion" value="2" required style="margin-right: 8px;"> 
                                    ⭐⭐ 2 estrellas - Regular
                                </label>
                                <label style="display: flex; align-items: center; cursor: pointer; background: white; padding: 10px 15px; border-radius: 5px; border: 2px solid #ddd;">
                                    <input type="radio" name="calificacion" value="3" required style="margin-right: 8px;"> 
                                    ⭐⭐⭐ 3 estrellas - Bueno
                                </label>
                                <label style="display: flex; align-items: center; cursor: pointer; background: white; padding: 10px 15px; border-radius: 5px; border: 2px solid #ddd;">
                                    <input type="radio" name="calificacion" value="4" required style="margin-right: 8px;"> 
                                    ⭐⭐⭐⭐ 4 estrellas - Muy bueno
                                </label>
                                <label style="display: flex; align-items: center; cursor: pointer; background: white; padding: 10px 15px; border-radius: 5px; border: 2px solid #ddd;">
                                    <input type="radio" name="calificacion" value="5" required style="margin-right: 8px;"> 
                                    ⭐⭐⭐⭐⭐ 5 estrellas - Excelente
                                </label>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="mensaje" style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333;">Tu Comentario (obligatorio) *</label>
                            <textarea id="mensaje" name="mensaje" rows="5" required 
                                      style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 5px; font-size: 1rem;"
                                      placeholder="Describe tu experiencia: ¿cómo fue el estado de la cancha? ¿el servicio? ¿recomendarías el lugar? (mínimo 20 caracteres)" 
                                      minlength="20"></textarea>
                            <small style="color: #666;">Mínimo 20 caracteres</small>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn" style="width: 100%; font-size: 1.2rem; padding: 15px;">
                                📝 Enviar Testimonio
                            </button>
                        </div>
                    </form>
                    
                    <div style="background: #fff3cd; padding: 1rem; border-radius: 5px; margin-top: 1rem;">
                        <p style="color: #856404; margin: 0; font-size: 0.9rem;">
                            <strong>Nota:</strong> Tu testimonio será revisado por el administrador antes de ser publicado en el sitio web.
                        </p>
                    </div>
                <?php else: ?>
                    <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #4a7c59;">
                        <h4 style="color: #4a7c59; margin-bottom: 1rem;">✅ Tu testimonio ya fue enviado:</h4>
                        
                        <div style="margin-bottom: 1rem;">
                            <strong>Calificación:</strong>
                            <span style="color: #ffd700; font-size: 1.2rem; margin-left: 0.5rem;">
                                <?php 
                                for($i = 1; $i <= 5; $i++) {
                                    echo ($i <= $testimonio['calificacion']) ? '⭐' : '☆';
                                }
                                ?>
                            </span>
                            (<?php echo $testimonio['calificacion']; ?>/5)
                        </div>
                        
                        <div style="margin-bottom: 1rem;">
                            <strong>mensaje:</strong><br>
                            <div style="background: white; padding: 1rem; border-radius: 5px; margin-top: 0.5rem;">
                                <em>"<?php echo htmlspecialchars($testimonio['comentario']); ?>"</em>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 1rem;">
                            <strong>Estado:</strong>
                            <span style="color: <?php echo $testimonio['aprobado'] ? '#28a745' : '#ffa500'; ?>; font-weight: bold;">
                                <?php echo $testimonio['aprobado'] ? '✅ PUBLICADO en el sitio web' : '⏳ PENDIENTE de aprobación'; ?>
                            </span>
                        </div>
                        
                        <p style="font-size: 0.9rem; color: #666; margin: 0;">
                            Enviado el <?php echo date('d/m/Y H:i', strtotime($testimonio['fecha'])); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Mis Reservas -->
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
                <h2 style="margin-bottom: 2rem; color: #4a7c59;">📅 Mis Reservas</h2>
                
                <?php if (mysqli_num_rows($resultado_reservas) > 0): ?>
                    <div style="overflow-x: auto;">
                        <table class="reservas-table">
                            <thead>
                                <tr>
                                    <th>N° Reserva</th>
                                    <th>Fecha</th>
                                    <th>Horario</th>
                                    <th>Actividad</th>
                                    <th>Estado</th>
                                    <th>Solicitud</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($reserva = mysqli_fetch_assoc($resultado_reservas)): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($reserva['numero_reserva']); ?></strong></td>
                                    <td><?php echo date('d/m/Y', strtotime($reserva['fecha_reserva'])); ?></td>
                                    <td>
                                        <?php 
                                        echo date('H:i', strtotime($reserva['hora_inicio'])) . ' - ' . date('H:i', strtotime($reserva['hora_fin']));
                                        ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $actividades = [
                                            'futbol' => '⚽ Fútbol',
                                            'voley' => '🏐 Vóley',
                                            'basquet' => '🏀 Básquet',
                                            'atletismo' => '🏃‍♂️ Atletismo',
                                            'evento_civico' => '🎭 Evento Cívico',
                                            'graduacion' => '🎓 Graduación',
                                            'festival' => '🎪 Festival'
                                        ];
                                        echo $actividades[$reserva['tipo_actividad']] ?? ucfirst($reserva['tipo_actividad']);
                                        ?>
                                    </td>
                                    <td>
                                        <span class="estado-<?php echo $reserva['estado']; ?>">
                                            <?php 
                                            switch($reserva['estado']) {
                                                case 'pendiente': echo '⏳ PENDIENTE'; break;
                                                case 'aceptada': echo '✅ ACEPTADA'; break;
                                                case 'rechazada': echo '❌ RECHAZADA'; break;
                                            }
                                            ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($reserva['fecha_creacion'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 2rem; color: #666;">
                        <h4>📝 No tienes reservas aún</h4>
                        <p>Cuando hagas una reserva aparecerá aquí.</p>
                        <a href="reservar.php" class="btn" style="margin-top: 1rem;">Hacer Primera Reserva</a>
                    </div>
                <?php endif; ?>
            </div>

            <div style="text-align: center; margin-top: 3rem;">
                <a href="reservar.php" class="btn" style="margin-right: 1rem;">📋 Nueva Reserva</a>
                <a href="consultar.php" class="btn" style="background: #17a2b8; margin-right: 1rem;">🔍 Consultar Reserva</a>
                <a href="index.php" class="btn" style="background: #6c757d;">🏠 Volver al Inicio</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Cancha Deportiva Satélite Norte - Warnes, Santa Cruz, Bolivia</p>
        </div>
    </footer>

    <script>
        // Agregar efectos visuales a las opciones de calificación
        document.querySelectorAll('input[name="calificacion"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                // Remover selección previa
                document.querySelectorAll('label').forEach(function(label) {
                    if (label.querySelector('input[name="calificacion"]')) {
                        label.style.borderColor = '#ddd';
                        label.style.backgroundColor = 'white';
                    }
                });
                
                // Marcar la selección actual
                this.parentElement.style.borderColor = '#4a7c59';
                this.parentElement.style.backgroundColor = '#e8f5e8';
            });
        });
    </script>
</body>
</html>