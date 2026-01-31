<?php
require_once "auth_check.php";
require_once "config.php";

$nuevoUsuario = "";
$nuevoNombre = "";
$nuevoRol = "docente";
$usuarioMensaje = "";
$usuarioError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["crear_usuario"])) {
    $nuevoUsuario = trim($_POST["nuevo_usuario"] ?? "");
    $nuevoNombre = trim($_POST["nuevo_nombre"] ?? "");
    $nuevoRol = trim($_POST["nuevo_rol"] ?? "docente");
    $nuevoPassword = trim($_POST["nuevo_password"] ?? "");

    if ($nuevoUsuario === "" || $nuevoNombre === "" || $nuevoPassword === "") {
        $usuarioError = "Complete usuario, nombre y contraseña.";
    } elseif (!in_array($nuevoRol, ["docente", "estudiante"], true)) {
        $usuarioError = "Rol inválido.";
    } else {
        $stmtCheck = $mysqli->prepare("SELECT id FROM usuarios WHERE usuario = ? LIMIT 1");
        $stmtCheck->bind_param("s", $nuevoUsuario);
        $stmtCheck->execute();
        $resCheck = $stmtCheck->get_result();

        if ($resCheck->fetch_assoc()) {
            $usuarioError = "Ya existe un usuario con ese nombre.";
        } else {
            $hash = password_hash($nuevoPassword, PASSWORD_BCRYPT);
            $stmt = $mysqli->prepare("
                INSERT INTO usuarios (usuario, password_hash, nombre, rol)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->bind_param("ssss", $nuevoUsuario, $hash, $nuevoNombre, $nuevoRol);
            if ($stmt->execute()) {
                $usuarioMensaje = "Usuario creado correctamente.";
                $nuevoUsuario = "";
                $nuevoNombre = "";
                $nuevoRol = "docente";
            } else {
                $usuarioError = "Error al crear el usuario.";
            }
            $stmt->close();
        }
        $stmtCheck->close();
    }
}

$usuariosSistema = [];
$resultUsuarios = $mysqli->query("SELECT usuario, nombre, rol, creado_en FROM usuarios ORDER BY rol, nombre");
if ($resultUsuarios) {
    while ($fila = $resultUsuarios->fetch_assoc()) {
        $usuariosSistema[] = $fila;
    }
    $resultUsuarios->free();
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Usuarios - Sistema de notas Marketing</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .navbar-modern {
      background: linear-gradient(135deg, #0066cc 0%, #004c99 100%) !important;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .card-modern {
      border: none;
      border-radius: 20px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    }
    .card-header-modern {
      background: linear-gradient(135deg, #0066cc 0%, #004c99 100%);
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
      background: linear-gradient(135deg, #0066cc 0%, #004c99 100%);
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
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark navbar-modern mb-4">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold d-flex align-items-center" href="admin.php">
        <img src="logo-istg.png" alt="ISTG" style="height: 35px; width: auto; margin-right: 10px;" onerror="this.style.display='none';">
        <span>
          <i class="bi bi-mortarboard-fill me-2"></i>
          Sistema de notas Marketing
        </span>
      </a>
      <div class="d-flex gap-2">
        <a href="menu.php" class="btn btn-light btn-sm rounded-pill px-3">
          <i class="bi bi-list me-1"></i>
          Menú
        </a>
        <a href="admin.php" class="btn btn-outline-light btn-sm rounded-pill px-3">
          <i class="bi bi-arrow-left me-1"></i>
          Volver
        </a>
      </div>
    </div>
  </nav>

  <div class="container mb-5">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="card card-modern">
          <div class="card-header-modern">
            <h5 class="mb-0 fw-bold">
              <i class="bi bi-people me-2"></i>
              Usuarios del sistema
            </h5>
          </div>
          <div class="card-body p-4">
            <?php if ($usuarioError): ?>
              <div class="alert alert-danger d-flex align-items-center">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                <?php echo htmlspecialchars($usuarioError); ?>
              </div>
            <?php endif; ?>

            <?php if ($usuarioMensaje): ?>
              <div class="alert alert-success d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?php echo htmlspecialchars($usuarioMensaje); ?>
              </div>
            <?php endif; ?>

            <form method="post" action="usuarios.php" autocomplete="off">
              <div class="mb-3">
                <label class="form-label fw-semibold">Usuario</label>
                <input
                  type="text"
                  name="nuevo_usuario"
                  class="form-control form-control-modern"
                  placeholder="Usuario"
                  value="<?php echo htmlspecialchars($nuevoUsuario); ?>"
                >
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Nombre</label>
                <input
                  type="text"
                  name="nuevo_nombre"
                  class="form-control form-control-modern"
                  placeholder="Nombre completo"
                  value="<?php echo htmlspecialchars($nuevoNombre); ?>"
                >
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Contraseña</label>
                <input
                  type="password"
                  name="nuevo_password"
                  class="form-control form-control-modern"
                  placeholder="Contraseña"
                >
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Rol</label>
                <select name="nuevo_rol" class="form-select form-control-modern">
                  <option value="docente" <?php echo $nuevoRol === 'docente' ? 'selected' : ''; ?>>Docente</option>
                  <option value="estudiante" <?php echo $nuevoRol === 'estudiante' ? 'selected' : ''; ?>>Estudiante</option>
                </select>
              </div>
              <button type="submit" name="crear_usuario" class="btn btn-gradient w-100">
                <i class="bi bi-person-plus me-1"></i>
                Crear usuario
              </button>
            </form>

            <div class="mt-4">
              <h6 class="fw-semibold mb-2">Listado rápido</h6>
              <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                  <thead>
                    <tr>
                      <th>Usuario</th>
                      <th>Nombre</th>
                      <th>Rol</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (empty($usuariosSistema)): ?>
                      <tr>
                        <td colspan="3" class="text-center text-muted py-3">
                          No hay usuarios creados.
                        </td>
                      </tr>
                    <?php else: ?>
                      <?php foreach ($usuariosSistema as $u): ?>
                        <tr>
                          <td><?php echo htmlspecialchars($u["usuario"]); ?></td>
                          <td><?php echo htmlspecialchars($u["nombre"]); ?></td>
                          <td><?php echo htmlspecialchars(ucfirst($u["rol"])); ?></td>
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
  </div>
</body>
</html>
