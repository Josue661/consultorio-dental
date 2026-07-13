<?php
session_start();
include('../conexion.php'); // Asegura que la ruta sea correcta según tu carpeta (doctor o enfermero)

$mensaje = '';
$tipo_alerta = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Recolectamos los datos del formulario PHP
    $id_paciente = isset($_POST['id_paciente']) ? intval($_POST['id_paciente']) : 0;
    $id_usuario_medico = isset($_POST['id_usuario_medico']) ? intval($_POST['id_usuario_medico']) : 0;
    $fecha_cita = isset($_POST['fecha_cita']) ? trim($_POST['fecha_cita']) : '';
    $hora_cita = isset($_POST['hora_cita']) ? trim($_POST['hora_cita']) : '';
    $motivo = isset($_POST['motivo']) ? trim($_POST['motivo']) : '';

    $datos_cita = [
        'id_paciente'       => $id_paciente,
        'id_usuario_medico' => $id_usuario_medico,
        'fecha_cita'        => $fecha_cita,
        'hora_cita'         => $hora_cita,
        'motivo'            => $motivo
    ];

    // 2. Nos conectamos al Microservicio de Node.js usando cURL de PHP
    $url = 'http://127.0.0.1:3000/api/citas/agendar';
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos_cita));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']); 
    
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5); // Máximo 5 segundos para conectar
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    // Ejecutamos la petición al microservicio
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    // 3. Procesamos la respuesta que nos da Node.js + Redis
    if ($response) {
        $resultado = json_decode($response, true);
        
        if ($http_code === 201 && $resultado['status'] === 'success') {
            // Éxito: Redis bloqueó la concurrencia y Node guardó en MySQL
            $mensaje = "¡Éxito! " . $resultado['message'];
            $tipo_alerta = "success";
            
            // 🚀 ENVIAR MENSAJE DE WHATSAPP AL PACIENTE
            // Buscamos el teléfono, nombre y apellido del paciente en MySQL
            $stmt = $conexion->prepare("SELECT nombre, apellido_paterno, telefono FROM pacientes WHERE id_paciente = ?");
            $stmt->bind_param("i", $id_paciente);
            $stmt->execute();
            $res_paciente = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($res_paciente && !empty($res_paciente['telefono'])) {
                $nombre_completo = $res_paciente['nombre'] . ' ' . $res_paciente['apellido_paterno'];
                
                // Formateamos la fecha a algo más legible (ej: 09/07/2026)
                $fecha_formateada = date("d/m/Y", strtotime($fecha_cita));
                // Cortamos la hora para quitar los segundos sobrantes (ej: 14:30)
                $hora_formateada = date("H:i", strtotime($hora_cita));

                // Asegúrate de que el número tenga el código de país en la BD (ej: 591 para Bolivia)
                $telefono_paciente = preg_replace('/[^0-9]/', '', $res_paciente['telefono']); 

                // Redactamos el mensaje de texto estructurado
                $texto_whatsapp = "🦷 *Consultorio Dental*\n\n";
                $texto_whatsapp .= "Hola *{$nombre_completo}*, le confirmamos que su cita médica ha sido agendada con éxito.\n\n";
                $texto_whatsapp .= "📅 *Fecha:* {$fecha_formateada}\n";
                $texto_whatsapp .= "⏰ *Hora:* {$hora_formateada} hrs.\n";
                $texto_whatsapp .= "💬 *Motivo:* {$motivo}\n\n";
                $texto_whatsapp .= "Por favor, llegue 10 minutos antes. ¡Le esperamos!";

                // 🌐 CONFIGURACIÓN DE LA API DE ULTRAMSG
                // Reemplaza con tus datos reales de la consola de ultramsg
                $instance_id = 'instance184222'; // Tu ID de instancia
                $api_token = 'xavn3t7gqou57og1'; // Tu Token de API
                
                $url_ultramsg = "https://api.ultramsg.com/{$instance_id}/messages/chat";
                
                $params_whatsapp = [
                    'token' => $api_token,
                    'to' => $telefono_paciente,
                    'body' => $texto_whatsapp
                ];

                // Petición cURL asíncrona rápida para enviar el WhatsApp
                $ch_wp = curl_init($url_ultramsg);
                curl_setopt($ch_wp, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch_wp, CURLOPT_POST, true);
                curl_setopt($ch_wp, CURLOPT_POSTFIELDS, http_build_query($params_whatsapp));
                curl_setopt($ch_wp, CURLOPT_CONNECTTIMEOUT, 3);
                curl_setopt($ch_wp, CURLOPT_TIMEOUT, 3);
                curl_exec($ch_wp);
                curl_close($ch_wp);
            }

            // Redireccionamos a la lista después de 2 segundos
            header("refresh:2; url=lista_citas.php");
        } else {
            // Error controlado: Redis detectó colisión de horarios o ya estaba ocupado
            $mensaje = "Atención: " . ($resultado['message'] ?? 'Error al agendar.');
            $tipo_alerta = "error";
        }
    } else {
        $mensaje = "Error crítico: El microservicio de agenda (Node.js) no está encendido.";
        $tipo_alerta = "error";
    }
}

// Consultas para llenar los select de tu formulario usando la conexión de MySQL
$pacientes = $conexion->query("SELECT id_paciente, nombre, apellido_paterno FROM pacientes");
$medicos = $conexion->query("SELECT id_usuario, nombre_completo FROM usuarios WHERE rol = 'doctor'");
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
        .form-container {
            background: rgba(4, 74, 195, 0.85);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 500px;
        }
        h2 { text-align: center; margin-bottom: 20px; }
        select, input[type="date"], input[type="time"], textarea {
            width: 100%; padding: 10px; margin: 8px 0; border-radius: 5px; border: none; box-sizing: border-box;
        }
        input[type="submit"] {
            width: 100%; padding: 12px; background-color: rgb(32, 213, 186); color: white;
            border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 15px;
        }
        input[type="submit"]:hover { background-color: #00a2b8; }
        .alerta {
            padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; font-weight: bold;
        }
        .success { background-color: #2ecc71; color: white; }
        .error { background-color: #e74c3c; color: white; }
        .volver { display: block; text-align: center; margin-top: 15px; color: white; text-decoration: none; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Agendar Nueva Cita</h2>

    <!-- Mostramos mensajes devueltos por el Microservicio si existen -->
    <?php if ($mensaje): ?>
        <div class="alerta <?= $tipo_alerta ?>"><?= $mensaje ?></div>
    <?php endif; ?>

    <form method="POST" action="agendar_cita.php">
        <label>Seleccionar Paciente:</label>
        <select name="id_paciente" required>
            <option value="">-- Seleccione --</option>
            <?php while($p = $pacientes->fetch_assoc()): ?>
                <option value="<?= $p['id_paciente'] ?>"><?= $p['nombre'] . ' ' . $p['apellido_paterno'] ?></option>
            <?php endwhile; ?> 
        </select>

        <label>Seleccionar Médico:</label>
        <select name="id_usuario_medico" required>
            <option value="">-- Seleccione --</option>
            <?php while($m = $medicos->fetch_assoc()): ?>
                <option value="<?= $m['id_usuario'] ?>"><?= $m['nombre_completo'] ?></option>
            <?php endwhile; ?> 
        </select>

        <label>Fecha de la Cita:</label>
        <input type="date" name="fecha_cita" required>

        <label>Hora de la Cita:</label>
        <input type="time" name="hora_cita" required>

        <label>Motivo de la Consulta:</label>
        <textarea name="motivo" rows="3" required></textarea>

        <input type="submit" value="Confirmar y Reservar Horario">
    </form>
    
    <a href="dashboard.php" class="volver">← Cancelar y Volver</a>
</div>

</body>
</html>