<?php
include 'conexion.php';

$reserva = null;
$mensaje = '';
$tipo_mensaje = '';

if ($_POST && !empty($_POST['numero_reserva'])) {
    $numero_reserva = limpiarDatos($_POST['numero_reserva']);
    
    $sql = "SELECT * FROM reservas WHERE numero_reserva = '$numero_reserva'";
    $resultado = mysqli_query($conexion, $sql);
    
    if (mysqli_num_rows($resultado) > 0) {
        $reserva = mysqli_fetch_assoc($resultado);
    } else {
        $mensaje = "No se encontró ninguna reserva con el número: $numero_reserva";
        $tipo_mensaje = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Reserva - Satélite Norte</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1>🔍 Consultar Estado de Reserva</h1>
            <p><a href="index.php" style="color: white; text-decoration: underline;">← Volver al inicio</a></p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="form-container">
                <h2>Buscar mi Reserva</h2>
                <p style="margin-bottom: 2rem; color: #666;">Ingresa tu número de reserva para consultar el estado actual.</p>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="numero_reserva">Número de Reserva</label>
                        <input type="text" id="numero_reserva" name="numero_reserva" required 
                               placeholder="Ej: R20241234" 
                               value="<?php echo isset($_POST['numero_reserva']) ? htmlspecialchars($_POST['numero_reserva']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn" style="width: 100%;">🔍 Consultar Estado</button>
                    </div>
                </form>

                <?php if (!empty($mensaje)): ?>
                    <div class="alert alert-<?php echo $tipo_mensaje; ?>">
                        <?php echo $mensaje; ?>
                    </div>
                <?php endif; ?>

                <?php if ($reserva): ?>
                    <div style="background: #f8f9fa; padding: 2rem; border-radius: 10px; margin-top: 2rem;">
                        <h3 style="color: #4a7c59; margin-bottom: 1.5rem;">📋 Detalles de la Reserva</h3>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <strong>Número de Reserva:</strong><br>
                                <span style="font-size: 1.2rem; color: #4a7c59; font-weight: bold;"><?php echo htmlspecialchars($reserva['numero_reserva']); ?></span>
                            </div>
                            <div>
                                <strong>Estado:</strong><br>
                                <span class="estado-<?php echo $reserva['estado']; ?>" style="font-size: 1.1rem;">
                                    <?php 
                                    switch($reserva['estado']) {
                                        case 'pendiente':
                                            echo '⏳ PENDIENTE';
                                            break;
                                        case 'aceptada':
                                            echo '✅ ACEPTADA';
                                            break;
                                        case 'rechazada':
                                            echo '❌ RECHAZADA';
                                            break;
                                    }
                                    ?>
                                </span>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <strong>Nombre:</strong><br>
                                <?php echo htmlspecialchars($reserva['nombre']); ?>
                            </div>
                            <div>
                                <strong>Teléfono:</strong><br>
                                <?php echo htmlspecialchars($reserva['telefono']); ?>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <strong>Fecha de Reserva:</strong><br>
                                <?php 
                                $fecha_formateada = date('d/m/Y', strtotime($reserva['fecha_reserva']));
                                echo $fecha_formateada;
                                ?>
                            </div>
                            <div>
                                <strong>Horario:</strong><br>
                                <?php 
                                echo date('H:i', strtotime($reserva['hora_inicio'])) . ' - ' . date('H:i', strtotime($reserva['hora_fin']));
                                ?>
                            </div>
                        </div>

                        <div style="margin-bottom: 1rem;">
                            <strong>Tipo de Actividad:</strong><br>
                            <?php 
                            $actividades = [
                                'futbol' => 'Fútbol ⚽',
                                'voley' => 'Vóley 🏐',
                                'basquet' => 'Básquetbol 🏀',
                                'atletismo' => 'Atletismo 🏃‍♂️',
                                'evento_civico' => 'Evento Cívico 🎭',
                                'graduacion' => 'Graduación 🎓',
                                'festival' => 'Festival 🎪',
                                'otro' => 'Otro'
                            ];
                            echo $actividades[$reserva['tipo_actividad']] ?? ucfirst($reserva['tipo_actividad']);
                            ?>
                        </div>

                        <?php if (!empty($reserva['comentarios'])): ?>
                        <div style="margin-bottom: 1rem;">
                            <strong>Comentarios:</strong><br>
                            <?php echo htmlspecialchars($reserva['comentarios']); ?>
                        </div>
                        <?php endif; ?>

                        <div>
                            <strong>Fecha de Solicitud:</strong><br>
                            <?php echo date('d/m/Y H:i', strtotime($reserva['fecha_creacion'])); ?>
                        </div>

                        <!-- Mensaje según estado -->
                        <?php if ($reserva['estado'] == 'pendiente'): ?>
                            <div class="alert alert-info" style="margin-top: 1.5rem;">
                                <strong>ℹ️ Tu reserva está siendo revisada</strong><br>
                                El administrador evaluará tu solicitud y te contactará pronto. Mientras tanto, puedes escribirnos por WhatsApp para cualquier consulta.
                            </div>
                        <?php elseif ($reserva['estado'] == 'aceptada'): ?>
                            <div class="alert alert-success" style="margin-top: 1.5rem;">
                                <strong>🎉 ¡Felicitaciones! Tu reserva ha sido ACEPTADA</strong><br>
                                Contacta al administrador por WhatsApp para coordinar el pago y últimos detalles.
                            </div>
                        <?php elseif ($reserva['estado'] == 'rechazada'): ?>
                            <div class="alert alert-error" style="margin-top: 1.5rem;">
                                <strong>❌ Tu reserva ha sido RECHAZADA</strong><br>
                                Contacta al administrador para conocer los motivos y evaluar alternativas.
                            </div>
                        <?php endif; ?>

                        <div style="text-align: center; margin-top: 2rem;">
                            <a href="https://wa.me/59170123456?text=Hola, mi número de reserva es <?php echo $reserva['numero_reserva']; ?>" 
                               target="_blank" class="btn btn-whatsapp">
                               💬 Contactar Administrador
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <div style="background: #e8f5e8; padding: 1.5rem; border-radius: 8px; margin-top: 2rem;">
                    <h4 style="color: #4a7c59; margin-bottom: 1rem;">💡 ¿Necesitas ayuda?</h4>
                    <ul style="color: #666; line-height: 1.8; margin: 0; padding-left: 1.5rem;">
                        <li>Si no encuentras tu número de reserva, revisa tu email o mensajes</li>
                        <li>Para cambios en tu reserva, contacta al administrador</li>
                        <li>Las reservas pendientes se procesan en orden de llegada</li>
                        <li>Tiempo máximo de respuesta: 24 horas</li>
                    </ul>
                </div>

                <div style="text-align: center; margin-top: 2rem;">
                    <a href="reservar.php" class="btn">📋 Nueva Reserva</a>
                    <a href="index.php" class="btn" style="background: #6c757d; margin-left: 1rem;">🏠 Inicio</a>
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