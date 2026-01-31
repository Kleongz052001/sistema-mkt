<?php
require_once "auth_check.php";
require_once "config.php";

// Si NO está logueado → mandar a login
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

header("Expires: Tue, 01 Jan 2000 00:00:00 GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$mensaje = "";
$mensajeError = "";

// Mensajes vía GET después de redirecciones (PRG)
if (isset($_GET["msg"])) {
    switch ($_GET["msg"]) {
        case "ok_guardado":
            $mensaje = "Registro creado correctamente.";
            break;
        case "ok_actualizado":
            $mensaje = "Registro actualizado correctamente.";
            break;
        case "ok_eliminado":
            $mensaje = "Registro eliminado correctamente.";
            break;
    }
}

// Validación simple: cédula = 10 dígitos
function cedula_valida($cedula) {
    return preg_match("/^\d{10}$/", $cedula);
}

/* ─────────────────────────────
   GUARDAR (crear / actualizar)
   ───────────────────────────── */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["guardar"])) {
    $id         = isset($_POST["id"]) ? intval($_POST["id"]) : 0;
    $cedula     = trim($_POST["cedula"] ?? "");
    $estudiante = trim($_POST["estudiante"] ?? "");
    $carrera    = trim($_POST["carrera"] ?? "");
    $nota_final = trim($_POST["nota_final"] ?? "");
    $periodo    = trim($_POST["periodo"] ?? "");
    $tipo_graduacion = trim($_POST["tipo_graduacion"] ?? "Complexivo");

    if ($cedula === "" || $estudiante === "" || $carrera === "" || $nota_final === "" || $periodo === "") {
        $mensajeError = "Por favor complete todos los campos.";
    } elseif (!cedula_valida($cedula)) {
        $mensajeError = "La cédula debe tener exactamente 10 dígitos numéricos.";
    } elseif (!is_numeric($nota_final) || $nota_final < 0 || $nota_final > 10) {
        $mensajeError = "La nota final debe ser un número entre 0 y 10.";
    } else {
        $nota_final = floatval($nota_final);

        if ($id > 0) {
            // Actualizar
            $stmt = $mysqli->prepare("
                UPDATE graduados
                SET cedula = ?, estudiante = ?, carrera = ?, nota_final = ?, periodo = ?, tipo_graduacion = ?
                WHERE id = ?
            ");
            $stmt->bind_param("sssdssi", $cedula, $estudiante, $carrera, $nota_final, $periodo, $tipo_graduacion, $id);
            if ($stmt->execute()) {
                header("Location: admin.php?msg=ok_actualizado");
                exit;
            } else {
                $mensajeError = "Error al actualizar el registro.";
            }
            $stmt->close();
        } else {
            // Nuevo registro: verificar que no exista la cédula
            $stmtCheck = $mysqli->prepare("SELECT id FROM graduados WHERE cedula = ? LIMIT 1");
            $stmtCheck->bind_param("s", $cedula);
            $stmtCheck->execute();
            $resCheck = $stmtCheck->get_result();

            if ($resCheck->fetch_assoc()) {
                $mensajeError = "Ya existe un graduado con esa cédula.";
            } else {
                $stmt = $mysqli->prepare("
                    INSERT INTO graduados (cedula, estudiante, carrera, nota_final, periodo, tipo_graduacion)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->bind_param("sssdss", $cedula, $estudiante, $carrera, $nota_final, $periodo, $tipo_graduacion);
                if ($stmt->execute()) {
                    header("Location: admin.php?msg=ok_guardado");
                    exit;
                } else {
                    $mensajeError = "Error al insertar el registro.";
                }
                $stmt->close();
            }

            $stmtCheck->close();
        }
    }
}

/* ─────────────────────────────
   ELIMINAR
   ───────────────────────────── */
if (isset($_GET["eliminar"])) {
    $idEliminar = intval($_GET["eliminar"]);
    if ($idEliminar > 0) {
        $stmt = $mysqli->prepare("DELETE FROM graduados WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $idEliminar);
        if ($stmt->execute()) {
            header("Location: admin.php?msg=ok_eliminado");
            exit;
        } else {
            $mensajeError = "No se pudo eliminar el registro.";
        }
        $stmt->close();
    }
}

/* ─────────────────────────────
   CARGAR DATOS PARA EDICIÓN
   ───────────────────────────── */
$editando     = false;
$idEdicion    = 0;
$cedulaEd     = "";
$estudianteEd = "";
$carreraEd    = "Tecnología Superior en Marketing";
$notaEd       = "";
$periodoEd    = "";
$tipoEd       = "Complexivo";

if (isset($_GET["editar"])) {
    $idEdicion = intval($_GET["editar"]);
    if ($idEdicion > 0) {
        $stmt = $mysqli->prepare("SELECT * FROM graduados WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $idEdicion);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $editando     = true;
            $cedulaEd     = $row["cedula"];
            $estudianteEd = $row["estudiante"];
            $carreraEd    = $row["carrera"];
            $notaEd       = $row["nota_final"];
            $periodoEd    = $row["periodo"];
            $tipoEd       = $row["tipo_graduacion"] ?? "Complexivo";
        }
        $stmt->close();
    }
}

/* ─────────────────────────────
   LISTAR TODOS LOS GRADUADOS
   ───────────────────────────── */
/* ─────────────────────────────
   FILTRO DE BÚSQUEDA
   ───────────────────────────── */
$filtroTipo = "";
$filtroBusqueda = "";
$filtroPeriodo = "";

if (isset($_GET["filtro_tipo"])) {
    $filtroTipo = trim($_GET["filtro_tipo"]);
}

if (isset($_GET["busqueda"])) {
    $filtroBusqueda = trim($_GET["busqueda"]);
}

if (isset($_GET["filtro_periodo"])) {
    $filtroPeriodo = trim($_GET["filtro_periodo"]);
}

/* ─────────────────────────────
   LISTAR TODOS LOS GRADUADOS CON FILTROS
   ───────────────────────────── */
$listaGraduados = [];
$whereConditions = [];
$params = [];
$types = "";

if ($filtroTipo !== "") {
    $whereConditions[] = "tipo_graduacion = ?";
    $params[] = $filtroTipo;
    $types .= "s";
}

if ($filtroPeriodo !== "") {
    $whereConditions[] = "periodo = ?";
    $params[] = $filtroPeriodo;
    $types .= "s";
}

if ($filtroBusqueda !== "") {
    $whereConditions[] = "(estudiante LIKE ? OR cedula LIKE ?)";
    $searchTerm = "%" . $filtroBusqueda . "%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}

$sql = "SELECT * FROM graduados";
if (!empty($whereConditions)) {
    $sql .= " WHERE " . implode(" AND ", $whereConditions);
}
$sql .= " ORDER BY estudiante ASC";

if (!empty($params)) {
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($fila = $result->fetch_assoc()) {
        $listaGraduados[] = $fila;
    }
    $stmt->close();
} else {
    $result = $mysqli->query($sql);
    if ($result) {
        while ($fila = $result->fetch_assoc()) {
            $listaGraduados[] = $fila;
        }
        $result->free();
    }
}

// Contar totales por tipo
$totalComplexivo = 0;
$totalTesis = 0;
$resultStats = $mysqli->query("SELECT tipo_graduacion, COUNT(*) as total FROM graduados GROUP BY tipo_graduacion");
if ($resultStats) {
    while ($row = $resultStats->fetch_assoc()) {
        if ($row['tipo_graduacion'] === 'Complexivo') {
            $totalComplexivo = $row['total'];
        } elseif ($row['tipo_graduacion'] === 'Tesis') {
            $totalTesis = $row['total'];
        }
    }
    $resultStats->free();
}

// Periodos disponibles para filtro
$periodosDisponibles = [];
$resultPeriodos = $mysqli->query("SELECT DISTINCT periodo FROM graduados ORDER BY periodo DESC");
if ($resultPeriodos) {
    while ($row = $resultPeriodos->fetch_assoc()) {
        $periodosDisponibles[] = $row["periodo"];
    }
    $resultPeriodos->free();
}

?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Sistema de notas Marketing</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  
  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #0066cc 0%, #004c99 100%);
      --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
      --danger-gradient: linear-gradient(135deg, #ee0979 0%, #ff6a00 100%);
    }
    
    body {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .navbar-modern {
      background: var(--primary-gradient) !important;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      backdrop-filter: blur(10px);
    }
    
    .card-modern {
      border: none;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      overflow: hidden;
    }
    
    .card-modern:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 50px rgba(0,0,0,0.12);
    }
    
    .card-header-modern {
      background: var(--primary-gradient);
      color: white;
      padding: 1.5rem;
      border: none;
    }
    
    .form-control-modern {
      border-radius: 12px;
      border: 2px solid #e0e6ed;
      padding: 0.75rem 1rem;
      transition: all 0.3s ease;
    }
    
    .form-control-modern:focus {
      border-color: #0066cc;
      box-shadow: 0 0 0 0.2rem rgba(0, 102, 204, 0.15);
    }
    
    .btn-gradient {
      background: var(--primary-gradient);
      border: none;
      color: white;
      padding: 0.75rem 2rem;
      border-radius: 12px;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .btn-gradient:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 25px rgba(0, 102, 204, 0.4);
      color: white;
    }
    
    .btn-outline-modern {
      border: 2px solid #0066cc;
      color: #0066cc;
      border-radius: 12px;
      padding: 0.5rem 1.5rem;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    
    .btn-outline-modern:hover {
      background: var(--primary-gradient);
      color: white;
      border-color: transparent;
    }
    
    .table-modern {
      border-radius: 15px;
      overflow: hidden;
    }
    
    .table-modern thead {
      background: linear-gradient(135deg, #0066cc 0%, #004c99 100%);
      color: white;
    }
    
    .table-modern tbody tr {
      transition: all 0.3s ease;
    }
    
    .table-modern tbody tr:hover {
      background-color: #f8f9ff;
      transform: scale(1.01);
    }
    
    .badge-modern {
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-weight: 600;
    }
    
    .alert-modern {
      border: none;
      border-radius: 15px;
      padding: 1rem 1.5rem;
      animation: slideInDown 0.5s ease;
    }
    
    @keyframes slideInDown {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .action-btn {
      padding: 0.4rem 1rem;
      border-radius: 10px;
      font-size: 0.85rem;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    
    .action-btn:hover {
      transform: scale(1.05);
    }
    
    .stats-card {
      background: white;
      border-radius: 15px;
      padding: 1rem;
      text-align: center;
      box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    }
    
    .icon-circle {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1rem;
      font-size: 1.5rem;
    }
    
    .logo-navbar {
      height: 35px;
      width: auto;
      margin-right: 10px;
      object-fit: contain;
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-modern mb-4">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="admin.php">
      <img src="logo-istg.png" alt="ISTG" class="logo-navbar" onerror="this.style.display='none';">
      <span>
        <i class="bi bi-mortarboard-fill me-2"></i>
        Sistema de notas Marketing
      </span>
    </a>
    <div class="d-flex align-items-center gap-2">
      <a href="menu.php" class="btn btn-light btn-sm rounded-pill px-3">
        <i class="bi bi-list me-1"></i>
        Menú
      </a>
      <span class="text-light d-none d-sm-inline me-2">
        <i class="bi bi-person-circle me-1"></i>
        <?php echo htmlspecialchars($_SESSION["admin_name"] ?? "Admin"); ?>
      </span>
      <a href="logout.php" class="btn btn-outline-light btn-sm rounded-pill px-3">
        <i class="bi bi-box-arrow-right me-1"></i>
        Salir
      </a>
    </div>
  </div>
</nav>

<div class="container mb-5">
  <!-- Estadísticas rápidas -->
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="stats-card">
        <div class="icon-circle" style="background: linear-gradient(135deg, #0066cc 0%, #004c99 100%);">
          <i class="bi bi-people-fill text-white"></i>
        </div>
        <h3 class="fw-bold mb-0"><?php echo count($listaGraduados); ?></h3>
        <p class="text-muted mb-0">Total Graduados</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card">
        <div class="icon-circle" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
          <i class="bi bi-file-earmark-text-fill text-white"></i>
        </div>
        <h3 class="fw-bold mb-0"><?php echo $totalComplexivo; ?></h3>
        <p class="text-muted mb-0">Complexivo</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card">
        <div class="icon-circle" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
          <i class="bi bi-journal-bookmark-fill text-white"></i>
        </div>
        <h3 class="fw-bold mb-0"><?php echo $totalTesis; ?></h3>
        <p class="text-muted mb-0">Tesis</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stats-card">
        <div class="icon-circle" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
          <i class="bi bi-star-fill text-white"></i>
        </div>
        <h3 class="fw-bold mb-0">
          <?php 
          $promedioTotal = 0;
          if (count($listaGraduados) > 0) {
              $sumaNotas = array_sum(array_column($listaGraduados, 'nota_final'));
              $promedioTotal = $sumaNotas / count($listaGraduados);
          }
          echo number_format($promedioTotal, 1);
          ?>
        </h3>
        <p class="text-muted mb-0">Promedio</p>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- FORMULARIO -->
    <div class="col-lg-4">
      <div class="card card-modern">
        <div class="card-header-modern">
          <h5 class="mb-0 fw-bold">
            <i class="bi bi-<?php echo $editando ? 'pencil-square' : 'plus-circle'; ?> me-2"></i>
            <?php echo $editando ? "Editar graduado" : "Nuevo graduado"; ?>
          </h5>
        </div>
        <div class="card-body p-4">

          <?php if ($mensajeError): ?>
            <div class="alert alert-danger alert-modern d-flex align-items-center">
              <i class="bi bi-exclamation-circle-fill me-2"></i>
              <?php echo htmlspecialchars($mensajeError); ?>
            </div>
          <?php endif; ?>

          <?php if ($mensaje): ?>
            <div class="alert alert-success alert-modern d-flex align-items-center">
              <i class="bi bi-check-circle-fill me-2"></i>
              <?php echo htmlspecialchars($mensaje); ?>
            </div>
          <?php endif; ?>

          <form method="post" action="admin.php" autocomplete="off">
            <input type="hidden" name="id" value="<?php echo (int)$idEdicion; ?>">

            <div class="mb-3">
              <label class="form-label fw-semibold">
                <i class="bi bi-card-text me-1"></i>
                Cédula
              </label>
              <input
                type="text"
                name="cedula"
                class="form-control form-control-modern"
                placeholder="Ingrese 10 dígitos"
                value="<?php echo htmlspecialchars($cedulaEd); ?>"
                maxlength="10"
              >
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">
                <i class="bi bi-person me-1"></i>
                Nombre completo
              </label>
              <input
                type="text"
                name="estudiante"
                class="form-control form-control-modern"
                placeholder="Nombres y apellidos"
                value="<?php echo htmlspecialchars($estudianteEd); ?>"
              >
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">
                <i class="bi bi-book me-1"></i>
                Carrera
              </label>
              <input
                type="text"
                name="carrera"
                class="form-control form-control-modern"
                value="<?php echo htmlspecialchars($carreraEd); ?>"
              >
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">
                <i class="bi bi-award me-1"></i>
                Tipo de Graduación
              </label>
              <select name="tipo_graduacion" class="form-select form-control-modern">
                <option value="Complexivo" <?php echo $tipoEd === 'Complexivo' ? 'selected' : ''; ?>>Complexivo</option>
                <option value="Tesis" <?php echo $tipoEd === 'Tesis' ? 'selected' : ''; ?>>Tesis</option>
              </select>
            </div>

            <div class="row">
              <div class="col-6 mb-3">
                <label class="form-label fw-semibold">
                  <i class="bi bi-star me-1"></i>
                  Nota final
                </label>
                <input
                  type="number"
                  step="0.01"
                  min="0"
                  max="10"
                  name="nota_final"
                  class="form-control form-control-modern"
                  placeholder="0-10"
                  value="<?php echo htmlspecialchars($notaEd); ?>"
                >
              </div>
              <div class="col-6 mb-3">
                <label class="form-label fw-semibold">
                  <i class="bi bi-calendar-event me-1"></i>
                  Período
                </label>
                <input
                  type="text"
                  name="periodo"
                  class="form-control form-control-modern"
                  placeholder="Ej: 2024-1"
                  value="<?php echo htmlspecialchars($periodoEd); ?>"
                >
              </div>
            </div>

            <div class="d-flex gap-2 mt-4">
              <button type="submit" name="guardar" class="btn btn-gradient flex-grow-1">
                <i class="bi bi-<?php echo $editando ? 'check-lg' : 'save'; ?> me-1"></i>
                <?php echo $editando ? "Actualizar" : "Guardar"; ?>
              </button>
              <?php if ($editando): ?>
                <a href="admin.php" class="btn btn-outline-modern">
                  <i class="bi bi-x-lg"></i>
                </a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>
      <div class="alert alert-info border-0 mt-3" style="border-radius: 15px;">
        <i class="bi bi-info-circle me-2"></i>
        <small>Los registros estarán disponibles en la consulta pública.</small>
      </div>

    </div>

    <!-- TABLA -->
    <div class="col-lg-8">
      <div class="card card-modern">
        <div class="card-header-modern d-flex justify-content-between align-items-center">
          <h5 class="mb-0 fw-bold">
            <i class="bi bi-list-ul me-2"></i>
            Lista de graduados
          </h5>
          <a href="reporte_graduados.php" target="_blank" class="btn btn-light btn-sm rounded-pill">
            <i class="bi bi-file-earmark-pdf me-1"></i>
            Exportar PDF
          </a>
        </div>
        
        <!-- Filtros de búsqueda -->
        <div class="card-body border-bottom">
          <form method="get" action="admin.php" class="row g-3">
            <div class="col-md-4">
              <div class="input-group">
                <span class="input-group-text bg-white">
                  <i class="bi bi-search"></i>
                </span>
                <input 
                  type="text" 
                  name="busqueda" 
                  class="form-control" 
                  placeholder="Buscar por nombre o cédula..."
                  value="<?php echo htmlspecialchars($filtroBusqueda); ?>"
                >
              </div>
            </div>
            <div class="col-md-3">
              <select name="filtro_tipo" class="form-select">
                <option value="">Todos los tipos</option>
                <option value="Complexivo" <?php echo $filtroTipo === 'Complexivo' ? 'selected' : ''; ?>>Complexivo</option>
                <option value="Tesis" <?php echo $filtroTipo === 'Tesis' ? 'selected' : ''; ?>>Tesis</option>
              </select>
            </div>
            <div class="col-md-3">
              <select name="filtro_periodo" class="form-select">
                <option value="">Todos los períodos</option>
                <?php foreach ($periodosDisponibles as $periodoDisponible): ?>
                  <option value="<?php echo htmlspecialchars($periodoDisponible); ?>" <?php echo $filtroPeriodo === $periodoDisponible ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($periodoDisponible); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <button type="submit" class="btn btn-gradient w-100">
                <i class="bi bi-funnel me-1"></i>
                Filtrar
              </button>
            </div>
          </form>
          <?php if ($filtroTipo !== "" || $filtroBusqueda !== "" || $filtroPeriodo !== ""): ?>
            <div class="mt-2">
              <a href="admin.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-x-circle me-1"></i>
                Limpiar filtros
              </a>
            </div>
          <?php endif; ?>
        </div>
        
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-modern mb-0 align-middle">
              <thead>
                <tr>
                  <th class="px-4 py-3">
                    <i class="bi bi-card-text me-1"></i>
                    Cédula
                  </th>
                  <th class="py-3">
                    <i class="bi bi-person me-1"></i>
                    Estudiante
                  </th>
                  <th class="py-3">
                    <i class="bi bi-award me-1"></i>
                    Tipo
                  </th>
                  <th class="py-3">
                    <i class="bi bi-star me-1"></i>
                    Nota
                  </th>
                  <th class="py-3">
                    <i class="bi bi-calendar-event me-1"></i>
                    Período
                  </th>
                  <th class="text-center py-3">
                    <i class="bi bi-gear me-1"></i>
                    Acciones
                  </th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($listaGraduados)): ?>
                  <tr>
                    <td colspan="6" class="text-center py-5">
                      <i class="bi bi-inbox display-4 text-muted d-block mb-2"></i>
                      <p class="text-muted">
                        <?php echo ($filtroTipo !== "" || $filtroBusqueda !== "") ? "No se encontraron resultados" : "No hay registros aún"; ?>
                      </p>
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($listaGraduados as $g): ?>
                    <tr>
                      <td class="px-4">
                        <span class="badge bg-light text-dark">
                          <?php echo htmlspecialchars($g["cedula"]); ?>
                        </span>
                      </td>
                      <td class="fw-semibold">
                        <?php echo htmlspecialchars($g["estudiante"]); ?>
                      </td>
                      <td>
                        <?php 
                        $tipoGrad = $g["tipo_graduacion"] ?? "Complexivo";
                        $colorTipo = $tipoGrad === "Tesis" ? "bg-info" : "bg-primary";
                        $iconoTipo = $tipoGrad === "Tesis" ? "journal-bookmark" : "file-earmark-text";
                        ?>
                        <span class="badge <?php echo $colorTipo; ?>">
                          <i class="bi bi-<?php echo $iconoTipo; ?> me-1"></i>
                          <?php echo htmlspecialchars($tipoGrad); ?>
                        </span>
                      </td>
                      <td>
                        <?php
                        $notaValor = (float)$g["nota_final"];
                        if ($notaValor >= 9) {
                            $claseNota = "bg-success";
                        } elseif ($notaValor >= 7) {
                            $claseNota = "bg-primary";
                        } elseif ($notaValor >= 5) {
                            $claseNota = "bg-warning";
                        } else {
                            $claseNota = "bg-danger";
                        }
                        ?>
                        <span class="badge badge-modern <?php echo $claseNota; ?>">
                          <?php echo number_format($g["nota_final"], 2); ?>
                        </span>
                      </td>
                      <td><?php echo htmlspecialchars($g["periodo"]); ?></td>
                      <td class="text-center px-3">
                        <div class="btn-group" role="group">
                          <a
                            href="admin.php?editar=<?php echo (int)$g['id']; ?>"
                            class="btn btn-sm btn-outline-primary action-btn"
                            title="Editar"
                          >
                            <i class="bi bi-pencil"></i>
                          </a>
                          <a
                            href="certificado.php?cedula=<?php echo urlencode($g['cedula']); ?>"
                            class="btn btn-sm btn-outline-success action-btn"
                            target="_blank"
                            title="Ver certificado"
                          >
                            <i class="bi bi-file-earmark-text"></i>
                          </a>
                          <a
                            href="admin.php?eliminar=<?php echo (int)$g['id']; ?>"
                            class="btn btn-sm btn-outline-danger action-btn"
                            onclick="return confirm('¿Seguro que desea eliminar este registro?');"
                            title="Eliminar"
                          >
                            <i class="bi bi-trash"></i>
                          </a>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<script>
// Prevenir caché del navegador
window.addEventListener('pageshow', function(event) {
    if (event.persisted) {
        window.location.reload();
    }
});

// Opcional: Deshabilitar botón atrás
history.pushState(null, null, location.href);
window.onpopstate = function() {
    history.pushState(null, null, location.href);
};
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Auto-dismiss alerts after 5 seconds
  setTimeout(() => {
    const alerts = document.querySelectorAll('.alert-modern');
    alerts.forEach(alert => {
      alert.style.animation = 'slideOutUp 0.5s ease';
      setTimeout(() => alert.remove(), 500);
    });
  }, 5000);
</script>
</body>
</html>