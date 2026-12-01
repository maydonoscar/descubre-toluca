<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$basedatos = "descubre_toluca";
$conn = new mysqli(
    $servidor,
    $usuario,
    $password,
    $basedatos
);
if ($conn->connect_error) {
    die("Error al conectar con MySQL: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

if (basename($_SERVER["PHP_SELF"]) == "conexion.php") {
    echo "<h2>¡Conexión exitosa!</h2>";
    echo "<p>Base de datos: descubre_toluca</p>";
}

?>
