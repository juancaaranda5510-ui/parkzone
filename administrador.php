
<?php
require_once 'conexion.php';

$db = new Database();
$conn = $db->conn;

$tarifa_hora = 3000; // Valor de la hora

// Registrar salida
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['salida_placa'])) {
    $placa = $_POST['salida_placa'];
    $hora_salida = date('Y-m-d H:i:s'); // Cambia esto
    $stmt = $conn->prepare("UPDATE vehiculos SET hora_salida = ? WHERE placa = ? AND hora_salida IS NULL");
    $stmt->bind_param("ss", $hora_salida, $placa);
    $stmt->execute();
    $stmt->close();
    header("Location: recibo.php?placa=" . urlencode($placa));
    exit;
}

// Consultar vehículos dentro del parqueadero
$result = $conn->query("SELECT nombre, documento, contacto, placa, tipo, hora_entrada FROM vehiculos WHERE hora_salida IS NULL");

// Consultar vehículos que ya salieron para calcular ingresos
$ingresos = 0;
$res_salida = $conn->query("SELECT hora_entrada, hora_salida FROM vehiculos WHERE hora_salida IS NOT NULL");
while ($row = $res_salida->fetch_assoc()) {
    $entrada = strtotime($row['hora_entrada']);
    $salida = strtotime($row['hora_salida']);
    if ($entrada && $salida && $salida > $entrada) {
        $horas = ceil(($salida - $entrada) / 3600);
        $ingresos += $horas * $tarifa_hora;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración - ParkZone</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Panel de Administración</h2>
    <p style="text-align:center; font-size:18px; color:#2980b9;">
        <strong>Ingresos totales:</strong> $<?= number_format($ingresos, 0, ',', '.') ?>
    </p>
    <table style="width:100%; background:#fff; border-radius:8px; box-shadow:0 2px 8px rgba(44,62,80,0.1); margin:auto;">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Documento</th>
                <th>Contacto</th>
                <th>Placa</th>
                <th>Tipo</th>
                <th>Hora de entrada</th>
                <th>Debe</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td><?= htmlspecialchars($row['documento']) ?></td>
                <td><?= htmlspecialchars($row['contacto']) ?></td>
                <td><?= htmlspecialchars($row['placa']) ?></td>
                <td><?= htmlspecialchars($row['tipo']) ?></td>
                <td><?= htmlspecialchars($row['hora_entrada']) ?></td>
                <td>
                    <?php
                        $entrada = strtotime($row['hora_entrada']);
                        $ahora = strtotime(date('H:i'));
                        $horas = ceil(($ahora - $entrada) / 3600);
                        $debe = $horas * $tarifa_hora;
                        echo "$" . number_format($debe, 0, ',', '.');
                    ?>
                </td>
                <td>
                    <form method="POST" style="margin:0; display:inline;">
                        <input type="hidden" name="salida_placa" value="<?= htmlspecialchars($row['placa']) ?>">
                        <button type="submit">Registrar salida</button>
                    </form>
                    <a href="recibo.php?placa=<?= urlencode($row['placa']) ?>" target="_blank" style="margin-left:8px;">Ver recibo</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>

<?php
$db->close();
?>