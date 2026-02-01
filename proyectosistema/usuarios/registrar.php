<?php
include_once '../config/database.php';
include_once '../includes/header.php';

// Solo el admin puede crear otros usuarios
if ($_SESSION['user_rol'] != 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();

    $sql = "INSERT INTO usuarios (nombre, email, password, rol) VALUES (:nom, :email, :pass, :rol)";
    $stmt = $db->prepare($sql);

    // Encriptamos la contraseña antes de guardarla
    $password_segura = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt->bindParam(':nom', $_POST['nombre']);
    $stmt->bindParam(':email', $_POST['email']);
    $stmt->bindParam(':pass', $password_segura);
    $stmt->bindParam(':rol', $_POST['rol']);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>Usuario creado exitosamente.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: El email ya podría estar registrado.</div>";
    }
}
?>

<div class="card col-md-6 mx-auto">
    <div class="card-header bg-dark text-white">Registrar Nuevo Usuario</div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label>Nombre Completo</label>
                <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Correo Electrónico</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Rol del Usuario</label>
                <select name="rol" class="form-control">
                    <option value="operador">Operador (Solo registros)</option>
                    <option value="admin">Administrador (Acceso total)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-dark w-100">Crear Cuenta</button>
        </form>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>