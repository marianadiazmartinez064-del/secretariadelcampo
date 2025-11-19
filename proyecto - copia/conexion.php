<?php
$conexion = new mysqli("localhost", "root", "", "catalogo_agro");

if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}

// Opcional: mensaje de prueba
// echo "Conexión exitosa";
?>
