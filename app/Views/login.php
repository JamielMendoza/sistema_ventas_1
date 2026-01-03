<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; }
        .card { border: none; border-radius: 10px; }
        .btn-primary { border-radius: 5px; padding: 10px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-4">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0 text-center text-uppercase">Sistema de Ventas</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <?php if(session()->getFlashdata('msg')):?>
                            <div class="alert alert-danger small py-2">
                               <?= session()->getFlashdata('msg') ?>
                            </div>
                        <?php endif;?>

                        <form action="<?= base_url('autenticar') ?>" method="POST">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="usuario" class="form-label text-secondary small">Usuario</label>
                                <input type="text" name="usuario" id="usuario" 
                                       class="form-control" placeholder="Ingrese su usuario" required>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label text-secondary small">Contraseña</label>
                                <input type="password" name="password" id="password" 
                                       class="form-control" placeholder="••••••••" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    Iniciar Sesión
                                </button>
                            </div>
                        </form>

                    </div>
                    <div class="card-footer bg-white border-0 text-center pb-3">
                        <p class="text-muted small mb-0">© <?= date('Y') ?> Jamiel Mendoza</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>