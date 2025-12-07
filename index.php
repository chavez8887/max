<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Facturación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">

            <div class="card shadow">
                <div class="card-header text-center bg-primary text-white">
                    <h4>Iniciar Sesión</h4>
                </div>
                <div class="card-body">
                    

                    <!-- FORMULARIO CORRECTO -->
                    <form action="validar.php" method="POST">

                        <label class="form-label">Usuario</label>
                        <input type="text" name="usuario" class="form-control mb-3" required>

                        <button class="btn btn-primary w-100">Ingresar</button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
<?php
// Entrar directamente al dashboard sin usuario ni contraseña
header("Location: dashboard.php");
exit;
?>


</body>
</html>
