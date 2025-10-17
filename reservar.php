<?php
include 'conexion.php';

$mensaje = '';
$tipo_mensaje = '';

// Si el formulario fue enviado
if ($_POST) {
    $nombre = limpiarDatos($_POST['nombre']);
    $telefono = limpiarDatos($_POST['telefono']);
    $email = limpiarDatos($_POST['email']);
    $fecha_reserva = $_POST['fecha_reserva'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fin = $_POST['hora_fin'];
    $tipo_actividad = $_POST['tipo_actividad'];
    $comentarios = limpiarDatos($_POST['comentarios']);

    // Validaciones
    $errores = [];

    if (empty($nombre)) $errores[] = "El nombre es obligatorio";
    if (empty($telefono)) $errores[] = "El teléfono es obligatorio";
    if (empty($email)) $errores[] = "El email es obligatorio";
    if (empty($fecha_reserva)) $errores[] = "La fecha es obligatoria";
    if (empty($hora_inicio)) $errores[] = "La hora de inicio es obligatoria";
    if (empty($hora_fin)) $errores[] = "La hora de fin es obligatoria";
    
    // Validar que la fecha no sea en el pasado
    if (!validarFecha($fecha_reserva)) {
        $errores[] = "No se puede reservar para fechas pasadas";
    }
    
    // Validar que la hora de fin sea mayor a la de inicio
    if ($hora_fin <= $hora_inicio) {
        $errores[] = "La hora de fin debe ser mayor a la hora de inicio";
    }
    
    // Validar disponibilidad
    if (!verificarDisponibilidad($conexion, $fecha_reserva, $hora_inicio, $hora_fin)) {
        $errores[] = "El horario seleccionado no está disponible";
    }

    if (empty($errores)) {
        // Generar número de reserva único
        do {
            $numero_reserva = generarNumeroReserva();
            $check_sql = "SELECT id FROM reservas WHERE numero_reserva = '$numero_reserva'";
            $check_resultado = mysqli_query($conexion, $check_sql);
        } while (mysqli_num_rows($check_resultado) > 0);

        // Insertar la reserva
        $sql = "INSERT INTO reservas (numero_reserva, nombre, telefono, email, fecha_reserva, hora_inicio, hora_fin, tipo_actividad, comentarios) 
                VALUES ('$numero_reserva', '$nombre', '$telefono', '$email', '$fecha_reserva', '$hora_inicio', '$hora_fin', '$tipo_actividad', '$comentarios')";

        if (mysqli_query($conexion, $sql)) {
            $mensaje = "¡Reserva creada exitosamente! Tu número de reserva es: <strong>$numero_reserva</strong><br>
                      Te contactaremos pronto para confirmar los detalles.<br>
                      Puedes contactarnos por WhatsApp: <a href='https://wa.me/59170123456?text=Hola, mi número de reserva es $numero_reserva' target='_blank'>+591 70123456</a>";
            $tipo_mensaje = 'success';
        } else {
            $mensaje = "Error al crear la reserva. Por favor, inténtalo de nuevo.";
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
    <title>Reservar Cancha - Satélite Norte</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1>📋 Reservar Cancha</h1>
            <p><a href="index.php" style="color: white; text-decoration: underline;">← Volver al inicio</a></p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <?php if (!empty($mensaje)): ?>
                <div class="alert alert-<?php echo $tipo_mensaje; ?>">
                    <?php echo $mensaje; ?>
                </div>
                
                <?php if ($tipo_mensaje == 'success'): ?>
                    <div style="text-align: center; margin: 2rem 0;">
                        <a href="consultar.php" class="btn">Consultar Estado de Reserva</a>
                        <a href="index.php" class="btn" style="background: #6c757d;">Volver al Inicio</a>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="form-container">
                <h2>Formulario de Reserva</h2>
                <p style="margin-bottom: 2rem; color: #666;">Completa todos los campos para realizar tu reserva. El administrador revisará tu solicitud y te contactará para confirmar.</p>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nombre">Nombre Completo *</label>
                        <input type="text" id="nombre" name="nombre" required value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="telefono">Teléfono *</label>
                        <input type="tel" id="telefono" name="telefono" required value="<?php echo isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : ''; ?>" placeholder="70123456">
                    </div>

                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" placeholder="tu@email.com">
                    </div>

                    <div class="form-group">
                        <label for="fecha_reserva">Fecha de Reserva *</label>
                        <input type="date" id="fecha_reserva" name="fecha_reserva" required 
                               min="<?php echo date('Y-m-d'); ?>" 
                               value="<?php echo isset($datos_formulario['fecha_reserva']) ? $datos_formulario['fecha_reserva'] : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="hora_inicio">Hora de Inicio *</label>
                        <select id="hora_inicio" name="hora_inicio" required>
                            <option value="">Seleccionar hora</option>
                            <?php
                            for ($i = 6; $i <= 21; $i++) {
                                $hora = sprintf("%02d:00", $i);
                                $selected = (isset($_POST['hora_inicio']) && $_POST['hora_inicio'] == $hora) ? 'selected' : '';
                                echo "<option value='$hora' $selected>$hora</option>";
                                
                                $hora_media = sprintf("%02d:30", $i);
                                $selected = (isset($_POST['hora_inicio']) && $_POST['hora_inicio'] == $hora_media) ? 'selected' : '';
                                echo "<option value='$hora_media' $selected>$hora_media</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="hora_fin">Hora de Fin *</label>
                        <select id="hora_fin" name="hora_fin" required>
                            <option value="">Seleccionar hora</option>
                            <?php
                            for ($i = 7; $i <= 22; $i++) {
                                $hora = sprintf("%02d:00", $i);
                                $selected = (isset($_POST['hora_fin']) && $_POST['hora_fin'] == $hora) ? 'selected' : '';
                                echo "<option value='$hora' $selected>$hora</option>";
                                
                                $hora_media = sprintf("%02d:30", $i);
                                $selected = (isset($_POST['hora_fin']) && $_POST['hora_fin'] == $hora_media) ? 'selected' : '';
                                echo "<option value='$hora_media' $selected>$hora_media</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tipo_actividad">Tipo de Actividad *</label>
                        <select id="tipo_actividad" name="tipo_actividad" required>
                            <option value="">Seleccionar actividad</option>
                            <option value="futbol" <?php echo (isset($_POST['tipo_actividad']) && $_POST['tipo_actividad'] == 'futbol') ? 'selected' : ''; ?>>Fútbol</option>
                            <option value="voley" <?php echo (isset($_POST['tipo_actividad']) && $_POST['tipo_actividad'] == 'voley') ? 'selected' : ''; ?>>Vóley</option>
                            <option value="basquet" <?php echo (isset($_POST['tipo_actividad']) && $_POST['tipo_actividad'] == 'basquet') ? 'selected' : ''; ?>>Básquetbol</option>
                            <option value="atletismo" <?php echo (isset($_POST['tipo_actividad']) && $_POST['tipo_actividad'] == 'atletismo') ? 'selected' : ''; ?>>Atletismo</option>
                            <option value="evento_civico" <?php echo (isset($_POST['tipo_actividad']) && $_POST['tipo_actividad'] == 'evento_civico') ? 'selected' : ''; ?>>Evento Cívico</option>
                            <option value="graduacion" <?php echo (isset($_POST['tipo_actividad']) && $_POST['tipo_actividad'] == 'graduacion') ? 'selected' : ''; ?>>Graduación</option>
                            <option value="festival" <?php echo (isset($_POST['tipo_actividad']) && $_POST['tipo_actividad'] == 'festival') ? 'selected' : ''; ?>>Festival</option>
                            <option value="otro" <?php echo (isset($_POST['tipo_actividad']) && $_POST['tipo_actividad'] == 'otro') ? 'selected' : ''; ?>>Otro</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="comentarios">Comentarios Adicionales</label>
                        <textarea id="comentarios" name="comentarios" rows="4" placeholder="Describe detalles específicos de tu evento, número de participantes, equipamiento necesario, etc."><?php echo isset($_POST['comentarios']) ? htmlspecialchars($_POST['comentarios']) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn" style="width: 100%; font-size: 1.1rem;">🏟️ Crear Reserva</button>
                    </div>
                </form>

                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-top: 2rem;">
                    <h3 style="color: #4a7c59; margin-bottom: 1rem;">ℹ️ Información Importante</h3>
                    <ul style="color: #666; line-height: 1.8;">
                        <li>Las reservas están sujetas a aprobación del administrador</li>
                        <li>Recibirás confirmación en un plazo máximo de 24 horas</li>
                        <li>El pago se coordina directamente vía WhatsApp</li>
                        <li>Horario de atención: 6:00 AM - 10:00 PM</li>
                        <li>Para eventos especiales, contactar con 48 horas de anticipación</li>
                    </ul>
                </div>

                <div style="text-align: center; margin-top: 2rem;">
                    <a href="https://wa.me/59170123456?text=Hola, tengo consultas sobre reservas" target="_blank" class="btn btn-whatsapp">💬 Contactar por WhatsApp</a>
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