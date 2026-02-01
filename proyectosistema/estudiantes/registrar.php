<?php
include_once '../config/database.php';
include_once '../includes/header.php';

if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();

    $sql = "INSERT INTO estudiantes (cedula, nombres, apellidos, email, telefono) VALUES (:cedula, :nombres, :apellidos, :email, :telefono)";
    $stmt = $db->prepare($sql);

    // Bind parameters
    $stmt->bindParam(':cedula', $_POST['cedula']);
    $stmt->bindParam(':nombres', $_POST['nombres']);
    $stmt->bindParam(':apellidos', $_POST['apellidos']);
    $stmt->bindParam(':email', $_POST['email']);
    $stmt->bindParam(':telefono', $_POST['telefono']);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Estudiante registrado con éxito.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error al registrar.</div>";
    }
}
?>

<div class="card">
    <div class="card-header">Registrar Nuevo Estudiante</div>
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Cédula</label>
                    <input type="text" name="cedula" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" class="form-control">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Nombres</label>
                    <input type="text" name="nombres" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <button type="submit" class="btn btn-success">Guardar Estudiante</button>
            <a href="consultar.php" class="btn btn-secondary">Volver</a>
        </form>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>