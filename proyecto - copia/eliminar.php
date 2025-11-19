<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Eliminar registros</title>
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
      text-align: center;
    }

    .mensaje {
      font-size: 1.2rem;
      color: #7B1E3A;
      margin-bottom: 30px;
      font-weight: bold;
    }

    .icon-btn {
      display: inline-block;
      width: 220px;
      height: 220px;
      margin: 20px;
      background-color: #A9323F;
      color: white;
      font-size: 1.2rem;
      font-weight: bold;
      border-radius: 20px;
      cursor: pointer;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      transition: transform 0.2s, background-color 0.3s;
      text-decoration: none;
    }

    .icon-btn:hover {
      background-color: #7B1E3A;
      transform: scale(1.05);
    }

    .icon-btn span {
      font-size: 4rem;
      display: block;
      margin-bottom: 10px;
    }

    .regresar-btn {
      display: block;
      margin: 40px auto 0;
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
  <div class="encabezado">Eliminar registros</div>

  <div class="content">
    <div class="mensaje">¿Qué deseas eliminar?</div>

    <a href="eliminar_productores.php" class="icon-btn">
      <span>🧑‍🌾</span>
      Eliminar productores
    </a>

    <a href="eliminar_productos.php" class="icon-btn">
      <span>🌽</span>
      Eliminar productos
    </a>

    <a href="admin_panel.php" class="regresar-btn">Regresar al panel</a>
  </div>

  <footer>
    © 2025 Secretaría del Campo – Delegación Regional de Desarrollo Agropecuario XI Amecameca. Todos los derechos reservados.
  </footer>
</body>
</html>