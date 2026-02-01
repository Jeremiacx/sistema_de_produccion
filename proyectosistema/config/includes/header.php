<?php
session_start();
if(!isset($_SESSION['user_id']) && basename($_SERVER['PHP_SELF']) != 'login.php'){
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Inscripción</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php if(isset($_SESSION['user_id'])): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="../dashboard.php">UniSystem</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="../estudiantes/consultar.php">Estudiantes</a></li>
        <li class="nav-item"><a class="nav-link" href="../carreras/gestionar.php">Carreras</a></li>
        <li class="nav-item"><a class="nav-link" href="../inscripciones/consultar.php">Inscripciones</a></li>
      </ul>
      <span class="navbar-text text-white">Hola, <?php echo $_SESSION['user_nombre']; ?> | </span>
      <a href="../logout.php" class="btn btn-sm btn-light ms-2">Salir</a>
    </div>
  </div>
</nav>
<div class="container mt-4">
<?php endif; ?>