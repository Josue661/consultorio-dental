<?php
session_start();
include('conexion.php');

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validar si los campos existen y no están vacíos
    $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
    $clave = isset($_POST['clave']) ? trim($_POST['clave']) : '';

    if ($usuario === '' || $clave === '') {
        // Si no están completos los campos, no hacer nada por ahora
    } else {
        // CORRECCIÓN: Se cambiaron las variables inexistentes ($user y $password) por $usuario y $clave
        $sql = "SELECT * FROM usuarios WHERE username = '$usuario' AND password = '$clave'";
        $conn = $conexion; // Asignamos el valor de tu archivo conexion.php
        $result = $conn->query($sql); 

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            
            // CORRECCIÓN: Ajuste de nombres de columnas según la estructura real de tu base de datos
            $_SESSION['usuario'] = $row['username'];
            $_SESSION['rol'] = $row['rol'];
            $_SESSION['usuario_id'] = $row['id_usuario']; // Cambiado de 'id' a 'id_usuario'

            if ($row['rol'] == 'doctor') {
                header('Location: doctor/dashboard.php');
                exit();
            } elseif ($row['rol'] == 'enfermero') {
                header('Location: enfermero/dashboard2.php');
                exit();
            }
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('fondo.jpg'); /* Cambia por tu imagen */
            background-size: cover;
            background-position: center;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background: rgba(4, 74, 195, 0.85);
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
            text-align: center;
            color: white;
            width: 100%;
            max-width: 400px;
        }

        h2 {
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 15px;
            margin: 10px 0;
            border: none;
            border-radius: 10px;
            font-size: 16px;
        }

        input[type="submit"] {
            padding: 18px 40px;
            font-size: 18px;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            background-color: rgb(32, 213, 186); /* Celeste */
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        input[type="submit"]:focus {
            background-color: white;
            color: black;
            outline: none;
        }

        input[type="submit"]:hover {
            background-color: #00a2b8;
        }

        .error-message {
            color: red;
            font-size: 16px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Iniciar sesión</h2>
        <form method="POST" action="login.php">
            <label>Usuario:</label><br>
            <input type="text" name="usuario" required><br>
            <label>Contraseña:</label><br>
            <input type="password" name="clave" required><br><br>
            <input type="submit" value="Ingresar">
        </form>

        <?php if ($error): ?>
            <div class="error-message"><?= $error ?></div>
        <?php endif; ?>
    </div>
</body>
</html>