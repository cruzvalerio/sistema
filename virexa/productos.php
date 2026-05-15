<?php
include 'conexion.php';
include 'includes/header.php';

$mensaje = "";

// GUARDAR
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio_compra = $_POST['precio_compra'];
    $precio_venta = $_POST['precio_venta'];

    $stmt = $conexion->prepare("INSERT INTO productos(nombre, descripcion, precio_compra, precio_venta) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssdd", $nombre, $descripcion, $precio_compra, $precio_venta);
    $stmt->execute();

    $mensaje = "Producto registrado correctamente";
}

// ELIMINAR
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];

    $stmt = $conexion->prepare("UPDATE productos SET estado='Inactivo' WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    echo "
<script>
Swal.fire({
    title: 'producto desactivado',
    text: 'El producto fue desactivado correctamente',
    icon: 'success',
    confirmButtonText: 'Aceptar',
    confirmButtonColor: '#10b981'
}).then(() => {
    window.location = 'productos.php';
});
</script>
";
exit;
}

$datos = $conexion->query("SELECT * FROM productos ORDER BY id DESC");
?>

<h3>Gestión de Productos (Cochinilla)</h3>
<?php
$alerta = $conexion->query("SELECT * FROM productos WHERE stock <= 10");

if ($alerta->num_rows > 0):
?>
<div class="alert alert-warning">
    ⚠️ Productos con stock bajo:
    <ul>
        <?php while($p = $alerta->fetch_assoc()): ?>
            <li><?php echo $p['nombre']; ?> (<?php echo $p['stock']; ?> kg)</li>
        <?php endwhile; ?>
    </ul>
</div>
<?php endif; ?>

<?php if($mensaje): ?>
<div class="alert alert-success"><?php echo $mensaje; ?></div>
<?php endif; ?>

<form method="POST" class="row g-3 mb-4">
    <div class="col-md-3"><input type="text" name="nombre" class="form-control" placeholder="Producto" required></div>
    <div class="col-md-3"><input type="text" name="descripcion" class="form-control" placeholder="Descripción"></div>
    <div class="col-md-2"><input type="number" step="1" min="1" name="precio_compra" class="form-control" placeholder="Precio compra"></div>
    <div class="col-md-2"><input type="number" step="1" min="1" name="precio_venta" class="form-control" placeholder="Precio venta"></div>
    <div class="col-md-2"><button class="btn btn-success w-100">Guardar</button></div>
</form>

<table class="table table-bordered table-hover bg-white">
<tr class="table-success">
<th>ID</th><th>Producto</th><th>Descripción</th><th>Stock</th><th>P. Compra</th><th>P. Venta</th><th>Acción</th>
</tr>

<?php while($row = $datos->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['nombre']; ?></td>
<td><?php echo $row['descripcion']; ?></td>
<td><?php echo $row['stock']; ?> kg</td>
<td>S/ <?php echo $row['precio_compra']; ?></td>
<td>S/ <?php echo $row['precio_venta']; ?></td>
<td>
<a href="?eliminar=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php include 'includes/footer.php'; ?>