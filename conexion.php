<?php
// Configuración de la base de datos
$servidor = "localhost";
$usuario_bd = "root";
$password_bd = "";
$nombre_bd = "cancha_deportiva";

// Crear conexión
$conexion = mysqli_connect($servidor, $usuario_bd, $password_bd, $nombre_bd);

// Verificar conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Configurar charset UTF-8
mysqli_set_charset($conexion, "utf8");

// Función para generar número de reserva único
function generarNumeroReserva() {
    return 'R' . date('Y') . rand(1000, 9999);
}

// Función para validar fecha (no permitir fechas pasadas)
function validarFecha($fecha) {
    $hoy = date('Y-m-d');
    return $fecha >= $hoy;
}

// Función para verificar disponibilidad de horario
function verificarDisponibilidad($conexion, $fecha, $hora_inicio, $hora_fin) {
    $sql = "SELECT id FROM reservas 
            WHERE fecha_reserva = '$fecha' 
            AND estado != 'rechazada'
            AND (
                (hora_inicio <= '$hora_inicio' AND hora_fin > '$hora_inicio') OR
                (hora_inicio < '$hora_fin' AND hora_fin >= '$hora_fin') OR
                (hora_inicio >= '$hora_inicio' AND hora_fin <= '$hora_fin')
            )";
    
    $resultado = mysqli_query($conexion, $sql);
    return mysqli_num_rows($resultado) == 0;
}

// Función para limpiar datos de entrada
function limpiarDatos($datos) {
    $datos = trim($datos);
    $datos = stripslashes($datos);
    $datos = htmlspecialchars($datos);
    return $datos;
}
?>