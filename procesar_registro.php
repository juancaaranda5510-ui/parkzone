<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $documento = $_POST['documento'] ?? '';
    $contacto = $_POST['contacto'] ?? '';
    $placa = $_POST['placa'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $hora_entrada = $_POST['hora_entrada'] ?? '';

    // Validación básica
    if ($nombre && $documento && $contacto && $placa && $tipo && $hora_entrada) {
        $db = new Database();
        $conn = $db->conn;

        $stmt = $conn->prepare(
            "INSERT INTO vehiculos (nombre, documento, contacto, placa, tipo, hora_entrada) VALUES (?, ?, ?, ?, ?, ?)"
        );
       $hora_entrada = date('Y-m-d H:i:s'); // Cambia esto

$stmt = $conn->prepare(
    "INSERT INTO vehiculos (nombre, documento, contacto, placa, tipo, hora_entrada) VALUES (?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param("ssssss", $nombre, $documento, $contacto, $placa, $tipo, $hora_entrada);

        if ($stmt->execute()) {
            echo "<h2>Registro exitoso</h2>";
            echo "<p>El vehículo ha sido registrado correctamente.</p>";
        } else {
            echo "<h2>Error</h2>";
            echo "<p>No se pudo registrar el vehículo. Intente nuevamente.</p>";
        }

        $stmt->close();
        $db->close();
    } else {
        echo "<h2>Error</h2>";
        echo "<p>Todos los campos son obligatorios.</p>";
    }
} else {
    echo "<h2>Acceso no permitido</h2>";
}
?>