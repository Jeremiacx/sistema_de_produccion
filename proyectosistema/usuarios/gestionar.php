<?php
include_once '../config/database.php';
include_once '../includes/header.php';

// Seguridad: Solo admin puede entrar aquí
if ($_SESSION['user_rol'] != 'admin') {
    echo "<div class='alert alert-danger'>Acceso denegado. Solo administradores.</div>";
    include_once '../includes/footer.php';
    exit;
}

$database = new Database();
$db = $database->getConnection();
$usuarios = $db->query("SELECT id, nombre, email, rol FROM usuarios")->fetchAll(PDO::FETCH_ASSOC);
?>

<h3>Gestión de Usuarios del Sistema</h3>
<table class="table table-hover bg-white">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo $u['nombre']; ?></td>
            <td><?php echo $u['email']; ?></td>
            <td><span class="badge <?php echo ($u['rol']=='admin')?'bg-danger':'bg-info'; ?>">
                <?php echo $u['rol']; ?></span>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include_once '../includes/footer.php'; ?>