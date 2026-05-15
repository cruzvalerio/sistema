<?php
include 'conexion.php';
include 'includes/header.php';

$proveedores = $conexion->query("SELECT COUNT(*) AS total FROM proveedores")->fetch_assoc()['total'];
$clientes = $conexion->query("SELECT COUNT(*) AS total FROM clientes")->fetch_assoc()['total'];
$productos = $conexion->query("SELECT COUNT(*) AS total FROM productos")->fetch_assoc()['total'];
$compras = $conexion->query("SELECT COUNT(*) AS total FROM compras")->fetch_assoc()['total'];
$ventas = $conexion->query("SELECT COUNT(*) AS total FROM ventas")->fetch_assoc()['total'];

$totalCompras = $conexion->query("SELECT IFNULL(SUM(total),0) AS total FROM compras")->fetch_assoc()['total'];
$totalVentas = $conexion->query("SELECT IFNULL(SUM(total),0) AS total FROM ventas")->fetch_assoc()['total'];
?>

<h3 class="fw-bold mb-4">Panel principal</h3>

<div class="row g-4">

    <!-- FILA 1 -->
    <div class="col-md-4">
        <div class="card-modern card-proveedores">
            <h6>🚚 Proveedores</h6>
            <h2><?php echo $proveedores; ?></h2>
            <small>Registrados en el sistema</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-modern card-clientes">
            <h6>👥 Clientes</h6>
            <h2><?php echo $clientes; ?></h2>
            <small>Clientes activos</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-modern card-productos">
            <h6>📦 Productos</h6>
            <h2><?php echo $productos; ?></h2>
            <small>Tipos de cochinilla</small>
        </div>
    </div>

    <!-- FILA 2 -->
    <div class="col-md-6">
        <div class="card-modern card-compras">
            <h6>🛒 Compras</h6>
            <h2><?php echo $compras; ?></h2>
            <small>Total comprado: S/ <?php echo number_format($totalCompras, 2); ?></small>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card-modern card-ventas">
            <h6>💰 Ventas</h6>
            <h2><?php echo $ventas; ?></h2>
            <small>Total vendido: S/ <?php echo number_format($totalVentas, 2); ?></small>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>