<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acceso - Alejo's Pizza</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">
      <a class="navbar-brand text-danger fw-bold" href="index.html">
        <i class="fas fa-pizza-slice me-2"></i>Alejo's Pizza
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menú agregado -->
<div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
           <li class="nav-item"><a class="nav-link" href="index.html">Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="nosotros.html">Nosotros</a></li>
          <li class="nav-item"><a class="nav-link" href="reserva.html">Reserva</a></li>
          <li class="nav-item"><a class="nav-link" href="domicilios.html">Domicilios</a></li>
          <li class="nav-item"><a class="nav-link" href="menu.html">Menú</a></li>
          <li class="nav-item"><a class="nav-link" href="contacto.html">Contacto</a></li>
          <li class="nav-item"><a class="nav-link active" href="login.html">Acceso</a></li>
        
        </ul>
      </div>
  </nav>

  <!-- Formulario -->
  <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-lg p-4 w-100" style="max-width: 420px; margin-top: 80px;">

      <!-- Formulario Login -->
      <div id="loginForm" >
        <h3 class="text-center text-danger mb-4"><i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión</h3>
        <form >
          <div class="mb-3">
            <label for="loginEmail" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="loginEmail" placeholder="ejemplo@correo.com" required>
          </div>
          <div class="mb-3">
            <label for="loginPassword" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="loginPassword" placeholder="********" required>
          </div>
          <button type="submit" class="btn btn-danger w-100">Iniciar Sesión</button>
        </form>
        <p class="text-center mt-3">¿No tienes cuenta? 
          <a href="#" class="text-danger fw-bold" onclick="toggleForms()">Regístrate aquí</a>
        </p>
      </div>

      <!-- Formulario Registro -->
      <div id="registerForm" style="display: none;">
        <h3 class="text-center text-danger mb-4"><i class="fas fa-user-plus me-2"></i>Registrarme</h3>
        <form>
          <div class="mb-3">
            <label for="registerName" class="form-label">Nombre completo</label>
            <input type="text" class="form-control" id="registerName" placeholder="Tu nombre" required>
          </div>
          <div class="mb-3">
            <label for="registerEmail" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="registerEmail" placeholder="ejemplo@correo.com" required>
          </div>
          <div class="mb-3">
            <label for="registerPassword" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="registerPassword" placeholder="********" required>
          </div>
          <button type="submit" class="btn btn-danger w-100">Crear cuenta</button>
        </form>
        <p class="text-center mt-3">¿Ya tienes cuenta? 
          <a href="#" class="text-danger fw-bold" onclick="toggleForms()">Inicia sesión aquí</a>
        </p>
      </div>

    </div>
  </div>

  <!-- Script -->
  <script>
    function toggleForms() {
      const loginForm = document.getElementById("loginForm");
      const registerForm = document.getElementById("registerForm");
      if (loginForm.style.display === "none") {
        loginForm.style.display = "block";
        registerForm.style.display = "none";
      } else {
        loginForm.style.display = "none";
        registerForm.style.display = "block";
      }
    }
  </script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>