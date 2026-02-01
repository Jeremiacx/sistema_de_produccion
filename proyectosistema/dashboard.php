<?php
include_once 'includes/header.php';
include_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Consultas rápidas para los contadores
$total_estudiantes = $db->query("SELECT count(*) FROM estudiantes")->fetchColumn();
$total_carreras = $db->query("SELECT count(*) FROM carreras")->fetchColumn();
$total_inscritos = $db->query("SELECT count(*) FROM inscripciones")->fetchColumn();
?>

<div class="row text-center">
    <div class="col-md-4">
        <div class="card bg-primary text-white p-4">
            <h3>Estudiantes</h3>
            <p class="display-4"><?php echo $total_estudiantes; ?></p>
            <a href="estudiantes/consultar.php" class="btn btn-light btn-sm">Ver todos</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white p-4">
            <h3>Carreras</h3>
            <p class="display-4"><?php echo $total_carreras; ?></p>
            <a href="carreras/gestionar.php" class="btn btn-light btn-sm">Gestionar</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-dark p-4">
            <h3>Inscripciones</h3>
            <p class="display-4"><?php echo $total_inscritos; ?></p>
            <a href="inscripciones/consultar.php" class="btn btn-outline-dark btn-sm">Ver Reporte</a>
        </div>
    </div>
</div>

<div class="mt-5">
    <h4>Acciones Rápidas</h4>
    <hr>
    <a href="inscripciones/registrar.php" class="btn btn-lg btn-danger">Nueva Inscripción Directa</a>
    <a href="estudiantes/registrar.php" class="btn btn-lg btn-secondary">Cargar Nuevo Estudiante</a>
</div>

<?php include_once 'includes/footer.php'; ?>