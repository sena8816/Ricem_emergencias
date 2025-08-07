<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bombero = $_POST['bombero'];
    $fecha_salida = $_POST['fecha_salida'];
    $motivo = $_POST['motivo'];

    $sql = "INSERT INTO salidas (bombero, fecha_salida, motivo) 
            VALUES ('$bombero', '$fecha_salida', '$motivo')";

    if ($conexion->query($sql) === TRUE) {
        echo "✅ Salida registrada.";
    } else {
        echo "❌ Error: " . $conexion->error;
    }
}
?>

<form method="POST">
    <h2>Registrar Salida</h2>
    Bombero: <input type="text" name="bombero"><br>
    Fecha salida: <input type="datetime-local" name="fecha_salida"><br>
    Motivo: <input type="text" name="motivo"><br>
    <button type="submit">Registrar</button>
</form>
