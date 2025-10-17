<?php
session_start();

// Destruir variables de sesión del usuario
unset($_SESSION['usuario_logueado']);
unset($_SESSION['usuario_id']);
unset($_SESSION['usuario_nombre']);
unset($_SESSION['usuario_email']);

// Redirigir al inicio
header("Location: index.php");
exit;
?>