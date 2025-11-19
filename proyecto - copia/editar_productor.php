<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario_id'])) {
  header("Location: login.php");
  exit;
}

if (!isset($_GET['id'])) {
  echo "ID de productor no especificado.";
  exit;
}

$id = intval($_GET['id']);

$stmt = $conexion->prepare("SELECT nombre, municipio_id, producto_id, telefono FROM productores WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows !== 1) {
  echo "Productor no encontrado.";
  exit;
}

$datos = $resultado->fetch_assoc();
$productos = $conexion->query("SELECT id, nombre FROM productos");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = trim($_POST['nombre']);
  $municipio_id = intval($_POST['municipio_id']);
  $producto_id = intval($_POST['producto_id']);
  $telefono = trim($_POST['telefono']);

  $update = $conexion->prepare("UPDATE productores SET nombre = ?, municipio_id = ?, producto_id = ?, telefono = ? WHERE id = ?");
  $update->bind_param("siisi", $nombre, $municipio_id, $producto_id, $telefono, $id);

  if ($update->execute()) {
    $exito = "✅ Se editó correctamente.";
  } else {
    $error = "❌ Error al actualizar los datos.";
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar productor</title>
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
      text-align: center;
      font-size: 1.8rem;
      font-weight: bold;
    }

    .content {
      flex: 1;
      padding: 30px 20px;
    }

    form {
      max-width: 500px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }

    input[type="text"], input[type="number"], select {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    button {
      margin-top: 20px;
      width: 100%;
      padding: 10px;
      background: linear-gradient(to right, #A9323F, #B73847);
      color: white;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
    }

    button:hover {
      background: linear-gradient(to right, #7B1E3A, #A9323F);
    }

    .exito {
      color: #A9323F;
      text-align: center;
      margin-top: 10px;
      font-weight: bold;
    }

    .error {
      color: red;
      text-align: center;
      margin-top: 10px;
    }

    .regresar-btn {
      display: block;
      text-align: center;
      margin: 20px auto 0;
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
  <div class="encabezado">Editar productor</div>

  <div class="content">
    <form method="POST">
      <label>Nombre:</label>
      <input type="text" name="nombre" value="<?php echo htmlspecialchars($datos['nombre']); ?>" required>

      <label>ID Municipio:</label>
      <input type="number" name="municipio_id" value="<?php echo $datos['municipio_id']; ?>" required>

      <label>Producto:</label>
      <select name="producto_id" required>
        <?php
        while ($p = $productos->fetch_assoc()) {
          $selected = ($p['id'] == $datos['producto_id']) ? "selected" : "";
          echo "<option value='{$p['id']}' $selected>{$p['nombre']}</option>";
        }
        ?>
      </select>

      <label>Teléfono:</label>
      <input type="text" name="telefono" value="<?php echo htmlspecialchars($datos['telefono']); ?>" required>

      <button type="submit">Guardar cambios</button>

      <?php if (isset($exito)) echo "<div class='exito'>$exito</div>"; ?>
      <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
    </form>

    <a href="modificar.php" class="regresar-btn">Regresar a la lista</a>
  </div>

  <footer>
    © 2025 Secretaría del Campo – Delegación Regional de Desarrollo Agropecuario XI Amecameca. Todos los derechos reservados.
  </footer>
</body>
</html>