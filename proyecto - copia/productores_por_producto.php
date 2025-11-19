<?php
include("conexion.php");

// Validar parámetros
$id_producto = isset($_GET['id_producto']) ? intval($_GET['id_producto']) : null;
$id_municipio = isset($_GET['id_municipio']) ? intval($_GET['id_municipio']) : null;

if (!$id_producto || !$id_municipio) {
  die("Faltan parámetros en la URL.");
}

// Obtener nombre del municipio
$municipio_nombre = $conexion->query("SELECT nombre FROM municipios WHERE id = $id_municipio")->fetch_assoc()['nombre'];

// Obtener nombre del producto y formatearlo
$producto_raw = $conexion->query("SELECT nombre FROM productos WHERE id = $id_producto")->fetch_assoc()['nombre'];
$producto_nombre = ucfirst(strtolower($producto_raw));

// Consulta: productores que cultivan ese producto en ese municipio
$sql = "
  SELECT p.id, p.nombre, p.telefono,
         pp.precio, pp.cantidad, pp.descripcion
  FROM productores p
  JOIN productores_productos pp ON p.id = pp.productor_id
  WHERE pp.producto_id = $id_producto AND p.municipio_id = $id_municipio
";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Productores por producto</title>
  <link rel="stylesheet" href="css/estilos.css">

      <link rel="stylesheet" href="css/institucional.css">
</head>
<body>
  <header>
    <h1>Productores registrados</h1>
    <p>Municipio seleccionado: <?= htmlspecialchars($municipio_nombre) ?></p>
  </header>

  <main>

    <?php if ($resultado && $resultado->num_rows > 0): ?>
      <div class="grid">
        <?php while ($p = $resultado->fetch_assoc()): ?>
          <div class="tarjeta">
            <div class="nombre"><?= htmlspecialchars($p['nombre']) ?></div>
            <div class="detalle"><strong>Teléfono:</strong> <?= htmlspecialchars($p['telefono']) ?></div>
            <div class="detalle"><strong>Precio:</strong> $<?= number_format($p['precio'], 2) ?> MXN</div>
            <div class="detalle"><strong>Cantidad:</strong> <?= $p['cantidad'] ?> kg</div>
            <div class="detalle"><strong>Descripción:</strong> <?= htmlspecialchars($p['descripcion']) ?></div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p>No hay productores registrados con este producto en este municipio.</p>
    <?php endif; ?>

<div class="acciones">
  <a href="agregar_productor.php?id_producto=<?= $id_producto ?>&id_municipio=<?= $id_municipio ?>">
    <button>➕ Agregar productor</button>
  </a>
  <a href="municipio.php?id=<?= $id_municipio ?>">
    <button>Volver al municipio</button>
  </a>
</div>
  </main>
 <footer>
    © 2025 Secretaría del Campo – Delegación Regional de Desarrollo Agropecuario XI Amecameca. Todos los derechos reservados.
  </footer>
</body>
</html>