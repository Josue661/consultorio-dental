<?php
include '../conexion.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $paciente_id = $_POST['paciente_id'];
    $fecha_hora = $_POST['fecha_hora'];
    $motivo = $_POST['motivo'];
    $usuario_id = $_SESSION['usuario_id'];

    $sql = "INSERT INTO citas (paciente_id, fecha_hora, motivo, usuario_id)
            VALUES ('$paciente_id', '$fecha_hora', '$motivo', '$usuario_id')";
    $conn->query($sql);
    header('Location: dashboard.php');
}

$pacientes = $conn->query("SELECT * FROM pacientes");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agendar Cita</title>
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

        select, input[type="datetime-local"], input[type="text"] {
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
        <h2>Agendar Cita</h2>
        <form method="POST">
            <select name="paciente_id" required>
                <?php while ($p = $pacientes->fetch_assoc()): ?>
                    <option value="<?php echo $p['id']; ?>">
                        <?php echo $p['nombre'] . ' ' . $p['apellido']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <input type="datetime-local" name="fecha_hora" required>
            <input type="text" name="motivo" placeholder="Motivo de la cita" required>
            <button type="submit" class="boton">Agendar</button>
        </form>
        <a href="dashboard.php" class="volver">← Volver al Panel</a>
    </div>
</body>
</html>
