<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario_id'])) {
  header("Location: login.php");
  exit;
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
  <title>Modificar productores</title>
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
      margin-top: 10px;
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

    .edit-btn {
      background-color: #A9323F;
      color: white;
      padding: 6px 12px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      text-decoration: none;
    }

    .edit-btn:hover {
      background-color: #7B1E3A;
    }

    .regresar-btn {
      display: inline-block;
      margin-top: 30px;
      text-align: center;
      background-color: #A9323F;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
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
  <div class="encabezado">Modificar información de productores</div>

  <div class="content">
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

      <?php
      while ($fila = $resultado->fetch_assoc()) {
        echo "<tr>
                <td>{$fila['id']}</td>
                <td>{$fila['nombre']}</td>
                <td>{$fila['municipio_id']}</td>
                <td>{$fila['producto_id']}</td>
                <td>{$fila['telefono']}</td>
                <td><a class='edit-btn' href='editar_productor.php?id={$fila['id']}'>Editar</a></td>
              </tr>";
      }
      ?>
    </table>

    <div style="text-align: center;">
      <a href="admin_panel.php" class="regresar-btn">Regresar al panel</a>
    </div>
  </div>

  <footer>
    © 2025 Secretaría del Campo – Delegación Regional de Desarrollo Agropecuario XI Amecameca. Todos los derechos reservados.
  </footer>
</body>
</html>