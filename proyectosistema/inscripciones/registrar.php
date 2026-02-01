<?php
include_once '../config/database.php';
include_once '../includes/header.php';

$database = new Database();
$db = $database->getConnection();

// Obtener listas para los select
$estudiantes = $db->query("SELECT id, nombres, apellidos, cedula FROM estudiantes")->fetchAll(PDO::FETCH_ASSOC);
$carreras = $db->query("SELECT id, nombre FROM carreras")->fetchAll(PDO::FETCH_ASSOC);

if ($_POST) {
    $sql = "INSERT INTO inscripciones (estudiante_id, carrera_id, fecha_inscripcion, semestre) VALUES (:est, :carr, NOW(), :semestre)";
    $stmt = $db->prepare($sql);
    
    $stmt->bindParam(':est', $_POST['estudiante_id']);
    $stmt->bindParam(':carr', $_POST['carrera_id']);
    $stmt->bindParam(':semestre', $_POST['semestre']);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Inscripción realizada correctamente.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error al inscribir.</div>";
    }
}
?>

<div class="card">
    <div class="card-header bg-info text-white">Nueva Inscripción</div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label>Seleccionar Estudiante</label>
                <select name="estudiante_id" class="form-control" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($estudiantes as $est): ?>
                        <option value="<?php echo $est['id']; ?>">
                            <?php echo $est['cedula'] . " - " . $est['nombres'] . " " . $est['apellidos']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label>Seleccionar Carrera</label>
                <select name="carrera_id" class="form-control" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($carreras as $carrera): ?>
                        <option value="<?php echo $carrera['id']; ?>">
                            <?php echo $carrera['nombre']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label>Semestre</label>
                <select name="semestre" class="form-control">
                    <option value="2026-I">2026-I</option>
                    <option value="2026-II">2026-II</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Procesar Inscripción</button>
        </form>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>