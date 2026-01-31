<?php
session_start();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Acerca de - Sistema de notas Marketing</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card-modern {
      border: none;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    }
    .badge-tech {
      background: linear-gradient(135deg, #0066cc 0%, #004c99 100%);
      color: white;
      border-radius: 999px;
      padding: 6px 12px;
      font-weight: 600;
      margin: 4px;
      display: inline-block;
      font-size: 0.85rem;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card card-modern">
          <div class="card-body p-4 p-md-5">
            <div class="d-flex align-items-center mb-3">
              <div class="me-3">
                <i class="bi bi-info-circle-fill fs-2 text-primary"></i>
              </div>
              <div>
                <h4 class="mb-0">Acerca del sistema</h4>
                <small class="text-muted">Sistema de notas Marketing</small>
              </div>
            </div>

            <p class="mb-3">
              Este sistema permite gestionar y consultar calificaciones de estudiantes del
              área de Marketing del Instituto Superior Tecnológico Guayaquil. Incluye registro
              de graduados, filtrado por período, generación de certificados y administración
              de usuarios con roles.
            </p>

            <h6 class="fw-semibold mt-4">Tecnologías implementadas</h6>
            <div class="mb-3">
              <span class="badge-tech">PHP</span>
              <span class="badge-tech">MySQL</span>
              <span class="badge-tech">Bootstrap 5</span>
              <span class="badge-tech">Dompdf</span>
              <span class="badge-tech">HTML/CSS</span>
              <span class="badge-tech">JavaScript</span>
            </div>

            <h6 class="fw-semibold mt-4">Módulos principales</h6>
            <ul class="mb-4">
              <li>Consulta pública por cédula.</li>
              <li>Panel administrativo de graduados.</li>
              <li>Gestión de usuarios (docentes y estudiantes).</li>
              <li>Certificados en PDF con verificación.</li>
              <li>Filtros por tipo y período académico.</li>
            </ul>

            <div class="text-center">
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
