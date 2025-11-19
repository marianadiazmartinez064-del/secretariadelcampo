<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario_id'])) {
  header("Location: login.php");
  exit;
}

$mensaje = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_id'])) {
  $id = intval($_POST['eliminar_id']);

  $stmt_rel = $conexion->prepare("DELETE FROM productores_productos WHERE productor_id = ?");
  $stmt_rel->bind_param("i", $id);
  $stmt_rel->execute();

  $stmt_prod = $conexion->prepare("DELETE FROM productores WHERE id = ?");
  $stmt_prod->bind_param("i", $id);
  if ($stmt_prod->execute()) {
    $mensaje = "✅ Se eliminó correctamente.";
  } else {
    $mensaje = "❌ Error al eliminar.";
  }
}

$busqueda = "";
if (isset($_GET['buscar'])) {
  $busqueda = trim($_GET['buscar']);
  $stmt = $conexion->prepare("SELECT id, nombre, municipio_id, producto_id, telefono FROM productores WHERE nombre LIKE ?");
  $like = "%$busqueda%";
  $stmt->bind_param("s", $like);
  $stmt->execute();
  $resultado = $stmt->get_result();
} else {
  $resultado = $conexion->query("SELECT id, nombre, municipio_id, producto_id, telefono FROM productores");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Eliminar productores</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #fff8f8;
      display: flex;
      flex-direction: column;
    }

    .encabezado {
      background-color: #A9323F;
      color: white;
      padding: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 15px;
      font-size: 1.8rem;
      font-weight: bold;
    }

    .encabezado .icon {
      font-size: 2.5rem;
    }

    .content {
      flex: 1;
      padding: 30px 20px;
    }

    h2 {
      display: none;
    }

    .mensaje {
      color: #A9323F;
      font-weight: bold;
      text-align: center;
      margin-top: 10px;
    }

    form {
      text-align: center;
      margin-bottom: 20px;
    }

    input[type="text"] {
      padding: 8px;
      width: 250px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    button {
      padding: 8px 16px;
      background-color: #A9323F;
      color: white;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      margin-left: 10px;
    }

    button:hover {
      background-color: #7B1E3A;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: left;
    }

    th {
      background-color: #A9323F;
      color: white;
    }

    .delete-btn {
      background-color: #A9323F;
      color: white;
      padding: 6px 12px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .delete-btn:hover {
      background-color: #7B1E3A;
    }

    .regresar-btn {
      display: block;
      margin: 30px auto 0;
      background-color: #A9323F;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      width: fit-content;
    }

    .regresar-btn:hover {
      background-color: #7B1E3A;
    }

    footer {
      background-color: #A9323F;
      color: white;
      text-align: center;
      padding: 15px;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="encabezado">
    <span class="icon">🧑‍🌾</span>
    Eliminar productores
  </div>

  <div class="content">
    <?php if ($mensaje) echo "<div class='mensaje'>$mensaje</div>"; ?>

    <form method="GET">
      <input type="text" name="buscar" placeholder="Buscar por nombre" value="<?php echo htmlspecialchars($busqueda); ?>">
      <button type="submit">Buscar</button>
    </form>

    <table>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Municipio</th>
        <th>Producto</th>
        <th>Teléfono</th>
        <th>Acciones</th>
      </tr>
      <?php while ($fila = $resultado->fetch_assoc()) { ?>
        <tr>
          <td><?php echo $fila['id']; ?></td>
          <td><?php echo $fila['nombre']; ?></td>
          <td><?php echo $fila['municipio_id']; ?></td>
          <td><?php echo $fila['producto_id']; ?></td>
          <td><?php echo $fila['telefono']; ?></td>
          <td>
            <form method="POST" onsubmit="return confirm('¿Eliminar productor y sus productos vinculados?');">
              <input type="hidden" name="eliminar_id" value="<?php echo $fila['id']; ?>">
              <button type="submit" class="delete-btn">Eliminar</button>
            </form>
          </td>
        </tr>
      <?php } ?>
    </table>

    <a href="eliminar.php" class="regresar-btn"> Regresar</a>
  </div>

  <footer>
    © 2025 Secretaría del Campo – Delegación Regional de Desarrollo Agropecuario XI Amecameca. Todos los derechos reservados.
  </footer>
</body>
</html>