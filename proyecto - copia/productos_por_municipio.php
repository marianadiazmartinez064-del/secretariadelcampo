<?php
include("conexion.php");

$municipio_id = isset($_POST['municipio']) ? $_POST['municipio'] : null;
$municipios = $conexion->query("SELECT id, nombre FROM municipios");

$productos = [];
if ($municipio_id) {
  $stmt = $conexion->prepare("SELECT nombre FROM productos WHERE municipio_id = ?");
  $stmt->bind_param("i", $municipio_id);
  $stmt->execute();
  $resultado = $stmt->get_result();
  while ($fila = $resultado->fetch_assoc()) {
    $productos[] = $fila['nombre'];
  }
  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Consulta de productos por municipio</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #fff;
      padding: 20px;
    }
    h2 {
      color: #006400;
    }
    form {
      margin-bottom: 20px;
    }
    select {
      padding: 10px;
      font-size: 1rem;
      border: 1px solid #ccc;
      border-radius: 5px;
      max-width: 300px;
    }
    .resultados {
      background: #f4f4f4;
      padding: 15px;
      border-radius: 5px;
    }
  </style>
</head>
<body>
  <h2>Consulta de productos por municipio</h2>

  <form method="POST">
    <label for="municipio">Selecciona un municipio:</label><br><br>
    <select name="municipio" id="municipio">
      <option value="">-- Selecciona --</option>
      <?php while ($m = $municipios->fetch_assoc()): ?>
        <option value="<?= $m['id'] ?>" <?= $municipio_id == $m['id'] ? 'selected' : '' ?>>
          <?= $m['nombre'] ?>
        </option>
      <?php endwhile; ?>
    </select>
    <br><br>
    <button type="submit">Consultar</button>
  </form>

  <?php if ($municipio_id): ?>
    <div class="resultados">
      <h3>Productos disponibles:</h3>
      <ul>
        <?php foreach ($productos as $producto): ?>
          <li><?= $producto ?></li>
        <?php endforeach; ?>
        <?php if (empty($productos)): ?>
          <li>No hay productos registrados para este municipio.</li>
        <?php endif; ?>
      </ul>
    </div>
  <?php endif; ?>
</body>
</html>