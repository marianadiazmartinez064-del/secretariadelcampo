<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
  header("Location: login.php");
  exit;
}

$usuario_nombre = $_SESSION['usuario_nombre'] ?? 'Usuario';
$rol = $_SESSION['rol'] ?? 'sin rol';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel administrativo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #ffffff;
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
      padding: 40px 20px;
      text-align: center;
    }

    .content h2 {
      margin-bottom: 10px;
      font-size: 1.6rem;
      color: #A9323F;
    }

    .content p {
      margin-bottom: 10px;
      font-size: 1.2rem;
      color: #333;
    }

    .mensaje-dia {
      font-size: 1.1rem;
      color: #7B1E3A;
      margin-bottom: 30px;
      font-weight: bold;
    }

    .botones {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      margin-bottom: 30px;
    }

    .boton {
      background-color: #A9323F;
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      transition: transform 0.2s ease, background-color 0.3s ease;
      display: inline-block;
    }

    .boton:hover {
      background-color: #7B1E3A;
      transform: scale(1.05);
    }

    .cerrar {
      margin-top: 20px;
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
  <div class="encabezado">Panel administrativo</div>

  <div class="content">
    <h2>Bienvenido, <?php echo htmlspecialchars($usuario_nombre); ?></h2>
    <p>Tu rol es: <strong><?php echo htmlspecialchars($rol); ?></strong></p>
    <div class="mensaje-dia">¿Qué deseas hacer el día de hoy?</div>

    <div class="botones">
      <a href="modificar.php" class="boton">Modificar información</a>
      <a href="eliminar.php" class="boton">Eliminar registros</a>
      <a href="estadisticas_municipio.php" class="boton">Ver estadísticas por municipio</a>
    </div>

    <form action="logout.php" method="post">
      <button class="boton cerrar" type="submit">Cerrar sesión</button>
    </form>
  </div>

  <footer>
    © 2025 Secretaría del Campo – Delegación Regional de Desarrollo Agropecuario XI Amecameca. Todos los derechos reservados.
  </footer>
</body>
</html>