<?php
// Funciones auxiliares para el sistema de reservas

// Función para mostrar alertas con estilos
function mostrarAlerta($mensaje, $tipo = 'info') {
    $clases = [
        'success' => 'alert-success',
        'error' => 'alert-error',
        'warning' => 'alert-warning',
        'info' => 'alert-info'
    ];
    
    $clase = isset($clases[$tipo]) ? $clases[$tipo] : $clases['info'];
    
    echo "<div class='alert $clase'>$mensaje</div>";
}

// Función para formatear fechas
function formatearFecha($fecha, $incluir_hora = false) {
    if ($incluir_hora) {
        return date('d/m/Y H:i', strtotime($fecha));
    } else {
        return date('d/m/Y', strtotime($fecha));
    }
}

// Función para formatear hora
function formatearHora($hora) {
    return date('H:i', strtotime($hora));
}

// Función para obtener el nombre de la actividad
function obtenerNombreActividad($tipo_actividad) {
    $actividades = [
        'futbol' => '⚽ Fútbol',
        'voley' => '🏐 Vóley',
        'basquet' => '🏀 Básquetbol',
        'atletismo' => '🏃‍♂️ Atletismo',
        'evento_civico' => '🎭 Evento Cívico',
        'graduacion' => '🎓 Graduación',
        'festival' => '🎪 Festival',
        'otro' => '📝 Otro'
    ];
    
    return isset($actividades[$tipo_actividad]) ? $actividades[$tipo_actividad] : ucfirst($tipo_actividad);
}

// Función para obtener el emoji del estado
function obtenerEstadoReserva($estado) {
    $estados = [
        'pendiente' => '⏳ PENDIENTE',
        'aceptada' => '✅ ACEPTADA',
        'rechazada' => '❌ RECHAZADA'
    ];
    
    return isset($estados[$estado]) ? $estados[$estado] : $estado;
}

// Función para generar opciones de horario
function generarOpcionesHorario($hora_seleccionada = '', $es_hora_fin = false) {
    $inicio = $es_hora_fin ? 7 : 6;
    $fin = $es_hora_fin ? 22 : 21;
    
    $opciones = '<option value="">Seleccionar hora</option>';
    
    for ($i = $inicio; $i <= $fin; $i++) {
        // Hora en punto
        $hora = sprintf("%02d:00", $i);
        $selected = ($hora_seleccionada == $hora) ? 'selected' : '';
        $opciones .= "<option value='$hora' $selected>$hora</option>";
        
        // Media hora (solo hasta las 21:30 para inicio y 21:30 para fin)
        if ($i < $fin) {
            $hora_media = sprintf("%02d:30", $i);
            $selected = ($hora_seleccionada == $hora_media) ? 'selected' : '';
            $opciones .= "<option value='$hora_media' $selected>$hora_media</option>";
        }
    }
    
    return $opciones;
}

// Función para generar opciones de actividades
function generarOpcionesActividad($actividad_seleccionada = '') {
    $actividades = [
        '' => 'Seleccionar actividad',
        'futbol' => 'Fútbol',
        'voley' => 'Vóley',
        'basquet' => 'Básquetbol',
        'atletismo' => 'Atletismo',
        'evento_civico' => 'Evento Cívico',
        'graduacion' => 'Graduación',
        'festival' => 'Festival',
        'otro' => 'Otro'
    ];
    
    $opciones = '';
    foreach ($actividades as $valor => $nombre) {
        $selected = ($actividad_seleccionada == $valor) ? 'selected' : '';
        $opciones .= "<option value='$valor' $selected>$nombre</option>";
    }
    
    return $opciones;
}

// Función para validar email
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Función para validar teléfono boliviano
function validarTelefono($telefono) {
    // Remover espacios y caracteres especiales
    $telefono_limpio = preg_replace('/[^0-9]/', '', $telefono);
    
    // Validar que tenga 8 dígitos (celular boliviano)
    return strlen($telefono_limpio) == 8 && preg_match('/^[67]/', $telefono_limpio);
}

// Función para obtener estadísticas de reservas
function obtenerEstadisticasReservas($conexion) {
    $estadisticas = [];
    
    // Total de reservas
    $sql_total = "SELECT COUNT(*) as total FROM reservas";
    $resultado = mysqli_query($conexion, $sql_total);
    $estadisticas['total'] = mysqli_fetch_assoc($resultado)['total'];
    
    // Reservas por estado
    $estados = ['pendiente', 'aceptada', 'rechazada'];
    foreach ($estados as $estado) {
        $sql = "SELECT COUNT(*) as cantidad FROM reservas WHERE estado = '$estado'";
        $resultado = mysqli_query($conexion, $sql);
        $estadisticas[$estado] = mysqli_fetch_assoc($resultado)['cantidad'];
    }
    
    // Reservas del mes actual
    $mes_actual = date('Y-m');
    $sql_mes = "SELECT COUNT(*) as mes_actual FROM reservas WHERE DATE_FORMAT(fecha_reserva, '%Y-%m') = '$mes_actual'";
    $resultado = mysqli_query($conexion, $sql_mes);
    $estadisticas['mes_actual'] = mysqli_fetch_assoc($resultado)['mes_actual'];
    
    return $estadisticas;
}

// Función para obtener reservas próximas
function obtenerReservasProximas($conexion, $dias = 7) {
    $fecha_limite = date('Y-m-d', strtotime("+$dias days"));
    $fecha_actual = date('Y-m-d');
    
    $sql = "SELECT * FROM reservas 
            WHERE fecha_reserva BETWEEN '$fecha_actual' AND '$fecha_limite' 
            AND estado = 'aceptada'
            ORDER BY fecha_reserva ASC, hora_inicio ASC";
    
    return mysqli_query($conexion, $sql);
}

// Función para crear enlace de WhatsApp
function crearEnlaceWhatsApp($telefono, $mensaje = '') {
    // Limpiar el número de teléfono
    $telefono_limpio = preg_replace('/[^0-9]/', '', $telefono);
    
    // Agregar código de país si no lo tiene
    if (strlen($telefono_limpio) == 8) {
        $telefono_limpio = '591' . $telefono_limpio;
    }
    
    // Codificar mensaje para URL
    $mensaje_codificado = urlencode($mensaje);
    
    return "https://wa.me/$telefono_limpio" . ($mensaje ? "?text=$mensaje_codificado" : "");
}

// Función para verificar si es día hábil
function esDiaHabil($fecha) {
    $dia_semana = date('N', strtotime($fecha)); // 1 = Lunes, 7 = Domingo
    return $dia_semana <= 6; // Lunes a Sábado son días hábiles
}

// Función para obtener el siguiente día hábil
function obtenerSiguienteDiaHabil($fecha = null) {
    if (!$fecha) {
        $fecha = date('Y-m-d');
    }
    
    $fecha = date('Y-m-d', strtotime($fecha . ' +1 day'));
    
    while (!esDiaHabil($fecha)) {
        $fecha = date('Y-m-d', strtotime($fecha . ' +1 day'));
    }
    
    return $fecha;
}

// Función para calcular duración de reserva
function calcularDuracionReserva($hora_inicio, $hora_fin) {
    $inicio = strtotime($hora_inicio);
    $fin = strtotime($hora_fin);
    $diferencia = $fin - $inicio;
    
    $horas = floor($diferencia / 3600);
    $minutos = floor(($diferencia % 3600) / 60);
    
    if ($minutos == 0) {
        return $horas . ($horas == 1 ? ' hora' : ' horas');
    } else {
        return $horas . 'h ' . $minutos . 'min';
    }
}

// Función para log de actividades (opcional)
function registrarActividad($conexion, $accion, $detalles = '') {
    $fecha = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'desconocida';
    
    $sql = "INSERT INTO log_actividades (fecha, accion, detalles, ip) VALUES ('$fecha', '$accion', '$detalles', '$ip')";
    // Comentado porque la tabla log_actividades es opcional
    // mysqli_query($conexion, $sql);
}
?>