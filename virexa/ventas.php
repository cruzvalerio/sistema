<?php
include 'conexion.php';
include 'includes/header.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_cliente = $_POST['id_cliente'];
    $id_producto = $_POST['id_producto'];
    $fecha = $_POST['fecha'];
    $cantidad = $_POST['cantidad'];

    $producto = $conexion->query("SELECT * FROM productos WHERE id = $id_producto")->fetch_assoc();

    if ($producto['stock'] <= 0) {
    $mensaje = "Producto sin stock disponible";
} elseif ($producto['stock'] < $cantidad) {
    $mensaje = "Stock insuficiente. Disponible: " . $producto['stock'] . " kg";
} else {
    $precio_unitario = $producto['precio_venta'];
    $total = $cantidad * $precio_unitario;

    $stmt = $conexion->prepare("INSERT INTO ventas(id_cliente, id_producto, fecha, cantidad, precio_unitario, total) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisddd", $id_cliente, $id_producto, $fecha, $cantidad, $precio_unitario, $total);
    $stmt->execute();

    $conexion->query("UPDATE productos SET stock = stock - $cantidad WHERE id = $id_producto");

    $nuevoStock = $producto['stock'] - $cantidad;

    if ($nuevoStock <= 0) {
        $mensaje = "Stock agotado. Debe registrar una nueva compra.";
    } elseif ($nuevoStock <= 50) {
        $mensaje = "Stock bajo. Quedan solo " . $nuevoStock . " kg.";
    } else {
        $mensaje = "Venta registrada correctamente.";
    }
}
}

$clientes = $conexion->query("SELECT * FROM clientes WHERE estado='Activo'");
$productos = $conexion->query("SELECT * FROM productos WHERE estado='Activo'");

$ventas = $conexion->query("
    SELECT v.id, c.nombre AS cliente, p.nombre AS producto, v.fecha, v.cantidad, v.precio_unitario, v.total
    FROM ventas v
    INNER JOIN clientes c ON v.id_cliente = c.id
    INNER JOIN productos p ON v.id_producto = p.id
    ORDER BY v.id DESC
");
?>

<h3>Registro de ventas</h3>

<?php if ($mensaje): ?>
<div class="alert alert-info"><?php echo $mensaje; ?></div>
<?php endif; ?>

<form method="POST" class="row g-3 mb-4">
    <div class="col-md-3">
        <label>Cliente</label>
        <select name="id_cliente" class="form-control" required>
            <option value="">Seleccione</option>
            <?php while ($c = $clientes->fetch_assoc()): ?>
                <option value="<?php echo $c['id']; ?>"><?php echo $c['nombre']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-3">
        <label>Producto</label>
        <select name="id_producto" class="form-control" required>
            <option value="">Seleccione</option>
            <?php while ($p = $productos->fetch_assoc()): ?>
                <option value="<?php echo $p['id']; ?>">
                    <?php echo $p['nombre']; ?> - Stock: <?php echo $p['stock']; ?> kg
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-2">
        <label>Fecha</label>
        <input type="text" name="fecha" id="fecha_venta" class="form-control input-fecha" placeholder="Seleccionar fecha" required>
    </div>

    <div class="col-md-2">
        <label>Cantidad kg</label>
        <input type="number" step="1" min="1" name="cantidad" class="form-control" required>
    </div>

    <div class="col-md-2">
        <label>&nbsp;</label>
        <button class="btn btn-primary w-100">Registrar</button>
    </div>
</form>

<table class="table table-bordered table-hover bg-white">
    <tr class="table-success">
        <th>ID</th>
        <th>Cliente</th>
        <th>Producto</th>
        <th>Fecha</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Total</th>
    </tr>

    <?php while ($row = $ventas->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['cliente']; ?></td>
        <td><?php echo $row['producto']; ?></td>
        <td><?php echo $row['fecha']; ?></td>
        <td><?php echo $row['cantidad']; ?> kg</td>
        <td>S/ <?php echo $row['precio_unitario']; ?></td>
        <td>S/ <?php echo $row['total']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>
<script>
flatpickr("#fecha_venta", {
    dateFormat: "Y-m-d",
    altInput: true,
    altFormat: "d/m/Y"
});
</script>

<?php include 'includes/footer.php'; ?>
<?php if (!empty($mensaje)): ?>
<script>
Swal.fire({
    title: 'Aviso del sistema',
    text: '<?php echo $mensaje; ?>',
    icon: '<?php echo (strpos($mensaje, "Stock") !== false || strpos($mensaje, "agotado") !== false || strpos($mensaje, "insuficiente") !== false) ? "warning" : "success"; ?>',
    confirmButtonText: 'Aceptar'
});
</script>
<?php endif; ?>