<?php
include("conexion.php");

// Validar que se reciba un ID válido
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  echo "Error: ID de municipio no especificado o inválido.";
  exit;
}

$id = intval($_GET['id']);

// Obtener nombre del municipio
$municipio = $conexion->query("SELECT nombre FROM municipios WHERE id = $id")->fetch_assoc();
if (!$municipio) {
  echo "Municipio no encontrado.";
  exit;
}

// Obtener productos del municipio
$productos = $conexion->query("SELECT id, nombre FROM productos WHERE municipio_id = $id");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Productos en <?= htmlspecialchars($municipio['nombre']) ?></title>
  <link rel="stylesheet" href="css/estilos.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #F9F4F4;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header {
      background-color: #7B1E3A;
      color: white;
      padding: 20px 40px;
      text-align: center;
    }

    header h1 {
      margin: 0;
      font-size: 1.8rem;
    }

    header p {
      margin: 5px 0 0;
      font-size: 1rem;
    }

main {
  flex: 1;
  padding: 20px;
  max-width: 1200px;
  margin: auto;
  background: transparent;
  border-radius: 0;
  box-shadow: none;
}

    h2 {
      color: #7B1E3A;
      margin-bottom: 10px;
      text-align: center;
    }

    .grid {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
      margin-top: 40px;
    }

    .producto {
      background: #FBEFF2;
      border-left: 5px solid #A9323F;
      border-radius: 8px;
      width: 220px;
      height: 140px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      text-align: center;
      padding: 15px;
      box-shadow: 0 0 6px rgba(0,0,0,0.1);
      transition: transform 0.2s;
    }

    .producto:hover {
      transform: scale(1.03);
    }

    .producto a {
      text-decoration: none;
      color: #7B1E3A;
      font-weight: bold;
      display: block;
    }

    .acciones {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin: 40px 0;
    }

    .acciones a button {
      padding: 10px 20px;
      background-color: #A9323F;
      color: white;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
    }

    .acciones a button:hover {
      background-color: #5A0F24;
    }

    footer {
      padding: 25px;
      font-size: 1rem;
      background-color: #7B1E3A;
      color: white;
      text-align: center;
      border-top: 4px solid #5A0F24;
      margin-top: auto;
    }
  </style>
</head>
<body>
  <header>
    <h1>Delegación Regional de Desarrollo Agropecuario XI Amecameca</h1>
    <p>Productos disponibles en: <?= htmlspecialchars($municipio['nombre']) ?></p>
  </header>

  <main>
    <?php if ($productos->num_rows > 0): ?>
      <div class="grid">
        <?php while ($p = $productos->fetch_assoc()): ?>
          <div class="producto">
            <a href="productores_por_producto.php?id_producto=<?= $p['id'] ?>&id_municipio=<?= $id ?>">
              <?= htmlspecialchars($p['nombre']) ?>
            </a>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p style="text-align: center;">No hay productos registrados para este municipio.</p>
    <?php endif; ?>

    <div class="acciones">
      <a href="agregar_producto.php?id_municipio=<?= $id ?>">
        <button>➕ Agregar producto</button>
      </a>
      <a href="index.html">
        <button> Volver a la página principal</button>
      </a>
    </div>
  </main>

  <footer>
    © 2025 Secretaría del Campo – Delegación Regional de Desarrollo Agropecuario XI Amecameca. Todos los derechos reservados.
  </footer>
</body>
</html>