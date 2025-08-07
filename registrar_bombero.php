<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $turno = $_POST['turno'];
    $telefono = $_POST['telefono'];

    $sql = "INSERT INTO bomberos (nombre, turno, telefono) 
            VALUES ('$nombre', '$turno', '$telefono')";

    if ($conexion->query($sql) === TRUE) {
        echo "✅ Bombero registrado.";
    } else {
        echo "❌ Error: " . $conexion->error;
    }
}
?>

<form method="POST">
    <h2>Registrar Bombero</h2>
    Nombre: <input type="text" name="nombre"><br>
    Turno: <input type="text" name="turno"><br>
    Teléfono: <input type="text" name="telefono"><br>
    <button type="submit">Registrar</button>
</form>
