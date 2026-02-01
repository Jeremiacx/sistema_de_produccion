<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Definir si el usuario está logueado
$is_logged = isset($_SESSION['user_id']);
$user_name = $is_logged ? $_SESSION['user_nombre'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Inscripción</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .navbar { margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<?php if($is_logged): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="../dashboard.php">🏫 Institución Pública</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-content="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="../estudiantes/consultar.php">Estudiantes</a></li>
        <li class="nav-item"><a class="nav-link" href="../inscripciones/consultar.php">Inscripciones</a></li>
        <?php if($_SESSION['user_rol'] == 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="../usuarios/gestionar.php">Usuarios</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex align-items-center">
        <span class="navbar-text text-white me-3">
            Bienvenido, <strong><?php echo htmlspecialchars($user_name); ?></strong>
        </span>
        <a href="../logout.php" class="btn btn-outline-danger btn-sm">Cerrar Sesión</a>
      </div>
    </div>
  </div>
</nav>
<div class="container">
<?php endif; ?>