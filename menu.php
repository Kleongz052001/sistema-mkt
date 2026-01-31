<?php
session_start();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Menú - Sistema de notas Marketing</title>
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
    .btn-tile {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 16px;
      border-radius: 14px;
      border: 2px solid #e0e6ed;
      background: white;
      text-decoration: none;
      color: #212529;
      transition: all 0.3s ease;
    }
    .btn-tile:hover {
      border-color: #0066cc;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(0, 102, 204, 0.15);
    }
    .icon-circle {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #0066cc 0%, #004c99 100%);
      color: white;
      font-size: 1.25rem;
    }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="card card-modern">
          <div class="card-body p-4">
            <h4 class="mb-1">Menú principal</h4>
            <p class="text-muted mb-4">Sistema de notas Marketing</p>

            <div class="d-grid gap-3">
              <a href="index.php" class="btn-tile">
                <div class="icon-circle"><i class="bi bi-search"></i></div>
                <div>
                  <div class="fw-semibold">Consulta pública</div>
                  <small class="text-muted">Buscar estudiantes por cédula.</small>
                </div>
              </a>

              <a href="usuarios.php" class="btn-tile">
                <div class="icon-circle"><i class="bi bi-people"></i></div>
                <div>
                  <div class="fw-semibold">Gestión de usuarios</div>
                  <small class="text-muted">Crear docentes y estudiantes.</small>
                </div>
              </a>

              <a href="admin.php" class="btn-tile">
                <div class="icon-circle"><i class="bi bi-speedometer2"></i></div>
                <div>
                  <div class="fw-semibold">Panel administrativo</div>
                  <small class="text-muted">Administrar graduados.</small>
                </div>
              </a>
            </div>

            <div class="text-center mt-4">
              <a href="admin.php" class="text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i>
                Volver
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
