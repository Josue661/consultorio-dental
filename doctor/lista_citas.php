<?php
include '../conexion.php';

// CORRECCIÓN: Adaptamos la consulta a los nombres reales de las columnas usando alias (AS)
$sql = "SELECT c.id, 
               p.nombre, 
               p.apellido_paterno AS apellido, 
               CONCAT(c.fecha_cita, ' ', c.hora_cita) AS fecha_hora, 
               c.motivo, 
               c.estado
        FROM citas c
        JOIN pacientes p ON c.id_paciente = p.id_paciente
        ORDER BY c.fecha_cita DESC, c.hora_cita DESC";

$citas = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Citas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('../fondo.jpg');
            background-size: cover;
            background-position: center;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .contenedor-tabla {
            background: rgba(4, 74, 195, 0.85);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
            width: 90%;
            max-width: 900px;
            overflow-x: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: rgba(255, 255, 255, 0.95);
            color: #333;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ccc;
        }

        th {
            background-color: rgb(32, 213, 186);
            color: white;
        }

        tr:hover {
            background-color: #f0f8ff;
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
    <div class="contenedor-tabla">
        <h2>Lista de Citas</h2>
        <table>
            <tr>
                <th>Paciente</th>
                <th>Fecha y Hora</th>
                <th>Motivo</th>
                <th>Estado</th>
            </tr>
            <?php while ($c = $citas->fetch_assoc()): ?>
            <tr>
                <td><?php echo $c['nombre'] . ' ' . $c['apellido']; ?></td>
                <td><?php echo $c['fecha_hora']; ?></td>
                <td><?php echo $c['motivo']; ?></td>
                <td><?php echo $c['estado']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <a href="dashboard.php" class="volver">← Volver al Panel</a>
    </div>
</body>
</html>