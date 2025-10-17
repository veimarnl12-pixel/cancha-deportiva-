<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $calificacion = (int) $_POST['calificacion'];
    $mensaje = mysqli_real_escape_string($conexion, $_POST['mensaje']);

    $sql = "INSERT INTO testimonios (nombre, email, mensaje, calificacion, fecha) 
            VALUES ('$nombre', '$email', '$mensaje', '$calificacion', NOW())";

    if (mysqli_query($conexion, $sql)) {
        header("Location: index.php?exito=1"); // Redirige al inicio con mensaje de éxito
        exit;
    } else {
        echo "Error al guardar el testimonio: " . mysqli_error($conexion);
    }
}
?>
3. (Opcional) Mensaje de éxito en index.php
Arriba del formulario, puedes mostrar un aviso cuando alguien guarde su testimonio:

php
Copiar código
<?php if (isset($_GET['exito'])): ?>
    <div style="background: #d4edda; padding: 15px; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px; margin-bottom: 20px;">
        ✅ ¡Gracias por tu testimonio! Se ha guardado correctamente.
    </div>
<?php endif; ?>