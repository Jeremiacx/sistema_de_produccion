<?php
include_once '../config/database.php';
include_once '../includes/header.php';

$database = new Database();
$db = $database->getConnection();
$carreras = $db->query("SELECT * FROM carreras")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between mb-4">
    <h2>Carreras Ofertadas</h2>
    <a href="registrar.php" class="btn btn-primary">Añadir Carrera</a>
</div>

<div class="row">
    <?php foreach($carreras as $c): ?>
    <div class="col-md-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                    Código: <?php echo $c['codigo']; ?>
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $c['nombre']; ?></div>
                <p class="text-muted mt-2 small">Duración: <?php echo $c['duracion_semestres']; ?> semestres</p>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php include_once '../includes/footer.php'; ?>