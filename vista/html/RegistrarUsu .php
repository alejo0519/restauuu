<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Usuario</title>
  <link rel="stylesheet" href="../css/registarusu.css">
</head>
<body>
  <div class="form-container">
    <h2>Crear Cuenta</h2>
    <form action="registro.php" method="POST">
      <input type="text" name="nombre" placeholder="Nombre" required>
      <input type="text" name="apellido" placeholder="Apellido" required>
      <input type="email" name="email" placeholder="Correo electrónico" required>
      <input type="password" name="contraseña" placeholder="Contraseña" required>
      <input type="text" name="telefono" placeholder="Teléfono">
      <button type="submit">Registrarse</button>
    </form>
  </div>
</body>
</html>