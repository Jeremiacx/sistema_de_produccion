<?php
include_once '../config/database.php';
include_once '../includes/header.php';

if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();

    $sql = "INSERT INTO carreras (codigo, nombre, duracion_semestres, descripcion) VALUES (:cod, :nom, :dur, :des)";
    $stmt = $db->prepare($sql);

    $stmt->bindParam(':cod', $_POST['codigo']);
    $stmt->bindParam(':nom', $_POST['nombre']);
    $stmt->bindParam(':dur', $_POST['duracion']);
    $stmt->bindParam(':des', $_POST['descripcion']);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Carrera creada con éxito.</div>";
    }
}
?>

<div class="card">
    <div class="card-header">Registrar Carrera Universitaria</div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label>Código de la Carrera (Ej: ING-01)</label>
                <input type="text" name="codigo" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Nombre Completo</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Duración (Semestres)</label>
                <input type="number" name="duracion" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Descripción</label>
                <textarea name="descripcion" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Carrera</button>
        </form>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>