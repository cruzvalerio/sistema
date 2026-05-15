<?php
include 'conexion.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $clave = trim($_POST['clave']);
    $nombre = trim($_POST['nombre']);
    $rol = trim($_POST['rol']);
    $estado = "Activo";

    // Generar hash seguro de la contraseña
    $claveHash = password_hash($clave, PASSWORD_DEFAULT);

    // Preparar inserción
    $stmt = $conexion->prepare("INSERT INTO usuarios (usuario, clave, nombre, rol, estado) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $usuario, $claveHash, $nombre, $rol, $estado);

    if ($stmt->execute()) {
        $mensaje = "Usuario registrado correctamente";
    } else {
        $mensaje = "Error al registrar usuario: " . $conexion->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario - Virexa Foods</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow">
                <div class="card-header text-center bg-primary text-white">
                    <h4>Registrar Usuario</h4>
                </div>

                <div class="card-body">
                    <?php if ($mensaje): ?>
                        <div class="alert alert-info"><?php echo htmlspecialchars($mensaje); ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label>Usuario</label>
                            <input type="text" name="usuario" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Contraseña</label>
                            <input type="password" name="clave" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Nombre completo</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Rol</label>
                            <select name="rol" class="form-select">
                                <option value="Administrador">Administrador</option>
                                <option value="Usuario">Usuario</option>
                            </select>
                        </div>

                        <button class="btn btn-success w-100">Registrar</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="login.php" class="btn btn-link">Volver al Login</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
