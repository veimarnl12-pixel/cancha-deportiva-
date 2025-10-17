<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú de Acceso - Cancha Satélite Norte</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #2c5530 0%, #4a7c59 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .menu-container {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            text-align: center;
            max-width: 600px;
            width: 90%;
        }
        .menu-container h1 {
            color: #2c5530;
            margin-bottom: 2rem;
            font-size: 2.5rem;
        }
        .menu-container p {
            color: #666;
            margin-bottom: 3rem;
            font-size: 1.2rem;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .menu-btn {
            display: block;
            padding: 1.5rem;
            text-decoration: none;
            border-radius: 15px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: transform 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .menu-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        .btn-reserva {
            background: #4a7c59;
            color: white;
        }
        .btn-consulta {
            background: #17a2b8;
            color: white;
        }
        .btn-admin {
            background: #dc3545;
            color: white;
        }
        .btn-registro {
            background: #28a745;
            color: white;
        }
        .btn-usuario {
            background: #6f42c1;
            color: white;
        }
        .btn-inicio {
            background: #6c757d;
            color: white;
        }
        @media (max-width: 768px) {
            .menu-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="menu-container">
        <h1>🏟️ Cancha Satélite Norte</h1>
        <p>Selecciona la opción que necesitas:</p>
        
        <div class="menu-grid">
            <a href="reservar.php" class="menu-btn btn-reserva">
                📋 Hacer Reserva
            </a>
            <a href="consultar.php" class="menu-btn btn-consulta">
                🔍 Consultar Reserva
            </a>
            <a href="login.php" class="menu-btn btn-admin">
                🔐 ADMINISTRADOR
            </a>
            <a href="registro.php" class="menu-btn btn-registro">
                📝 Registro Usuario
            </a>
            <a href="login_usuario.php" class="menu-btn btn-usuario">
                👤 Login Usuario
            </a>
            <a href="index.php" class="menu-btn btn-inicio">
                🏠 Página Principal
            </a>
        </div>
        
        <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; margin-top: 2rem;">
            <p style="margin: 0; color: #666; font-size: 0.9rem;">
                <strong>Administrador:</strong> admin / 123456<br>
                <strong>Usuario demo:</strong> juan@email.com / juan123
            </p>
        </div>
    </div>
</body>
</html>