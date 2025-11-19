<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario_id'])) {
  header("Location: login.php");
  exit;
}

$estadistica = null;
$municipio_id = "";

if (isset($_GET['municipio_id']) && $_GET['municipio_id'] !== "") {
  $municipio_id = intval($_GET['municipio_id']);
  $stmt = $conexion->prepare("SELECT COUNT(*) AS cantidad FROM productos WHERE municipio_id = ?");
  $stmt->bind_param("i", $municipio_id);
  $stmt->execute();
  $resultado = $stmt->get_result();
  $estadistica = $resultado->fetch_assoc();
  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Estadísticas por municipio</title>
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

    form {
      text-align: center;
      margin-bottom: 20px;
    }

    label {
      font-weight: bold;
      margin-right: 10px;
    }

    select {
      padding: 10px;
      font-size: 1rem;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    button {
      padding: 10px 20px;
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

    .resultado {
      text-align: center;
      font-size: 1.2rem;
      color: #A9323F;
      font-weight: bold;
      margin-top: 20px;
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
    <span class="icon">📊</span>
    Estadísticas por municipio
  </div>

  <div class="content">
    <form method="GET">
      <label for="municipio_id">Selecciona un municipio:</label>
      <select name="municipio_id" id="municipio_id" required>
        <option value="">-- Elige uno --</option>
        <?php
        $municipios = [
          1 => "Amecameca", 2 => "Atlautla", 3 => "Ayapango", 4 => "Chalco",
          5 => "Cocotitlán", 6 => "Ecatzingo", 7 => "Juchitepec", 8 => "Ozumba",
          9 => "Temamatla", 10 => "Tenango del Aire", 11 => "Tepetlixpa",
          12 => "Tlalmanalco", 13 => "Valle de Chalco"
        ];
        foreach ($municipios as $id => $nombre) {
          $selected = ($municipio_id == $id) ? "selected" : "";
          echo "<option value=\"$id\" $selected>$nombre</option>";
        }
        ?>
      </select>
      <button type="submit">Buscar</button>
    </form>

    <?php if ($estadistica !== null): ?>
      <div class="resultado">
        Total de productos registrados en <strong><?php echo $municipios[$municipio_id]; ?></strong>: <?php echo $estadistica['cantidad']; ?>
      </div>
    <?php endif; ?>

    <a href="admin_panel.php" class="regresar-btn">Regresar al panel</a>
  </div>

  <footer>
    © 2025 Secretaría del Campo – Delegación Regional de Desarrollo Agropecuario XI Amecameca. Todos los derechos reservados.
  </footer>
</body>
</html>