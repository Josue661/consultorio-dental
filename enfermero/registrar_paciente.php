<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $ci = $_POST['ci'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $telefono = $_POST['telefono'];

    $sql = "INSERT INTO pacientes (nombre, apellido, ci, fecha_nacimiento, telefono)
            VALUES ('$nombre', '$apellido', '$ci', '$fecha_nacimiento', '$telefono')";
    $conn->query($sql);
    header('Location: dashboard.php');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Paciente</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('../fondo.jpg');
            background-size: cover;
            background-position: center;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .contenedor-form {
            background: rgba(4, 74, 195, 0.85);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
            width: 500px;
            max-width: 90%;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        input[type="text"], input[type="date"] {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            background: rgba(255, 255, 255, 0.9);
        }

        .boton {
            background-color: rgb(32, 213, 186);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 16px;
        }

        .boton:hover {
            background-color: #00a2b8;
        }

        .volver {
            display: inline-block;
            margin-top: 20px;
            color: white;
            text-decoration: none;
            text-align: center;
            width: 100%;
        }

        .volver:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="contenedor-form">
        <h2>Registrar Paciente</h2>
        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="apellido" placeholder="Apellido" required>
            <input type="text" name="ci" placeholder="CI" required>
            <input type="date" name="fecha_nacimiento" required>
            <input type="text" name="telefono" placeholder="Teléfono">
            <button type="submit" class="boton">Guardar</button>
        </form>
        <a href="dashboard.php" class="volver">← Volver al Panel</a>
    </div>
</body>
</html>
