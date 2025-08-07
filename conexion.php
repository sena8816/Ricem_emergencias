<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "ricem_emergencias";

$conexion = new mysqli($host, $usuario, $contrasena, $base_datos);

if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect
