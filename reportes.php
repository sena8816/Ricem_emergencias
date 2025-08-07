<?php
include 'conexion.php';

$sql = "SELECT * FROM emergencias ORDER BY fecha DESC";
$resultado = $conexion->query($sql);

echo "<h2>📊 Reporte de Emergencias</h2>";
echo "<table border='1'>
<tr><th>Tipo</th><th>Lugar</th><th>Fecha</th><th>Descripción</th></tr>";

while ($fila = $resultado->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $fila['tipo'] . "</td>";
    echo "<td>" . $fila['lugar'] . "</td>";
    echo "<td>" . $fila['fecha'] . "</td>";
    echo "<td>" . $fila['descripcion'] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
