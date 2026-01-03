<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center pt-5">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0 text-center">Acceso al Sistema</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('autenticar') ?>" method="POST">
    <input type="text" name="usuario" placeholder="Usuario">
    <input type="password" name="password" placeholder="Clave">
    <button type="submit">Ingresar</button>
</form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>