<?php
include 'conexion.php';
include 'includes/header.php';

$mensaje = "";

// GUARDAR
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $dni_ruc = $_POST['dni_ruc'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];

    $stmt = $conexion->prepare("INSERT INTO clientes(nombre, dni_ruc, telefono, direccion) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $dni_ruc, $telefono, $direccion);
    $stmt->execute();

    $mensaje = "Cliente registrado correctamente";
}

// ELIMINAR
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];

    $stmt = $conexion->prepare("UPDATE clientes SET estado='Inactivo' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    echo "
<script>
Swal.fire({
    title: 'clientes desactivado',
    text: 'El cliente fue desactivado correctamente',
    icon: 'success',
    confirmButtonText: 'Aceptar',
    confirmButtonColor: '#10b981'
}).then(() => {
    window.location = 'clientes.php';
});
</script>
";
exit;
}

$datos = $conexion->query("SELECT * FROM clientes ORDER BY id DESC");
?>

<h3>Gestión de Clientes</h3>

<?php if($mensaje): ?>
<div class="alert alert-success"><?php echo $mensaje; ?></div>
<?php endif; ?>

<form method="POST" class="row g-3 mb-4">
    <div class="col-md-3"><input type="text" name="nombre" class="form-control" placeholder="Nombre" required></div>
    <div class="col-md-2"><input type="text" name="dni_ruc" class="form-control" placeholder="DNI/RUC"></div>
    <div class="col-md-2"><input type="text" name="telefono" class="form-control" placeholder="Teléfono"></div>
    <div class="col-md-3"><input type="text" name="direccion" class="form-control" placeholder="Dirección"></div>
    <div class="col-md-2"><button class="btn btn-success w-100">Guardar</button></div>
</form>

<table class="table table-bordered table-hover bg-white">
<tr class="table-success">
<th>ID</th><th>Nombre</th><th>DNI/RUC</th><th>Teléfono</th><th>Dirección</th><th>Acción</th>
</tr>

<?php while($row = $datos->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['nombre']; ?></td>
<td><?php echo $row['dni_ruc']; ?></td>
<td><?php echo $row['telefono']; ?></td>
<td><?php echo $row['direccion']; ?></td>
<td>
<a href="?eliminar=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php include 'includes/footer.php'; ?>