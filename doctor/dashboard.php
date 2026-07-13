<?php
session_start();

// Validar si el usuario inició sesión y tiene rol de doctor
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'doctor') {
    session_unset();
    session_destroy();
    header('Location: ../login.php?error=acceso_denegado');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Doctor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('../fondo.jpg'); /* Asegúrate de tener esta imagen */
            background-size: cover;
            background-position: center;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .dashboard {
            background: rgba(4, 74, 195, 0.85);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
            color: white;
            text-align: center;
        }

        h2 {
            font-size: 28px;
            margin-bottom: 30px;
            font-weight: bold;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            margin: 15px 0;
        }

        a {
            display: inline-block;
            padding: 15px 30px;
            background-color: rgb(32, 213, 186); /* Celeste */
            color: white;
            font-weight: bold;
            text-decoration: none;
            border-radius: 10px;
            transition: background 0.3s;
        }

        a:hover {
            background-color: #00a2b8;
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <h2>Bienvenido doctor <?php echo $_SESSION['usuario']; ?></h2>
        <ul>
    <li><a href="registrar_paciente.php">Registrar Paciente</a></li>
    <li><a href="agendar_cita.php">Agendar Cita</a></li>
    <li><a href="lista_citas.php">Lista de Citas</a></li>
    <li><a href="facturacion.php">Cobro de Servicios</a></li> 
    <li><a href="../logout.php">Cerrar sesión</a></li>
</ul>

    </div>
</body>
</html>
