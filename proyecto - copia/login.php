<?php
session_start();
include("conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $usuario = trim($_POST['usuario']);
  $contrasena = trim($_POST['contrasena']);

  $stmt = $conexion->prepare("SELECT id, contrasena, rol FROM usuarios WHERE usuario = ?");
  $stmt->bind_param("s", $usuario);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows === 1) {
    $stmt->bind_result($id, $hash, $rol);
    $stmt->fetch();

    if (password_verify($contrasena, $hash)) {
      $_SESSION['usuario_id'] = $id;
      $_SESSION['usuario_nombre'] = $usuario;
      $_SESSION['rol'] = $rol;

      header("Location: admin_panel.php");
      exit;
    } else {
      $error = "❌ Contraseña incorrecta.";
    }
  } else {
    $error = "❌ Usuario no encontrado.";
  }
  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar sesión</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #e6f2e6;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .login-box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      width: 320px;
      border-top: 8px solid #5A0F24;
      text-align: center;
    }

    h2 {
      margin-top: 0;
      color: #5A0F24;
    }

    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    .boton {
      width: 100%;
      padding: 10px;
      margin-top: 20px;
      background: linear-gradient(to right, #5A0F24, #5A0F24);
      color: white;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      font-size: 1rem;
    }

    .boton:hover {
      background: linear-gradient(to right, #7B1E3A, #5A0F24);
    }

    .error {
      color: red;
      margin-top: 10px;
      font-size: 0.9rem;
    }

    .regresar-form {
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>Iniciar sesión</h2>
    <form method="POST">
      <input type="text" name="usuario" placeholder="Usuario" required>
      <input type="password" name="contrasena" placeholder="Contraseña" required>
      <button type="submit" class="boton">Entrar</button>
    </form>

    <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form action="index.html" method="get" class="regresar-form">
      <button type="submit" class="boton">Regresar a la página principal</button>
    </form>
  </div>
</body>
</html>