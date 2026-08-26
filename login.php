<?php

session_start();

include "coneccion.php";

$email = $_POST["email"];
$password = $_POST["password"];

$sql = "SELECT * FROM user WHERE email = ? AND password = ?";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error en la consulta: " . $conexion->error);
}

$stmt->bind_param("ss", $email, $password);

$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {

    $usuario = $resultado->fetch_assoc();

    $_SESSION["nombre"] = $usuario["name"];

    // Página intermedia
    header("Location: inicio.php");
    exit();

} else {

    echo "Correo o contraseña incorrectos";
}

$stmt->close();
$conexion->close();

?>
