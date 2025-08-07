<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo = $_POST['tipo'];
    $lugar = $_POST['lugar'];
    $fecha = $_POST['fecha'];
    $descripcion = $_POST['descripcion'];

    $sql = "INSERT INTO emergencias (tipo, lugar, fecha, descripcion) 
            VALUES ('$tipo', '$lugar', '$fecha', '$descripcion')";

    if ($conexion->query($sql) === TRUE) {
        echo "✅ Emergencia registrada correctamente.";
    } else {
        echo "❌ Error: " . $conexion->error;
    }
}
?>

<form method="POST">
    <h2>Registrar Emergencia</h2>
    Tipo: <input type="text" name="tipo"><br>
    Lugar: <input type="text" name="lugar"><br>
    Fecha: <input type="date" name="fecha"><br>
    Descripción: <textarea name="descripcion"></textarea><br>
    <button type="submit">Registrar</button>
</form>
