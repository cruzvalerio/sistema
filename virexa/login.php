<?php
include 'conexion.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $clave = trim($_POST['clave']);

    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE usuario = ? AND estado = 'Activo'");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $fila = $resultado->fetch_assoc();

        if (password_verify($clave, $fila['clave'])) {
            $_SESSION['usuario'] = $fila['usuario'];
            $_SESSION['nombre'] = $fila['nombre'];
            $_SESSION['rol'] = $fila['rol'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Virexa Foods</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #064e3b, #10b981, #d1fae5);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .login-card {
            width: 900px;
            min-height: 520px;
            background: white;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,.25);
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .login-left {
            background: linear-gradient(180deg, #064e3b, #059669);
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-left h1 {
            font-weight: 800;
            font-size: 38px;
            margin-bottom: 15px;
        }

        .login-left p {
            font-size: 16px;
            opacity: .9;
        }

        .badge-box {
            margin-top: 30px;
            background: rgba(255,255,255,.15);
            padding: 18px;
            border-radius: 18px;
        }

        .login-right {
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h3 {
            font-weight: 800;
            color: #064e3b;
        }

        .form-control {
            border-radius: 14px;
            padding: 13px;
        }

        .btn-login {
            background: #059669;
            color: white;
            border: none;
            border-radius: 14px;
            padding: 13px;
            font-weight: 700;
        }

        .btn-login:hover {
            background: #047857;
            color: white;
        }

        .small-text {
            font-size: 13px;
            color: #6b7280;
        }

        @media(max-width: 768px) {
            .login-card {
                width: 95%;
                grid-template-columns: 1fr;
            }

            .login-left {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="login-left">
        <h1>VIREXA FOODS</h1>
        <p>Sistema profesional de gestión para la compra y venta de cochinilla.</p>

        <div class="badge-box">
            <h5>📍 Cruce La Joya - Arequipa</h5>
            <small>Control de stock, compras, ventas, clientes y proveedores.</small>
        </div>
    </div>

    <div class="login-right">
        <h3>Iniciar sesión</h3>
        <p class="small-text mb-4">Ingrese sus credenciales para acceder al sistema.</p>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Usuario</label>
                <input type="text" name="usuario" class="form-control" placeholder="Ejemplo: admin" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Contraseña</label>
                <input type="password" name="clave" class="form-control" placeholder="Ingrese su contraseña" required>
            </div>

            <button class="btn btn-login w-100">Ingresar al sistema</button>
        </form>
        <div class="text-center mt-3">
                        <a href="registro.php" class="btn btn-link">Regístrate aquí</a>
                    </div>
    </div>

</div>

</body>
</html>