<?php
include("conexion.php");

$municipio_id = isset($_GET['id_municipio']) ? intval($_GET['id_municipio']) : 0;
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = trim($_POST['nombre']);
  $nombre_normalizado = mb_strtolower($nombre, 'UTF-8');

  // Verificar si ya existe ese producto en el municipio
  $verificar = $conexion->prepare("SELECT COUNT(*) FROM productos WHERE municipio_id = ? AND LOWER(nombre) = ?");
  $verificar->bind_param("is", $municipio_id, $nombre_normalizado);
  $verificar->execute();
  $verificar->bind_result($existe);
  $verificar->fetch();
  $verificar->close();

  if ($existe > 0) {
    $mensaje = "⚠️ Este producto ya está registrado en este municipio.";
  } else {
    // Insertar producto
    $stmt = $conexion->prepare("INSERT INTO productos (nombre, municipio_id) VALUES (?, ?)");
    $stmt->bind_param("si", $nombre, $municipio_id);
    $stmt->execute();
    $stmt->close();

    $mensaje = "✅ Producto registrado con éxito.";
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Producto</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/institucional.css">
</head>
<body>

  <form method="POST">
    <h2>Agregar Producto</h2>

    <label>Nombre del producto</label>
    <input type="text" name="nombre" required>

    <div class="acciones">
      <button type="submit">Guardar producto</button>
      <a href="municipio.php?id=<?= $municipio_id ?>">
        <button type="button">Regresar al municipio</button>
      </a>
    </div>
  </form>

  <?php if (!empty($mensaje)): ?>
    <div class="mensaje"><?= $mensaje ?></div>
  <?php endif; ?>

</body>
</html>