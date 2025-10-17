<?php
include 'conexion.php';

// Verificar que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: reservar.php");
    exit;
}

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

if (!empty($errores)) {
    // Si hay errores, volver al formulario con los errores
    session_start();
    $_SESSION['errores_reserva'] = $errores;
    $_SESSION['datos_formulario'] = $_POST;
    header("Location: reservar.php");
    exit;
}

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
    // Éxito - Redirigir con mensaje de éxito
    session_start();
    $_SESSION['mensaje_exito'] = "¡Reserva creada exitosamente! Tu número de reserva es: <strong>$numero_reserva</strong>";
    $_SESSION['numero_reserva'] = $numero_reserva;
    header("Location: reservar.php?exito=1");
    exit;
} else {
    // Error en la base de datos
    session_start();
    $_SESSION['errores_reserva'] = ["Error al crear la reserva. Por favor, inténtalo de nuevo."];
    $_SESSION['datos_formulario'] = $_POST;
    header("Location: reservar.php");
    exit;
}
?>