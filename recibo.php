
<?php
require_once 'conexion.php';

if (!isset($_GET['placa'])) {
    echo "Placa no especificada.";
    exit;
}

$placa = $_GET['placa'];
$db = new Database();
$conn = $db->conn;

// Obtener datos del vehículo
$stmt = $conn->prepare("SELECT nombre, documento, contacto, placa, tipo, hora_entrada, hora_salida FROM vehiculos WHERE placa = ? ORDER BY id DESC LIMIT 1");
$stmt->bind_param("s", $placa);
$stmt->execute();
$result = $stmt->get_result();
$vehiculo = $result->fetch_assoc();

$tarifa_hora = 3000;
$debe = 0;
$horas = 0;

if ($vehiculo && $vehiculo['hora_salida']) {
    $entrada = strtotime($vehiculo['hora_entrada']);
    $salida = strtotime($vehiculo['hora_salida']);
    $horas = ceil(($salida - $entrada) / 3600);
    $debe = $horas * $tarifa_hora;
}

$stmt->close();
$db->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo de salida - ParkZone</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>
<body>
    <h2>Recibo de salida</h2>
    <?php if ($vehiculo && $vehiculo['hora_salida']): ?>
    <div id="recibo" style="max-width:400px;margin:auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 2px 8px rgba(44,62,80,0.1);">
        <p><strong>Nombre:</strong> <?= htmlspecialchars($vehiculo['nombre']) ?></p>
        <p><strong>Documento:</strong> <?= htmlspecialchars($vehiculo['documento']) ?></p>
        <p><strong>Contacto:</strong> <?= htmlspecialchars($vehiculo['contacto']) ?></p>
        <p><strong>Placa:</strong> <?= htmlspecialchars($vehiculo['placa']) ?></p>
        <p><strong>Tipo de vehículo:</strong> <?= htmlspecialchars($vehiculo['tipo']) ?></p>
        <p><strong>Hora de entrada:</strong> <?= htmlspecialchars($vehiculo['hora_entrada']) ?></p>
        <p><strong>Hora de salida:</strong> <?= htmlspecialchars($vehiculo['hora_salida']) ?></p>
        <p><strong>Horas cobradas:</strong> <?= $horas ?></p>
        <p><strong>Total a pagar:</strong> $<?= number_format($debe, 0, ',', '.') ?></p>
    </div>
    <div style="text-align:center;margin-top:20px;">
        <button onclick="descargarPDF()">Descargar PDF</button>
    </div>
    <script>
        function descargarPDF() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            let recibo = document.getElementById('recibo').innerText;
            doc.text(recibo, 10, 10);
            doc.save('recibo_<?= htmlspecialchars($vehiculo['placa']) ?>.pdf');
        }
    </script>
    <?php else: ?>
        <p style="text-align:center;">No se encontró información de salida para esta placa.</p>
    <?php endif; ?>
</body>
</html>