<?php
include("conexion.php");

// Capturar parámetros si vienen desde la URL
$id_producto = isset($_GET['id_producto']) ? intval($_GET['id_producto']) : 0;
$id_municipio = isset($_GET['id_municipio']) ? intval($_GET['id_municipio']) : 0;

// Obtener nombre del producto si está definido
$producto_nombre = '';
if ($id_producto) {
  $producto = $conexion->query("SELECT nombre FROM productos WHERE id = $id_producto")->fetch_assoc();
  $producto_nombre = $producto ? $producto['nombre'] : '';
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = trim($_POST['nombre']);
  $telefono = trim($_POST['telefono']);
  $precio = floatval($_POST['precio']);
  $cantidad = floatval($_POST['cantidad']);
  $descripcion = trim($_POST['descripcion']);
  $foto = '';

  if (!empty($_FILES['foto']['name'])) {
    $foto = basename($_FILES['foto']['name']);
    move_uploaded_file($_FILES['foto']['tmp_name'], "imagenes/$foto");
  }

  // Insertar productor
  $stmt = $conexion->prepare("INSERT INTO productores (nombre, telefono, foto, municipio_id) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("sssi", $nombre, $telefono, $foto, $id_municipio);
  $stmt->execute();
  $id_productor = $stmt->insert_id;
  $stmt->close();

  // Vincular con producto
  $stmt2 = $conexion->prepare("INSERT INTO productores_productos (productor_id, producto_id, precio, cantidad, descripcion) VALUES (?, ?, ?, ?, ?)");
  $stmt2->bind_param("iidds", $id_productor, $id_producto, $precio, $cantidad, $descripcion);
  $stmt2->execute();
  $stmt2->close();

  $mensaje = "✅ Productor registrado con éxito.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar productor</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/institucional.css">
</head>
<body>

  <form method="POST" enctype="multipart/form-data">
    <h2>Registrar productor</h2>

    <?php if ($producto_nombre): ?>
      <div class="producto-info">Producto seleccionado: <strong><?= htmlspecialchars($producto_nombre) ?></strong></div>
    <?php endif; ?>

    <label>Nombre del productor</label>
    <input type="text" name="nombre" required>

    <label>Teléfono</label>
    <input type="text" name="telefono" required>

    <label>Foto del productor</label>
    <input type="file" name="foto">

    <label>Precio por kilo</label>
    <input type="number" step="0.01" name="precio" required>

    <label>Cantidad disponible (kg)</label>
    <input type="number" step="0.01" name="cantidad" required>

    <label>Descripción (Experiencia de cultivo)</label>
    <textarea name="descripcion" required></textarea>

    <div class="acciones">
      <button type="submit">Guardar productor</button>
      <a href="productores_por_producto.php?id_producto=<?= $id_producto ?>&id_municipio=<?= $id_municipio ?>">
        <button type="button">Regresar al producto</button>
      </a>
    </div>
  </form>

  <?php if (!empty($mensaje)): ?>
    <div class="mensaje"><?= $mensaje ?></div>
  <?php endif; ?>


</body>
</html>