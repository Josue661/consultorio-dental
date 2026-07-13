<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido al Consultorio</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('fondo.jpg'); 
            background-size: cover;
            background-position: center;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: rgba(4, 74, 195, 0.85);
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(197, 24, 24, 0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 40px;
            font-size: 28px;
            color: white;
            font-weight: bold;
        }

        .btn {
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

        .btn:focus {
            background-color: white;
            color: black;
            outline: none;
        }

        .btn:hover {
            background-color: #00a2b8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Bienvenido al Consultorio Dental</h2>
        <form action="login.php" method="post">
            <button type="submit" class="btn">INGRESAR</button>
        </form>
    </div>
</body>
</html>
