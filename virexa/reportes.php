<?php
include 'conexion.php';
include 'includes/header.php';

$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin = $_GET['fecha_fin'] ?? '';

$where = "";
if (!empty($fecha_inicio) && !empty($fecha_fin)) {
    $where = "WHERE v.fecha BETWEEN '$fecha_inicio' AND '$fecha_fin'";
}

$totalVentas = $conexion->query("
    SELECT IFNULL(SUM(v.total),0) AS total 
    FROM ventas v 
    $where
")->fetch_assoc()['total'];

$totalCantidad = $conexion->query("
    SELECT IFNULL(SUM(v.cantidad),0) AS total 
    FROM ventas v 
    $where
")->fetch_assoc()['total'];

$totalOperaciones = $conexion->query("
    SELECT COUNT(*) AS total 
    FROM ventas v 
    $where
")->fetch_assoc()['total'];

$ventas = $conexion->query("
    SELECT 
        v.id,
        v.fecha,
        c.nombre AS cliente,
        c.dni_ruc,
        c.telefono,
        p.nombre AS producto,
        v.cantidad,
        v.precio_unitario,
        v.total
    FROM ventas v
    INNER JOIN clientes c ON v.id_cliente = c.id
    INNER JOIN productos p ON v.id_producto = p.id
    $where
    ORDER BY v.fecha DESC, v.id DESC
");

$productoMasVendido = $conexion->query("
    SELECT p.nombre, SUM(v.cantidad) AS cantidad
    FROM ventas v
    INNER JOIN productos p ON v.id_producto = p.id
    $where
    GROUP BY p.nombre
    ORDER BY cantidad DESC
    LIMIT 1
")->fetch_assoc();
?>

<h3 class="fw-bold mb-4">Reporte de ventas</h3>

<form method="GET" class="card-modern mb-4">
    <div class="row g-3">
        <div class="col-md-4">
            <label>Fecha inicio</label>
            <input type="text" name="fecha_inicio" id="fecha_inicio" class="form-control input-fecha" placeholder="Seleccionar fecha">
        </div>

        <div class="col-md-4">
            <label>Fecha fin</label>
            <input type="text" name="fecha_fin" id="fecha_fin" class="form-control input-fecha" placeholder="Seleccionar fecha">
        </div>

        <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-success w-100">Filtrar ventas</button>
        </div>
    </div>
</form>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card-modern card-ventas">
            <h6>Total vendido</h6>
            <h3>S/ <?php echo number_format($totalVentas, 2); ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern card-productos">
            <h6>Cantidad vendida</h6>
            <h3><?php echo number_format($totalCantidad, 2); ?> kg</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern card-clientes">
            <h6>N° de ventas</h6>
            <h3><?php echo $totalOperaciones; ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-modern card-proveedores">
            <h6>Producto más vendido</h6>
            <h5>
                <?php 
                echo $productoMasVendido 
                    ? $productoMasVendido['nombre'] . " (" . $productoMasVendido['cantidad'] . " kg)" 
                    : "Sin ventas";
                ?>
            </h5>
        </div>
    </div>
</div>

<table class="table table-hover align-middle">
    <thead>
        <tr>
            <th>ID Venta</th>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>DNI/RUC</th>
            <th>Teléfono</th>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio Unit.</th>
            <th>Total</th>
        </tr>
    </thead>

    <tbody>
        <?php while($row = $ventas->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td>
                <span class="badge-fecha">
                    📅 <?php echo date("d/m/Y", strtotime($row['fecha'])); ?>
                </span>
            </td>
            <td><?php echo $row['cliente']; ?></td>
            <td><?php echo $row['dni_ruc']; ?></td>
            <td><?php echo $row['telefono']; ?></td>
            <td><?php echo $row['producto']; ?></td>
            <td><?php echo $row['cantidad']; ?> kg</td>
            <td>S/ <?php echo number_format($row['precio_unitario'], 2); ?></td>
            <td><b>S/ <?php echo number_format($row['total'], 2); ?></b></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<script>
flatpickr("#fecha_inicio", {
    dateFormat: "Y-m-d",
    altInput: true,
    altFormat: "d/m/Y"
});

flatpickr("#fecha_fin", {
    dateFormat: "Y-m-d",
    altInput: true,
    altFormat: "d/m/Y"
});
</script>

<?php include 'includes/footer.php'; ?>