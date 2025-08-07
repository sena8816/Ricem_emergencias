<?php
session_start();
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND contrasena='$contrasena'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows == 1) {
        $_SESSION['usuario'] = $usuario;
        echo "✅ Bienvenido, $usuario";
    } else {
        echo "❌ Usuario o contraseña incorrectos.";
    }
}
?>

<form method="POST">
    <h2>Iniciar Sesión</h2>
    Usuario: <input type="text" name="usuario"><br>
    Contraseña: <input type="password" name="contrasena"><br>
    <button type="submit">Entrar</button>
</form>
