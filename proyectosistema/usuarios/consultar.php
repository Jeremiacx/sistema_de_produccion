<?php
include_once '../config/database.php';
include_once '../includes/header.php';

$database = new Database();
$db = $database->getConnection();
$estudiantes = $db->query("SELECT * FROM estudiantes ORDER BY apellidos ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Listado de Estudiantes</h3>
    <a href="registrar.php" class="btn btn-success">+ Nuevo Estudiante</a>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Cédula</th>
                <th>Nombre Completo</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($estudiantes as $e): ?>
            <tr>
                <td><?php echo $e['cedula']; ?></td>
                <td><?php echo $e['apellidos'] . ", " . $e['nombres']; ?></td>
                <td><?php echo $e['email']; ?></td>
                <td><?php echo $e['telefono']; ?></td>
                <td>
                    <button class="btn btn-sm btn-warning">Editar</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include_once '../includes/footer.php'; ?>