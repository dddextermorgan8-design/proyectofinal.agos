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

    <title>Dashboard - Huerta</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f4;
        }

        /* BARRA LATERAL */

        .sidebar {
            position: fixed;

            width: 220px;
            height: 100vh;

            background: #ffffff;

            border-right: 1px solid #ddd;

            padding: 20px;
        }

        .sidebar h2 {
            color: #2e7d32;
        }

        .sidebar p {
            color: #777;
        }

        .sidebar a {
            display: block;

            padding: 12px;

            margin-top: 10px;

            text-decoration: none;

            color: #333;

            border-radius: 6px;
        }

        .sidebar a:hover {
            background: #e8f5e9;
        }

        /* CONTENIDO */

        .main {
            margin-left: 260px;

            padding: 30px;
        }

        h1 {
            margin-top: 0;
        }

        /* TARJETAS */

        .cards {
            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 20px;
        }

        .card {
            background: white;

            padding: 20px;

            border-radius: 10px;

            box-shadow: 0 3px 10px #ddd;
        }

        .card h3 {
            margin: 0;

            color: #777;
        }

        .card p {
            font-size: 28px;

            font-weight: bold;

            margin-bottom: 0;

            color: #2e7d32;
        }

        /* GRAFICOS */

        .graficos {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 20px;

            margin-top: 25px;
        }

        .grafico {
            background: white;

            padding: 20px;

            border-radius: 10px;

            box-shadow: 0 3px 10px #ddd;
        }

    </style>

</head>

<body>

    <!-- MENU -->

    <div class="sidebar">

        <h2>🌱 Mi Huerta</h2>

        <p>Panel de control</p>

        <a href="#">Dashboard</a>

        <a href="#">Cultivos</a>

        <a href="#">Riego</a>

        <a href="#">Producción</a>

        <a href="#">Configuración</a>

    </div>


    <!-- DASHBOARD -->

    <div class="main">

        <h1>
            Bienvenido,
            <?php echo htmlspecialchars($nombre); ?> 👋
        </h1>

        <p>Resumen de tu huerta</p>


        <!-- TARJETAS -->

        <div class="cards">

            <div class="card">

                <h3>Temperatura</h3>

                <p>24°C</p>

            </div>


            <div class="card">

                <h3>Humedad</h3>

                <p>68%</p>

            </div>


            <div class="card">

                <h3>Cultivos</h3>

                <p>12</p>

            </div>


            <div class="card">

                <h3>Producción</h3>

                <p>185 kg</p>

            </div>

        </div>


        <!-- GRAFICOS -->

        <div class="graficos">

            <div class="grafico">

                <h3>Producción mensual</h3>

                <canvas id="produccion"></canvas>

            </div>


            <div class="grafico">

                <h3>Estado de cultivos</h3>

                <canvas id="cultivos"></canvas>

            </div>

        </div>

    </div>


    <script>

        /* GRÁFICO DE PRODUCCIÓN */

        new Chart(
            document.getElementById("produccion"),
            {
                type: "line",

                data: {

                    labels: [
                        "Enero",
                        "Febrero",
                        "Marzo",
                        "Abril",
                        "Mayo",
                        "Junio"
                    ],

                    datasets: [{

                        label: "Producción (kg)",

                        data: [
                            80,
                            110,
                            95,
                            140,
                            160,
                            185
                        ],

                        borderWidth: 3
                    }]
                }
            }
        );


        /* GRÁFICO DE CULTIVOS */

        new Chart(
            document.getElementById("cultivos"),
            {
                type: "doughnut",

                data: {

                    labels: [
                        "Tomate",
                        "Lechuga",
                        "Zanahoria",
                        "Otros"
                    ],

                    datasets: [{

                        data: [
                            30,
                            25,
                            20,
                            25
                        ]
                    }]
                }
            }
        );

    </script>

</body>

</html>
