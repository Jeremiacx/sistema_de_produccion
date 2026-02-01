<?php
include_once '../config/database.php';
include_once '../includes/header.php';

$database = new Database();
$db = $database->getConnection();

// Corregido: Usamos periodo_lectivo que es el nombre real en la tabla
$query = "SELECT i.id, i.fecha_inscripcion, i.periodo_lectivo, 
                 e.nombres, e.apellidos, e.cedula,
                 c.nombre as carrera
          FROM inscripciones i
          JOIN estudiantes e ON i.estudiante_id = e.id
          JOIN carreras c ON i.carrera_id = c.id
          ORDER BY i.fecha_inscripcion DESC";

$stmt = $db->prepare($query);
$stmt->execute();
?>

<div class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between">
        <h4 class="mb-0">Listado de Inscritos</h4>
        <a href="registrar.php" class="btn btn-light btn-sm">Nueva Inscripción</a>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Estudiante</th>
                    <th>Cédula</th>
                    <th>Carrera</th>
                    <th>Periodo</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?php echo $row['fecha_inscripcion']; ?></td>
                    <td><?php echo $row['nombres'] . " " . $row['apellidos']; ?></td>
                    <td><?php echo $row['cedula']; ?></td>
                    <td><?php echo $row['carrera']; ?></td>
                    <td><?php echo $row['periodo_lectivo']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>