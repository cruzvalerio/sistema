<?php
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Virexa Foods</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link href="assets/css/estilos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
</head>
<body>

<div class="sidebar">
    <div class="logo">
        <h4>VIREXA</h4>
        <span>FOODS S.A.C.</span>
    </div>

    <a href="dashboard.php">🏠 Inicio</a>
    <a href="proveedores.php">🚚 Proveedores</a>
    <a href="clientes.php">👥 Clientes</a>
    <a href="productos.php">📦 Productos</a>
    <a href="compras.php">🛒 Compras</a>
    <a href="ventas.php">💰 Ventas</a>
    <a href="reportes.php">📊 Reportes</a>
    <a href="logout.php" class="salir">🚪 Cerrar sesión</a>
</div>

<div class="main">
    <div class="topbar">
        <div>
            <h5>Sistema de Gestión de Compra y Venta de Cochinilla</h5>
            <small>VIREXA FOODS S.A.C. - Cruce La Joya, Arequipa</small>
        </div>

        <div class="user-box">
            👤 <?php echo $_SESSION['nombre']; ?><br>
            <small><?php echo $_SESSION['rol']; ?></small>
        </div>
    </div>