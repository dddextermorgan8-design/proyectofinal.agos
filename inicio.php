<?php

session_start();

if (!isset($_SESSION["nombre"])) {
    header("Location: index.html");
    exit();
}

$nombre = $_SESSION["nombre"];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Inicio</title>

    <style>

        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f4;

            display: flex;
            justify-content: center;
            align-items: center;

            height: 100vh;
        }

        .contenedor {
            background: white;

            width: 500px;

            padding: 40px;

            text-align: center;

            border-radius: 12px;

            box-shadow: 0 5px 20px #ddd;
        }

        h1 {
            color: #2e7d32;
        }

        p {
            color: #666;
        }

        .boton {
            display: inline-block;

            margin-top: 20px;

            padding: 14px 30px;

            background: #2e7d32;

            color: white;

            text-decoration: none;

            border-radius: 6px;
        }

        .boton:hover {
            background: #1b5e20;
        }

    </style>

</head>

<body>

    <div class="contenedor">

        <h1>🌱 Mi Huerta</h1>

        <h2>
            Bienvenido,
            <?php echo htmlspecialchars($nombre); ?>
        </h2>

        <p>
            Has iniciado sesión correctamente.
        </p>

        <p>
            Desde aquí podés ingresar al panel de control.
        </p>

        <a href="dashboard.php" class="boton">
            Ir a Dashboard
        </a>

    </div>

</body>

</html>
