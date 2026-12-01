
<?php

require_once "conexion.php";

// Verificar que los datos vengan del formulario
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Acceso no permitido.");
}

// Recibir datos
$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$personas = (int)($_POST["personas"] ?? 1);
$interes = trim($_POST["interes"] ?? "");
$comentarios = trim($_POST["comentarios"] ?? "");

// Validar datos obligatorios
if ($nombre === "" || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    die("Error: proporciona un nombre y correo válidos.");
}

if ($personas < 1 || $personas > 5) {
    die("Error: cantidad de personas no válida.");
}

if ($telefono !== "" && !preg_match("/^[0-9]{10}$/", $telefono)) {
    die("Error: el teléfono debe tener 10 dígitos.");
}

// Preparar consulta
$sql = "INSERT INTO registros
(nombre, correo, telefono, personas, interes, comentarios)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error en la consulta: " . $conn->error);
}

// Vincular parámetros
$stmt->bind_param(
    "sssiss",
    $nombre,
    $correo,
    $telefono,
    $personas,
    $interes,
    $comentarios
);

// Ejecutar registro
if ($stmt->execute()) {

    echo "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Inscripción exitosa</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f4f4f4;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                margin: 0;
            }
            .contenedor {
                background: white;
                padding: 35px;
                border-radius: 15px;
                text-align: center;
                max-width: 420px;
                box-shadow: 0 5px 20px #0002;
            }
            h1 { color: #27834b; }
            a {
                display: inline-block;
                margin-top: 15px;
                padding: 12px 20px;
                background: #7b263d;
                color: white;
                text-decoration: none;
                border-radius: 8px;
            }
        </style>
    </head>
    <body>
        <div class='contenedor'>
            <h1>¡Inscripción exitosa!</h1>
            <p>Tu registro para Descubre Toluca fue guardado correctamente.</p>
            <p><strong>Nombre:</strong> " . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') . "</p>
            <p><strong>Personas:</strong> " . $personas . "</p>
            <a href='Descubre_Toluca_mejorada.html'>Regresar a la página</a>
        </div>
    </body>
    </html>
    ";

} else {
    echo "Error al guardar el registro: " . htmlspecialchars($stmt->error);
}

// Cerrar conexión
$stmt->close();
$conn->close();

?>
