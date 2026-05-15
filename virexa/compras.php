<?php
include 'conexion.php';
include 'includes/header.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_proveedor = $_POST['id_proveedor'];
    $id_producto = $_POST['id_producto'];
    $fecha = $_POST['fecha'];
    $cantidad = $_POST['cantidad'];
    $precio_unitario = $_POST['precio_unitario'];
    $total = $cantidad * $precio_unitario;

    $stmt = $conexion->prepare("INSERT INTO compras(id_proveedor, id_producto, fecha, cantidad, precio_unitario, total) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisddd", $id_proveedor, $id_producto, $fecha, $cantidad, $precio_unitario, $total);
    $stmt->execute();

    $conexion->query("UPDATE productos SET stock = stock + $cantidad, precio_compra = $precio_unitario WHERE id = $id_producto");

    $mensaje = "Compra registrada correctamente.";
}

$proveedores = $conexion->query("SELECT * FROM proveedores WHERE estado='Activo'");
$productos = $conexion->query("SELECT * FROM productos WHERE estado='Activo'");

$compras = $conexion->query("
    SELECT c.id, p.nombre AS proveedor, pr.nombre AS producto, c.fecha, c.cantidad, c.precio_unitario, c.total
    FROM compras c
    INNER JOIN proveedores p ON c.id_proveedor = p.id
    INNER JOIN productos pr ON c.id_producto = pr.id
    ORDER BY c.id DESC
");
?>

<h3>Registro de compras</h3>

<?php if ($mensaje): ?>
<div class="alert alert-success"><?php echo $mensaje; ?></div>
<?php endif; ?>

<form method="POST" class="row g-3 mb-4">
    <div class="col-md-3">
        <label>Proveedor</label>
        <select name="id_proveedor" class="form-control" required>
            <option value="">Seleccione</option>
            <?php while ($p = $proveedores->fetch_assoc()): ?>
                <option value="<?php echo $p['id']; ?>"><?php echo $p['nombre']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-3">
        <label>Producto</label>
        <select name="id_producto" class="form-control" required>
            <option value="">Seleccione</option>
            <?php while ($pr = $productos->fetch_assoc()): ?>
                <option value="<?php echo $pr['id']; ?>"><?php echo $pr['nombre']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-2">
        <label>Fecha</label>
        <input type="text" name="fecha" id="fecha_compras" class="form-control input-fecha" placeholder="Seleccionar fecha" required>
    </div>

    <div class="col-md-2">
        <label>Cantidad kg</label>
        <input type="number" step="1" min="0" name="cantidad" class="form-control" required>
    </div>

    <div class="col-md-2">
        <label>Precio unitario</label>
        <input type="number" step="1" min="0" name="precio_unitario" class="form-control" required>
    </div>

    <div class="col-md-12">
        <button class="btn btn-success">Registrar compra</button>
    </div>
</form>

<table class="table table-bordered bg-white">
    <tr class="table-success">
        <th>ID</th>
        <th>Proveedor</th>
        <th>Producto</th>
        <th>Fecha</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Total</th>
    </tr>

    <?php while ($row = $compras->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['proveedor']; ?></td>
        <td><?php echo $row['producto']; ?></td>
        <td><?php echo $row['fecha']; ?></td>
        <td><?php echo $row['cantidad']; ?> kg</td>
        <td>S/ <?php echo $row['precio_unitario']; ?></td>
        <td>S/ <?php echo $row['total']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<script>
flatpickr("#fecha_compras", {
    dateFormat: "Y-m-d",
    altInput: true,
    altFormat: "d/m/Y"
});
</script>
<?php include 'includes/footer.php'; ?>