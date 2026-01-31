<?php
session_start();
require_once "config.php";

header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (isset($_SESSION["admin_id"])) {
    header("Location: admin.php");
    exit;
}

$usuario     = "";
$password    = "";
$mensajeError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario  = trim($_POST["usuario"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($usuario === "" || $password === "") {
        $mensajeError = "Ingrese usuario y contraseña.";
    } else {
        $stmt = $mysqli->prepare("
            SELECT id, usuario, password, nombre
            FROM usuarios_admin
            WHERE usuario = ?
            LIMIT 1
        ");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {
            if ($password === $row["password"]) {
                // Login correcto
                $_SESSION["admin_id"]   = $row["id"];
                $_SESSION["admin_user"] = $row["usuario"];
                $_SESSION["admin_name"] = $row["nombre"];

                header("Location: admin.php");
                exit;
            } else {
                $mensajeError = "Usuario o contraseña incorrectos.";
            }
        } else {
            $mensajeError = "Usuario o contraseña incorrectos.";
        }

        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login - Sistema de notas Marketing</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #0066cc 0%, #004c99 100%);
      --secondary-gradient: linear-gradient(135deg, #0080ff 0%, #0059b3 100%);
    }
    
    body {
      background: linear-gradient(135deg, #0066cc 0%, #004c99 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      position: relative;
      overflow: hidden;
    }
    
    /* Partículas de fondo animadas */
    body::before,
    body::after {
      content: '';
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
      animation: float 20s infinite ease-in-out;
    }
    
    body::before {
      width: 300px;
      height: 300px;
      top: -100px;
      left: -100px;
      animation-delay: 0s;
    }
    
    body::after {
      width: 400px;
      height: 400px;
      bottom: -150px;
      right: -150px;
      animation-delay: 5s;
    }
    
    @keyframes float {
      0%, 100% { transform: translateY(0) rotate(0deg); }
      50% { transform: translateY(-50px) rotate(180deg); }
    }
    
    .login-container {
      position: relative;
      z-index: 1;
    }
    
    .login-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border: none;
      border-radius: 25px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      overflow: hidden;
      animation: slideIn 0.5s ease;
    }
    
    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .logo-container {
      width: 120px;
      height: 120px;
      margin: 0 auto 1.5rem;
      border-radius: 50%;
      background: white;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 10px 30px rgba(0, 102, 204, 0.4);
      position: relative;
      animation: pulse 2s infinite;
      padding: 15px;
    }
    
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }
    
    .logo-container::before {
      content: '';
      position: absolute;
      width: 100%;
      height: 100%;
      border-radius: 50%;
      background: linear-gradient(135deg, #0066cc 0%, #004c99 100%);
      opacity: 0.3;
      animation: ripple 2s infinite;
    }
    
    @keyframes ripple {
      0% {
        transform: scale(1);
        opacity: 0.3;
      }
      100% {
        transform: scale(1.3);
        opacity: 0;
      }
    }
    
    .logo-container img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      position: relative;
      z-index: 1;
    }
    
    .logo-container i {
      font-size: 3rem;
      color: white;
      position: relative;
      z-index: 1;
    }
    
    .card-title-modern {
      font-size: 1.75rem;
      font-weight: 700;
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 0.5rem;
    }
    
    .card-subtitle {
      color: #6c757d;
      font-size: 0.95rem;
      margin-bottom: 2rem;
    }
    
    .form-floating-modern {
      position: relative;
      margin-bottom: 1.5rem;
    }
    
    .form-control-modern {
      border: 2px solid #e0e6ed;
      border-radius: 15px;
      padding: 1rem 1rem 1rem 3rem;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: #f8f9fa;
    }
    
    .form-control-modern:focus {
      border-color: #0066cc;
      box-shadow: 0 0 0 0.2rem rgba(0, 102, 204, 0.15);
      background: white;
      outline: none;
    }
    
    .input-icon {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: #0066cc;
      font-size: 1.2rem;
      z-index: 10;
    }
    
    .btn-login {
      background: var(--primary-gradient);
      border: none;
      color: white;
      padding: 1rem;
      border-radius: 15px;
      font-weight: 600;
      font-size: 1.1rem;
      transition: all 0.3s ease;
      box-shadow: 0 10px 25px rgba(0, 102, 204, 0.3);
      position: relative;
      overflow: hidden;
    }
    
    .btn-login::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.5s;
    }
    
    .btn-login:hover::before {
      left: 100%;
    }
    
    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 15px 35px rgba(0, 102, 204, 0.4);
    }
    
    .btn-login:active {
      transform: translateY(0);
    }
    
    .alert-modern {
      border: none;
      border-radius: 12px;
      padding: 1rem 1.25rem;
      animation: shake 0.5s ease;
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
      color: white;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-10px); }
      75% { transform: translateX(10px); }
    }
    
    .footer-text {
      color: rgba(255, 255, 255, 0.9);
      font-size: 0.9rem;
      margin-top: 2rem;
      text-align: center;
    }
    
    .footer-links {
      display: flex;
      justify-content: center;
      gap: 1rem;
      margin-top: 1rem;
    }
    
    .footer-links a {
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      transition: all 0.3s ease;
      font-size: 0.9rem;
    }
    
    .footer-links a:hover {
      color: white;
      transform: translateY(-2px);
    }
    
    .toggle-password {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #6c757d;
      z-index: 10;
      transition: color 0.3s ease;
    }
    
    .toggle-password:hover {
      color: #0066cc;
    }
    
    /* Efecto de carga en el botón */
    .btn-login.loading {
      pointer-events: none;
    }
    
    .btn-login.loading::after {
      content: '';
      position: absolute;
      width: 20px;
      height: 20px;
      top: 50%;
      left: 50%;
      margin-left: -10px;
      margin-top: -10px;
      border: 3px solid rgba(255,255,255,0.3);
      border-top-color: white;
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
    }
    
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
  </style>
</head>
<body>

<div class="container login-container">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      <div class="card login-card">
        <div class="card-body p-5">
          <div class="logo-container">
            <img src="logo-istg.png" alt="ISTG" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
            <i class="bi bi-mortarboard-fill" style="font-size: 3rem; color: #0066cc; display: none;"></i>
          </div>
          
          <h5 class="card-title-modern text-center">Sistema de notas Marketing</h5>
          <p class="card-subtitle text-center">Instituto Superior Tecnológico Guayaquil</p>

          <?php if ($mensajeError): ?>
            <div class="alert-modern">
              <i class="bi bi-exclamation-triangle-fill"></i>
              <span><?php echo htmlspecialchars($mensajeError); ?></span>
            </div>
          <?php endif; ?>

          <form method="post" action="login.php" autocomplete="off" id="loginForm">
            <div class="form-floating-modern">
              <i class="bi bi-person-circle input-icon"></i>
              <input
                type="text"
                name="usuario"
                class="form-control form-control-modern"
                placeholder="Ingrese su usuario"
                required
                autofocus
              >
            </div>
            
            <div class="form-floating-modern">
              <i class="bi bi-lock-fill input-icon"></i>
              <input
                type="password"
                name="password"
                id="passwordInput"
                class="form-control form-control-modern"
                placeholder="Ingrese su contraseña"
                required
              >
              <i class="bi bi-eye toggle-password" id="togglePassword"></i>
            </div>
            
            <div class="d-grid mb-3">
              <button type="submit" class="btn btn-login" id="btnLogin">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Iniciar Sesión
              </button>
            </div>

            <div class="text-center mb-3">
              <a href="recuperar.php" class="text-decoration-none" style="color: #0066cc;">
                <i class="bi bi-key me-1"></i>
                ¿Olvidaste tu contraseña?
              </a>
            </div>

            <div class="text-center">
              <a href="acerca.php" class="text-decoration-none" style="color: #0066cc;">
                <i class="bi bi-info-circle me-1"></i>
                Acerca de
              </a>
            </div>
          </form>
        </div>
      </div>
      
      <div class="footer-text">
        <p class="mb-0">
          <i class="bi bi-shield-check me-1"></i>
          Acceso seguro y protegido
        </p>
        <div class="footer-links">
          <a href="#"><i class="bi bi-question-circle me-1"></i>Ayuda</a>
          <a href="#"><i class="bi bi-info-circle me-1"></i>Soporte</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Toggle password visibility
  const togglePassword = document.getElementById('togglePassword');
  const passwordInput = document.getElementById('passwordInput');
  
  togglePassword.addEventListener('click', function() {
    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);
    
    this.classList.toggle('bi-eye');
    this.classList.toggle('bi-eye-slash');
  });
  
  // Loading state en el botón
  const loginForm = document.getElementById('loginForm');
  const btnLogin = document.getElementById('btnLogin');
  
  loginForm.addEventListener('submit', function() {
    btnLogin.classList.add('loading');
    btnLogin.innerHTML = '';
  });
  
  // Auto-dismiss alert después de 5 segundos
  const alert = document.querySelector('.alert-modern');
  if (alert) {
    setTimeout(() => {
      alert.style.animation = 'fadeOut 0.5s ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 5000);
  }
</script>

<style>
  @keyframes fadeOut {
    from { opacity: 1; transform: translateY(0); }
    to { opacity: 0; transform: translateY(-20px); }
  }
</style>

</body>
</html>