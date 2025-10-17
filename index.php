<?php
include 'conexion.php';

// Obtener testimonios aprobados
$sql_testimonios = "SELECT t.calificacion, t.mensaje, u.nombre 
                   FROM testimonios t 
                   JOIN usuarios u ON t.usuario_id = u.id 
                   WHERE t.aprobado = 1 
                   ORDER BY t.fecha DESC 
                   LIMIT 3";
$resultado = mysqli_query($conexion, "SELECT * FROM testimonios ORDER BY fecha DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancha Deportiva Satélite Norte - Warnes</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1>🏟️ Cancha Deportiva Satélite Norte</h1>
            <p>Tu espacio ideal para actividades deportivas y cívicas en Warnes, Santa Cruz</p>
        </div>
    </header>

    <!-- Barra de Navegación con Botones de Acceso -->
    <div style="background: rgba(44, 85, 48, 0.9); padding: 15px 0; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div class="container">
            <a href="reservar.php" class="btn" style="background: #4a7c59; color: white; margin: 0 8px; font-size: 1rem;">📋 Hacer Reserva</a>
            <a href="consultar.php" class="btn" style="background: #17a2b8; color: white; margin: 0 8px; font-size: 1rem;">🔍 Consultar Reserva</a>
            <a href="login.php" class="btn" style="background: #dc3545; color: white; margin: 0 8px; font-size: 1rem; font-weight: bold;">🔐 ADMINISTRADOR</a>
            <a href="registro.php" class="btn" style="background: #28a745; color: white; margin: 0 8px; font-size: 1rem;">📝 Registro</a>
            <a href="login_usuario.php" class="btn" style="background: #6f42c1; color: white; margin: 0 8px; font-size: 1rem;">👤 Login Usuario</a>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h2>¡Reserva tu cancha ahora!</h2>
            <p>Instalaciones de primera calidad para tus eventos deportivos y actividades cívicas</p>
            <a href="reservar.php" class="btn">Hacer Reserva</a>
            <a href="https://wa.me/59170123456" target="_blank" class="btn btn-whatsapp">📱 WhatsApp</a>
            
           
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">¿Por qué elegir nuestra cancha?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <h3>🏃‍♂️ Versatilidad</h3>
                    <p>Perfecta para fútbol, vóley, básquet y eventos cívicos. Una sola cancha, múltiples posibilidades.</p>
                </div>
                <div class="feature-card">
                    <h3>📍 Excelente Ubicación</h3>
                    <p>Ubicada en Satélite Norte, Warnes. Fácil acceso y amplio estacionamiento.</p>
                </div>
                <div class="feature-card">
                    <h3>⚡ Reserva Rápida</h3>
                    <p>Sin registros complicados. Reserva en minutos y recibe tu número de confirmación.</p>
                </div>
                <div class="feature-card">
                    <h3>💬 Contacto Directo</h3>
                    <p>Comunícate directamente con el administrador vía WhatsApp para coordinar pagos.</p>
                </div>
                <div class="feature-card">
                    <h3>🏆 Instalaciones de Calidad</h3>
                    <p>Cancha bien mantenida con gradería, iluminación y todas las comodidades necesarias.</p>
                </div>
                <div class="feature-card">
                    <h3>📋 Gestión Transparente</h3>
                    <p>Consulta el estado de tu reserva en cualquier momento con tu número de reserva.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Servicios -->
    <section class="section" style="background: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">Nuestros Servicios</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <h3>⚽ Actividades Deportivas</h3>
                    <p>Fútbol, vóley, básquet, atletismo y más. Horarios flexibles de 6:00 AM a 10:00 PM.</p>
                </div>
               
                <div class="feature-card">
                    <h3>💰 Precios Accesibles</h3>
                    <p>Tarifas competitivas para estudiantes, clubes deportivos y organizaciones.</p>
                </div>
            </div>
        </div>
    </section>
<!-- Sección de Testimonios -->
<section class="testimonios" style="padding:40px; background:#f9f9f9;">
    <h2 style="text-align:center; margin-bottom:20px;">Lo que dicen nuestros usuarios</h2>
<?php
$conexion = new mysqli("localhost", "root", "", "cancha_deportiva");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$query_testimonios = "SELECT nombre, mensaje, fecha FROM testimonios ORDER BY fecha DESC LIMIT 5";
$result = $conexion->query($query_testimonios);

if ($result->num_rows > 0) {
    echo "<div style='margin:20px;'>";
    echo "<h2 style='text-align:center; font-family:Arial; color:#333;'>Últimos Testimonios</h2>";
    while ($row = $result->fetch_assoc()) {
        echo "<div style='border:1px solid #ccc; padding:15px; margin:10px; border-radius:8px; background:#f9f9f9;'>";
        echo "<h4 style='margin:0; color:#2a7;'>".htmlspecialchars($row['nombre'])."</h4>";
        echo "<p style='font-size:14px; color:#666; margin:10px 0;'>".htmlspecialchars($row['mensaje'])."</p>";
        echo "<small style='color:#999;'>Publicado el: ".htmlspecialchars($row['fecha'])."</small>";
        echo "</div>";
    }
    echo "</div>";
} else {
    echo "<p style='text-align:center; color:#999;'>Aún no hay testimonios.</p>";
}
?>
 <?php

?>

    <?php
    // Consulta a la tabla testimonios
    $query_testimonios = "SELECT nombre, mensaje, fecha FROM testimonios ORDER BY fecha DESC LIMIT 5";
    $resultado_testimonios = mysqli_query($conexion, $query_testimonios);

    if (!$resultado_testimonios) {
        // Si hay error en la consulta lo mostramos
        echo "<p style='color:red; text-align:center;'>Error en la consulta de testimonios: " . mysqli_error($conexion) . "</p>";
    } else {
        if (mysqli_num_rows($resultado_testimonios) > 0) {
            // Mostrar cada testimonio
            echo "<div style='display:flex; flex-wrap:wrap; justify-content:center; gap:20px;'>";
            while ($row = mysqli_fetch_assoc($resultado_testimonios)) {
                echo "
                <div style='background:white; border:1px solid #ddd; padding:20px; border-radius:10px; width:280px; box-shadow:0 2px 5px rgba(0,0,0,0.1);'>
                    <h3 style='margin:0; font-size:18px; color:#333;'>" . htmlspecialchars($row['nombre']) . "</h3>
                    <p style='font-size:14px; color:#666; margin:10px 0;'>" . htmlspecialchars($row['mensaje']) . "</p>
                    <small style='color:#999;'>Publicado el " . date("d/m/Y", strtotime($row['fecha'])) . "</small>
                </div>
                ";
            }
            echo "</div>";
        } else {
            // Si no hay testimonios
            echo "<p style='text-align:center; color:#555;'>Aún no hay testimonios disponibles.</p>";
        }
    }
    ?>
</section>

    <!-- Testimonios -->
    <?php if(mysqli_num_rows($resultado_testimonios) > 0): ?>
    <section class="section testimonios">
        <div class="container">
            <h2 class="section-title">Lo que dicen nuestros usuarios</h2>
            <?php while($testimonio = mysqli_fetch_assoc($resultado_testimonios)): ?>
            <div class="testimonio-card">
                <div class="estrellas">
                    <?php 
                    for($i = 1; $i <= 5; $i++) {
                        echo ($i <= $testimonio['calificacion']) ? '⭐' : '☆';
                    }
                    ?>
                </div>
                <p>"<?php echo htmlspecialchars($testimonio['comentario']); ?>"</p>
                <div class="testimonio-autor">- <?php echo htmlspecialchars($testimonio['nombre']); ?></div>
            </div>
            <?php endwhile; ?>
            
            <div style="text-align: center; margin-top: 2rem; padding: 2rem; background: rgba(74, 124, 89, 0.1); border-radius: 10px;">
                <h3 style="color: #4a7c59; margin-bottom: 1rem;">¿Ya usaste nuestra cancha?</h3>
                <p style="margin-bottom: 1.5rem; color: #666;">¡Comparte tu experiencia y ayuda a otros usuarios!</p>
                <a href="registro.php" class="btn" style="background: #4a7c59; margin-right: 1rem;">📝 Crear Cuenta para Testimonios</a>
                <a href="login_usuario.php" class="btn" style="background: #17a2b8;">👤 Iniciar Sesión</a>
            </div>
        </div>
    </section>
    <?php else: ?>
    <section class="section testimonios">
        <div class="container">
            <h2 class="section-title">¡Sé el primero en dejar tu testimonio!</h2>
            <div style="text-align: center; padding: 3rem; background: rgba(74, 124, 89, 0.1); border-radius: 10px;">
                <h3 style="color: #4a7c59; margin-bottom: 1rem;">¿Ya usaste nuestra cancha?</h3>
                <p style="margin-bottom: 2rem; color: #666; font-size: 1.1rem;">Comparte tu experiencia y sé el primero en dejar una reseña</p>
                <a href="registro.php" class="btn" style="background: #4a7c59; margin-right: 1rem;">📝 Crear Cuenta</a>
                <a href="login_usuario.php" class="btn" style="background: #17a2b8;">👤 Iniciar Sesión</a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Ubicación -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Nuestra Ubicación</h2>
            <div class="ubicacion-info">
                <div>
                    <h3>📍 Dirección</h3>
                    <p><strong>Satélite Norte</strong><br>
                    Municipio de Warnes<br>
                    Departamento Santa Cruz<br>
                    Bolivia</p>
                    
                    <h3 style="margin-top: 2rem;">📞 Contacto</h3>
                    <p><strong>WhatsApp:</strong> +591 62276397<br>
                    <strong>Email:</strong> canchasatelite@gmail.com</p>
                    
                    <h3 style="margin-top: 2rem;">🕒 Horarios</h3>
                    <p><strong>Lunes a Domingo:</strong> 6:00 AM - 10:00 PM<br>
                    <strong>Reservas:</strong> 24/7 online</p>
                    
                    <h3 style="margin-top: 2rem;">🔐 Administración</h3>
                    <p><a href="login.php" style="color: #dc3545; font-weight: bold; text-decoration: none;">Panel de Administrador</a></p>
                </div>
                <div class="mapa">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3797.5234567890123!2d-63.1667!3d-17.5167!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTfCsDMxJzAwLjEiUyA2M8KwMTAnMDAuMSJX!5e0!3m2!1ses!2sbo!4v1234567890"
                        width="100%" 
                        height="300" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section" style="background: #4a7c59; color: white; text-align: center;">
        <div class="container">
            <h2>¿Listo para reservar?</h2>
            <p style="font-size: 1.2rem; margin: 1rem 0 2rem;">¡No esperes más! Reserva tu horario ideal ahora mismo.</p>
            <a href="reservar.php" class="btn" style="background: white; color: #4a7c59; margin-right: 1rem;">Reservar Ahora</a>
            <a href="consultar.php" class="btn" style="background: transparent; border: 2px solid white;">Consultar Reserva</a>
            
            
    </section>

   

    <!-- Botón Flotante de Administrador -->
    <div style="position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
        <a href="login.php" style="background: #dc3545; color: white; padding: 15px 20px; border-radius: 50px; text-decoration: none; font-weight: bold; box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4); font-size: 1rem;">
            🔐 ADMIN
        </a>
    </div>
</body>
</html>
<!-- Formulario para dejar un testimonio -->
<section class="section testimonios">
    <div class="container">
        <h2 class="section-title">Deja tu Testimonio</h2>
        <form action="guardar_testimonio.php" method="POST" style="max-width: 500px; margin: auto;">
            
            <div style="margin-bottom: 15px;">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required class="form-control">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="email">Correo:</label>
                <input type="email" id="email" name="email" required class="form-control">
            </div>

            <div style="margin-bottom: 15px;">
                <label for="calificacion">Calificación:</label>
                <select id="calificacion" name="calificacion" required class="form-control">
                    <option value="5">⭐⭐⭐⭐⭐</option>
                    <option value="4">⭐⭐⭐⭐</option>
                    <option value="3">⭐⭐⭐</option>
                    <option value="2">⭐⭐</option>
                    <option value="1">⭐</option>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="mensaje">mensaje:</label>
                <textarea id="mensaje" name="mensaje" rows="4" required class="form-control"></textarea>
            </div>

            <button type="submit" class="btn" style="background: #4a7c59; color: white;">Enviar Testimonio</button>
        </form>
    </div>
     <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Cancha Deportiva Satélite Norte - Warnes, Santa Cruz, Bolivia</p>
            <p>Desarrollado por Veimar N.L y Jade C.C</p>
            <p style="margin-top: 1rem; font-size: 0.9rem;">
                
        </div>
    </footer>
</section>
</body>
</html>

<?php

$conexion->close();
?>