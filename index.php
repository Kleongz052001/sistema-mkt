<?php
session_start();
require_once "config.php";

// Evitar caché del navegador
header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$cedula = "";
$resultado = null;
$mensajeError = "";

// Función simple: validar cédula con 10 dígitos numéricos
function cedula_valida($cedula) {
    return preg_match("/^\d{10}$/", $cedula);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cedula = trim($_POST["cedula"] ?? "");

    if ($cedula === "") {
        $mensajeError = "Por favor ingrese un número de cédula.";
    } elseif (!cedula_valida($cedula)) {
        $mensajeError = "La cédula debe tener exactamente 10 dígitos numéricos.";
    } else {
        // Buscar en la tabla graduados
        $stmt = $mysqli->prepare("
            SELECT cedula, estudiante, carrera, nota_final, periodo, tipo_graduacion
            FROM graduados
            WHERE cedula = ?
            LIMIT 1
        ");
        $stmt->bind_param("s", $cedula);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {
            $resultado = $row;
        } else {
            $mensajeError = "No se encontró un estudiante con esa cédula.";
        }

        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Consulta de Notas - ISTG</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <style>
    :root {
      --primary-blue: #0066cc;
      --dark-blue: #004c99;
      --light-blue: #0080ff;
      --gradient-blue: linear-gradient(135deg, #0066cc 0%, #004c99 100%);
    }
    
    body {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .header-card {
      border: none;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.1);
      background: white;
      overflow: hidden;
    }
    
    .logo-container {
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    
    .logo-wrapper {
      width: 80px;
      height: 80px;
      border-radius: 15px;
      background: white;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 5px 15px rgba(0, 102, 204, 0.2);
      padding: 10px;
    }
    
    .logo-wrapper img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }
    
    .main-title {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--primary-blue);
      margin: 0;
    }
    
    .subtitle {
      color: #6c757d;
      font-size: 0.9rem;
      margin: 0;
    }
    
    .btn-modern {
      border-radius: 12px;
      padding: 0.5rem 1.25rem;
      font-weight: 600;
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }
    
    .btn-primary-modern {
      background: var(--gradient-blue);
      border: none;
      color: white;
      box-shadow: 0 4px 15px rgba(0, 102, 204, 0.3);
    }
    
    .btn-primary-modern:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 25px rgba(0, 102, 204, 0.4);
    }
    
    .btn-outline-modern {
      border: 2px solid var(--primary-blue);
      color: var(--primary-blue);
      background: white;
    }
    
    .btn-outline-modern:hover {
      background: var(--gradient-blue);
      color: white;
      border-color: transparent;
    }
    
    .btn-secondary-modern {
      background: #6c757d;
      color: white;
      border: none;
    }
    
    .btn-secondary-modern:hover {
      background: #5a6268;
      transform: translateY(-2px);
    }
    
    .content-card {
      border: none;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.1);
      background: white;
    }
    
    .form-control-modern {
      border: 2px solid #e0e6ed;
      border-radius: 12px;
      padding: 0.75rem 1rem;
      font-size: 1rem;
      transition: all 0.3s ease;
    }
    
    .form-control-modern:focus {
      border-color: var(--primary-blue);
      box-shadow: 0 0 0 0.2rem rgba(0, 102, 204, 0.15);
    }
    
    .alert-modern {
      border: none;
      border-radius: 15px;
      padding: 1rem 1.25rem;
      animation: slideIn 0.5s ease;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    
    .alert-danger-modern {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
      color: white;
    }
    
    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .result-card {
      border: none;
      border-radius: 20px;
      background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
      box-shadow: 0 8px 30px rgba(0,0,0,0.08);
      animation: slideIn 0.5s ease;
      overflow: hidden;
    }
    
    .result-header {
      background: var(--gradient-blue);
      color: white;
      padding: 1.5rem;
      border-radius: 20px 20px 0 0;
    }
    
    .info-box {
      background: white;
      border: 2px solid #e0e6ed;
      border-radius: 15px;
      padding: 1rem;
      transition: all 0.3s ease;
    }
    
    .info-box:hover {
      border-color: var(--primary-blue);
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(0, 102, 204, 0.1);
    }
    
    .info-box-label {
      color: #6c757d;
      font-size: 0.85rem;
      font-weight: 600;
      text-transform: uppercase;
      margin-bottom: 0.25rem;
    }
    
    .info-box-value {
      color: #212529;
      font-size: 1.1rem;
      font-weight: 600;
    }
    
    .nota-circle {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      margin: 0 auto;
      font-size: 2rem;
      font-weight: 700;
      border: 5px solid;
      animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
      0%, 100% { transform: scale(1); }
      50% { transform: scale(1.05); }
    }
    
    .nota-circle.aprobado {
      background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      color: white;
      border-color: #11998e;
    }
    
    .nota-circle.reprobado {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
      color: white;
      border-color: #ff6b6b;
    }
    
    .nota-label {
      font-size: 0.7rem;
      font-weight: 600;
      text-transform: uppercase;
      margin-top: 0.25rem;
    }
    
    .badge-modern {
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-weight: 600;
      font-size: 0.85rem;
    }
    
    .badge-tipo {
      background: var(--gradient-blue);
      color: white;
    }
    
    .badge-periodo {
      background: #6c757d;
      color: white;
    }
    
    .estado-badge {
      padding: 0.75rem 1.5rem;
      border-radius: 15px;
      font-size: 1.1rem;
      font-weight: 700;
      display: inline-block;
      margin-top: 0.5rem;
    }
    
    .estado-aprobado {
      background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      color: white;
      box-shadow: 0 5px 20px rgba(17, 153, 142, 0.3);
    }
    
    .estado-reprobado {
      background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
      color: white;
      box-shadow: 0 5px 20px rgba(255, 107, 107, 0.3);
    }
    
    .search-section {
      background: linear-gradient(135deg, rgba(0, 102, 204, 0.05) 0%, rgba(0, 76, 153, 0.05) 100%);
      border-radius: 15px;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
    }
    
    .icon-badge {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
    }
  </style>
</head>
<body>

  <div class="container py-4">

    <!-- Tarjeta cabecera -->
    <div class="card header-card mb-4">
      <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
          <div class="logo-container">
            <div class="logo-wrapper">
              <img src="logo-istg.png" alt="ISTG" onerror="this.style.display='none';">
            </div>
            <div>
              <h1 class="main-title">
                <i class="bi bi-search me-2"></i>
                Consulta de Graduados
              </h1>
              <p class="subtitle">
                <i class="bi bi-building me-1"></i>
                Instituto Superior Tecnológico Guayaquil
              </p>
            </div>
          </div>

          <div class="d-flex gap-2 flex-wrap">
            <a href="menu.php" class="btn btn-outline-modern btn-modern">
              <i class="bi bi-list me-1"></i>
              Volver al menú
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Tarjeta de contenido -->
    <div class="card content-card">
      <div class="card-body p-4">

        <!-- Formulario de consulta -->
        <div class="search-section">
          <form method="post" action="index.php" autocomplete="off">
            <div class="row align-items-end g-3">
              <div class="col-md-8">
                <label class="form-label fw-semibold">
                  <i class="bi bi-card-text me-2"></i>
                  Número de Cédula
                </label>
                <input
                  type="text"
                  name="cedula"
                  class="form-control form-control-modern"
                  placeholder="Ingrese 10 dígitos"
                  autocomplete="off"
                  maxlength="10"
                  value="<?php echo htmlspecialchars($cedula); ?>"
                  required
                >
              </div>
              <div class="col-md-4">
                <button type="submit" class="btn btn-primary-modern btn-modern w-100 py-2">
                  <i class="bi bi-search me-2"></i>
                  Consultar
                </button>
              </div>
            </div>
          </form>
        </div>

        <!-- Mensaje de error -->
        <?php if ($mensajeError): ?>
          <div class="alert alert-danger-modern alert-modern">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <span><?php echo htmlspecialchars($mensajeError); ?></span>
          </div>
        <?php endif; ?>

        <!-- Resultado -->
        <?php if ($resultado): ?>
          <?php
            $nota = (float)$resultado["nota_final"];
            $aprobado = $nota >= 7;
            $textoEstado = $aprobado ? "APROBADO" : "REPROBADO";
            $claseNota = $aprobado ? "aprobado" : "reprobado";
            $claseEstado = $aprobado ? "estado-aprobado" : "estado-reprobado";
            $tipoGrad = $resultado["tipo_graduacion"] ?? "Complexivo";
          ?>

          <div class="result-card mt-4">
            <div class="result-header">
              <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                  <h4 class="mb-1">
                    <i class="bi bi-person-circle me-2"></i>
                    <?php echo htmlspecialchars($resultado["estudiante"]); ?>
                  </h4>
                  <p class="mb-0 opacity-75">
                    <i class="bi bi-card-text me-1"></i>
                    Cédula: <?php echo htmlspecialchars($resultado["cedula"]); ?>
                  </p>
                </div>
                <div class="d-flex gap-2">
                  <span class="badge-modern badge-tipo">
                    <i class="bi bi-<?php echo $tipoGrad === 'Tesis' ? 'journal-bookmark' : 'file-earmark-text'; ?> me-1"></i>
                    <?php echo htmlspecialchars($tipoGrad); ?>
                  </span>
                  <span class="badge-modern badge-periodo">
                    <i class="bi bi-calendar-event me-1"></i>
                    <?php echo htmlspecialchars($resultado["periodo"]); ?>
                  </span>
                </div>
              </div>
            </div>

            <div class="card-body p-4">
              <div class="row g-4">
                <!-- Información de la carrera -->
                <div class="col-md-7">
                  <div class="info-box h-100">
                    <div class="icon-badge" style="background: linear-gradient(135deg, #0066cc 0%, #004c99 100%); color: white;">
                      <i class="bi bi-book"></i>
                    </div>
                    <div class="info-box-label">
                      <i class="bi bi-mortarboard me-1"></i>
                      Carrera
                    </div>
                    <div class="info-box-value">
                      <?php echo htmlspecialchars($resultado["carrera"]); ?>
                    </div>
                  </div>
                </div>

                <!-- Nota y estado -->
                <div class="col-md-5">
                  <div class="info-box text-center h-100">
                    <div class="nota-circle <?php echo $claseNota; ?>">
                      <div><?php echo number_format($nota, 2); ?></div>
                      <div class="nota-label">Nota Final</div>
                    </div>
                    <div class="estado-badge <?php echo $claseEstado; ?> mt-3">
                      <i class="bi bi-<?php echo $aprobado ? 'check-circle' : 'x-circle'; ?>-fill me-2"></i>
                      <?php echo $textoEstado; ?>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Información adicional -->
              <div class="alert alert-light border-0 mt-4 mb-0" style="border-radius: 15px; background: rgba(0, 102, 204, 0.05);">
                <div class="d-flex align-items-center">
                  <i class="bi bi-info-circle-fill text-primary me-2 fs-5"></i>
                  <small class="text-muted mb-0">
                    La información mostrada corresponde al registro académico oficial del
                    Instituto Superior Tecnológico Guayaquil.
                  </small>
                </div>
              </div>

              <!-- Botones de acción -->
              <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="index.php" class="btn btn-primary-modern btn-modern">
                  <i class="bi bi-arrow-clockwise me-2"></i>
                  Nueva consulta
                </a>
                <a href="certificado.php?cedula=<?php echo urlencode($resultado['cedula']); ?>" 
                   target="_blank" 
                   class="btn btn-outline-modern btn-modern">
                  <i class="bi bi-file-earmark-pdf me-2"></i>
                  Ver Certificado
                </a>
                <?php if (isset($_SESSION["admin_id"])): ?>
                  <a href="admin.php" class="btn btn-secondary-modern btn-modern">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Sistema de notas Marketing
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <!-- Botones cuando hay error pero no resultado -->
        <?php if ($mensajeError && !$resultado): ?>
          <div class="mt-4 d-flex flex-wrap gap-2">
            <a href="index.php" class="btn btn-primary-modern btn-modern">
              <i class="bi bi-arrow-clockwise me-2"></i>
              Nueva consulta
            </a>
            <?php if (isset($_SESSION["admin_id"])): ?>
              <a href="admin.php" class="btn btn-outline-modern btn-modern">
                <i class="bi bi-speedometer2 me-2"></i>
                Sistema de notas Marketing
              </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>

      </div>
    </div>

    <!-- Footer informativo -->
    <div class="text-center mt-4">
      <p class="text-muted mb-0">
        <i class="bi bi-shield-check me-1"></i>
        Sistema de consulta segura | ISTG © <?php echo date('Y'); ?>
      </p>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Auto-dismiss alert después de 5 segundos
    const alert = document.querySelector('.alert-modern');
    if (alert) {
      setTimeout(() => {
        alert.style.animation = 'fadeOut 0.5s ease';
        setTimeout(() => alert.remove(), 500);
      }, 5000);
    }
    
    // Validación de solo números en el input de cédula
    const cedulaInput = document.querySelector('input[name="cedula"]');
    if (cedulaInput) {
      cedulaInput.addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
      });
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