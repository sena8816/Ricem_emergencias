<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bombero = $_POST['bombero'];
    $fecha_entrada = $_POST['fecha_entrada'];

    $sql = "INSERT INTO entradas (bombero, fecha_entrada) 
            VALUES ('$bombero', '$fecha_entrada')";

    if ($conexion->query($sql) === TRUE) {
        echo "✅ Entrada registrada.";
    } else {
        echo "❌ Error: " . $conexion->error;
    }
}
?>

<form method="POST">
    <h2>Registrar Entrada</h2>
    Bombero: <input type="text" name="bombero"><br>
    Fecha entrada: <input type="datetime-local" name="fecha_entrada"><br>
    <button type="submit">Registrar</button>
</form>
