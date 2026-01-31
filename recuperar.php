<?php
session_start();

$usuario = "";
$mensajeError = "";
$mensajeOk = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST["usuario"] ?? "");

    if ($usuario === "") {
        $mensajeError = "Ingrese su usuario para solicitar recuperación.";
    } else {
        $mensajeOk = "Solicitud enviada. Un administrador verificará su identidad y restablecerá la contraseña.";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Recuperar contraseña - Sistema de notas Marketing</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #0066cc 0%, #004c99 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card-modern {
      border: none;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }
    .btn-primary-modern {
      background: linear-gradient(135deg, #0066cc 0%, #004c99 100%);
      border: none;
      color: white;
      padding: 0.8rem 1.2rem;
      border-radius: 12px;
      font-weight: 600;
    }
    .btn-primary-modern:hover {
      transform: translateY(-1px);
      box-shadow: 0 10px 20px rgba(0, 102, 204, 0.3);
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card card-modern">
          <div class="card-body p-4">
            <div class="text-center mb-3">
              <h4 class="mb-1">Recuperar contraseña</h4>
              <p class="text-muted mb-0">Sistema de notas Marketing</p>
            </div>

            <?php if ($mensajeError): ?>
              <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                <?php echo htmlspecialchars($mensajeError); ?>
              </div>
            <?php endif; ?>

            <?php if ($mensajeOk): ?>
              <div class="alert alert-success">
                <i class="bi bi-check-circle-fill me-1"></i>
                <?php echo htmlspecialchars($mensajeOk); ?>
              </div>
            <?php endif; ?>

            <form method="post" action="recuperar.php" autocomplete="off">
              <div class="mb-3">
                <label class="form-label fw-semibold">Usuario</label>
                <input
                  type="text"
                  name="usuario"
                  class="form-control"
                  placeholder="Ingrese su usuario"
                  value="<?php echo htmlspecialchars($usuario); ?>"
                >
              </div>
              <button type="submit" class="btn btn-primary-modern w-100">
                <i class="bi bi-send me-1"></i>
                Enviar solicitud
              </button>
            </form>

            <div class="text-center mt-3">
              <a href="login.php" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i>
                Volver al login
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
